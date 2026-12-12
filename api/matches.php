<?php

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function readJsonInput(): array
{
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        return $decoded;
    }
    return is_array($_POST) ? $_POST : [];
}

function parsePositiveInt($value): ?int
{
    if ($value === null || $value === '') {
        return null;
    }
    $str = (string) $value;
    if (!ctype_digit($str)) {
        return null;
    }
    $num = (int) $str;
    return $num > 0 ? $num : null;
}

function jsonOut(int $code, array $payload): void
{
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function initialBoardJson(): string
{
    $grid = array_fill(0, 8, array_fill(0, 8, null));
    for ($r = 0; $r < 8; $r++) {
        for ($c = 0; $c < 8; $c++) {
            if ((($r + $c) % 2) === 1) {
                if ($r < 3) {
                    $grid[$r][$c] = ['color' => 'black', 'king' => false];
                } elseif ($r > 4) {
                    $grid[$r][$c] = ['color' => 'white', 'king' => false];
                }
            }
        }
    }
    return json_encode($grid, JSON_UNESCAPED_UNICODE);
}

function generateRoomCode(PDO $pdo): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $max = strlen($chars) - 1;

    for ($attempt = 0; $attempt < 15; $attempt++) {
        $code = '';
        for ($i = 0; $i < 6; $i++) {
            $code .= $chars[random_int(0, $max)];
        }
        $stmt = $pdo->prepare('SELECT 1 FROM matches WHERE room_code = :code LIMIT 1');
        $stmt->execute([':code' => $code]);
        if (!$stmt->fetch()) {
            return $code;
        }
    }

    return strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

function fetchMatchWithPlayers(PDO $pdo, int $matchId): ?array
{
    $sql = '
        SELECT
            m.id,
            m.room_code,
            m.mode,
            m.status,
            m.player_white_id,
            m.player_black_id,
            m.board_state,
            m.current_turn,
            m.winner_id,
            m.created_at,
            m.updated_at,
            pw.nickname AS white_nickname,
            pb.nickname AS black_nickname
        FROM matches m
        LEFT JOIN players pw ON pw.id = m.player_white_id
        LEFT JOIN players pb ON pb.id = m.player_black_id
        WHERE m.id = :id
        LIMIT 1
    ';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $matchId]);
    $row = $stmt->fetch();
    if (!$row) {
        return null;
    }

    if (is_string($row['board_state'])) {
        $decoded = json_decode($row['board_state'], true);
        $row['board_state'] = is_array($decoded) ? $decoded : [];
    }

    return $row;
}

function applyMatchOutcomeStats(PDO $pdo, array $match): void
{
    $winnerId = parsePositiveInt($match['winner_id'] ?? null);
    $whiteId = parsePositiveInt($match['player_white_id'] ?? null);
    $blackId = parsePositiveInt($match['player_black_id'] ?? null);

    if ($winnerId === null) {
        return;
    }

    $loserId = null;
    if ($whiteId !== null && $blackId !== null && $whiteId !== $blackId) {
        $loserId = ($winnerId === $whiteId) ? $blackId : $whiteId;
    }

    $winStmt = $pdo->prepare('UPDATE players SET wins = wins + 1 WHERE id = :id');
    $winStmt->execute([':id' => $winnerId]);

    if ($loserId !== null) {
        $lossStmt = $pdo->prepare('UPDATE players SET losses = losses + 1 WHERE id = :id');
        $lossStmt->execute([':id' => $loserId]);
    }
}

try {
    $pdo = getDbConnection();

    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'state';

        if ($action === 'state') {
            $matchId = parsePositiveInt($_GET['match_id'] ?? null);
            if ($matchId === null) {
                jsonOut(400, ['ok' => false, 'error' => 'Informe um match_id válido.']);
            }
            $match = fetchMatchWithPlayers($pdo, $matchId);
            if (!$match) {
                jsonOut(404, ['ok' => false, 'error' => 'Partida não encontrada.']);
            }
            jsonOut(200, ['ok' => true, 'data' => $match]);
        }

        if ($action === 'open_online') {
            $stmt = $pdo->query("
                SELECT id, room_code, mode, status, player_white_id, player_black_id, current_turn, created_at
                FROM matches
                WHERE mode = 'online' AND status = 'waiting'
                ORDER BY id ASC
                LIMIT 10
            ");
            jsonOut(200, ['ok' => true, 'data' => $stmt->fetchAll()]);
        }

        jsonOut(400, ['ok' => false, 'error' => 'Ação GET inválida.']);
    }

    if ($method === 'POST') {
        $input = readJsonInput();
        $action = (string) ($input['action'] ?? '');

        if ($action === 'create_private') {
            $playerId = parsePositiveInt($input['player_id'] ?? null);
            $code = generateRoomCode($pdo);
            $boardJson = initialBoardJson();

            $stmt = $pdo->prepare("
                INSERT INTO matches (room_code, mode, status, player_white_id, board_state, current_turn)
                VALUES (:room_code, 'private', 'waiting', :white_id, CAST(:board_state AS JSONB), 'white')
                RETURNING id
            ");
            $stmt->execute([
                ':room_code' => $code,
                ':white_id' => $playerId,
                ':board_state' => $boardJson,
            ]);
            $newId = (int) $stmt->fetchColumn();
            $match = fetchMatchWithPlayers($pdo, $newId);

            jsonOut(201, [
                'ok' => true,
                'role' => 'white',
                'data' => $match,
            ]);
        }

        if ($action === 'join_private') {
            $playerId = parsePositiveInt($input['player_id'] ?? null);
            $code = strtoupper(trim((string) ($input['room_code'] ?? '')));
            if ($code === '') {
                jsonOut(400, ['ok' => false, 'error' => 'Informe o código da sala.']);
            }

            $pdo->beginTransaction();
            $find = $pdo->prepare("
                SELECT id, status, player_white_id, player_black_id
                FROM matches
                WHERE room_code = :code AND mode = 'private'
                FOR UPDATE
            ");
            $find->execute([':code' => $code]);
            $row = $find->fetch();

            if (!$row) {
                $pdo->rollBack();
                jsonOut(404, ['ok' => false, 'error' => 'Sala privada não encontrada para esse código.']);
            }

            $matchId = (int) $row['id'];
            $whiteId = parsePositiveInt($row['player_white_id']);
            $blackId = parsePositiveInt($row['player_black_id']);

            // Reentrada do mesmo jogador
            if ($playerId !== null && $whiteId === $playerId) {
                $pdo->commit();
                jsonOut(200, ['ok' => true, 'role' => 'white', 'data' => fetchMatchWithPlayers($pdo, $matchId)]);
            }
            if ($playerId !== null && $blackId === $playerId) {
                $pdo->commit();
                jsonOut(200, ['ok' => true, 'role' => 'black', 'data' => fetchMatchWithPlayers($pdo, $matchId)]);
            }

            if ($row['status'] !== 'waiting' || ($blackId !== null && $blackId !== $playerId)) {
                $pdo->rollBack();
                jsonOut(409, ['ok' => false, 'error' => 'Essa sala já está cheia ou encerrada.']);
            }

            $upd = $pdo->prepare("
                UPDATE matches
                SET player_black_id = :black_id, status = 'playing', updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
            ");
            $upd->execute([
                ':black_id' => $playerId,
                ':id' => $matchId,
            ]);
            $pdo->commit();

            jsonOut(200, [
                'ok' => true,
                'role' => 'black',
                'data' => fetchMatchWithPlayers($pdo, $matchId),
            ]);
        }

        if ($action === 'find_online') {
            $playerId = parsePositiveInt($input['player_id'] ?? null);

            $pdo->beginTransaction();

            $sqlFind = "
                SELECT id, player_white_id
                FROM matches
                WHERE mode = 'online' AND status = 'waiting'
            ";
            $params = [];
            if ($playerId !== null) {
                $sqlFind .= " AND (player_white_id IS NULL OR player_white_id <> :pid)";
                $params[':pid'] = $playerId;
            }
            $sqlFind .= " ORDER BY id ASC LIMIT 1 FOR UPDATE";

            $findStmt = $pdo->prepare($sqlFind);
            $findStmt->execute($params);
            $waitingMatch = $findStmt->fetch();

            if ($waitingMatch) {
                $matchId = (int) $waitingMatch['id'];
                $upd = $pdo->prepare("
                    UPDATE matches
                    SET player_black_id = :black_id, status = 'playing', updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id
                ");
                $upd->execute([
                    ':black_id' => $playerId,
                    ':id' => $matchId,
                ]);
                $pdo->commit();

                jsonOut(200, [
                    'ok' => true,
                    'role' => 'black',
                    'matched' => true,
                    'data' => fetchMatchWithPlayers($pdo, $matchId),
                ]);
            }

            // Se já existe uma partida aguardando criada por esse mesmo jogador, reaproveita
            if ($playerId !== null) {
                $ownStmt = $pdo->prepare("
                    SELECT id
                    FROM matches
                    WHERE mode = 'online' AND status = 'waiting' AND player_white_id = :pid
                    ORDER BY id DESC LIMIT 1
                ");
                $ownStmt->execute([':pid' => $playerId]);
                $ownId = $ownStmt->fetchColumn();
                if ($ownId) {
                    $pdo->commit();
                    jsonOut(200, [
                        'ok' => true,
                        'role' => 'white',
                        'matched' => false,
                        'data' => fetchMatchWithPlayers($pdo, (int) $ownId),
                    ]);
                }
            }

            // Cria nova sala online aguardando oponente
            $boardJson = initialBoardJson();
            $ins = $pdo->prepare("
                INSERT INTO matches (room_code, mode, status, player_white_id, board_state, current_turn)
                VALUES (NULL, 'online', 'waiting', :white_id, CAST(:board_state AS JSONB), 'white')
                RETURNING id
            ");
            $ins->execute([
                ':white_id' => $playerId,
                ':board_state' => $boardJson,
            ]);
            $newId = (int) $ins->fetchColumn();
            $pdo->commit();

            jsonOut(201, [
                'ok' => true,
                'role' => 'white',
                'matched' => false,
                'data' => fetchMatchWithPlayers($pdo, $newId),
            ]);
        }

        if ($action === 'cancel_waiting') {
            $matchId = parsePositiveInt($input['match_id'] ?? null);
            if ($matchId !== null) {
                $del = $pdo->prepare("DELETE FROM matches WHERE id = :id AND status = 'waiting'");
                $del->execute([':id' => $matchId]);
            }
            jsonOut(200, ['ok' => true]);
        }

        jsonOut(400, ['ok' => false, 'error' => 'Ação POST inválida.']);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $input = readJsonInput();
        $matchId = parsePositiveInt($input['match_id'] ?? ($_GET['match_id'] ?? null));
        if ($matchId === null) {
            jsonOut(400, ['ok' => false, 'error' => 'Informe match_id válido.']);
        }

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT * FROM matches WHERE id = :id FOR UPDATE');
        $stmt->execute([':id' => $matchId]);
        $current = $stmt->fetch();

        if (!$current) {
            $pdo->rollBack();
            jsonOut(404, ['ok' => false, 'error' => 'Partida não encontrada.']);
        }

        $wasFinished = ($current['status'] === 'finished');

        $boardState = $input['board_state'] ?? null;
        $boardJson = is_string($boardState)
            ? $boardState
            : json_encode(is_array($boardState) ? $boardState : json_decode((string) $current['board_state'], true), JSON_UNESCAPED_UNICODE);

        $nextTurn = (string) ($input['current_turn'] ?? $current['current_turn']);
        if ($nextTurn !== 'white' && $nextTurn !== 'black') {
            $nextTurn = 'white';
        }

        $nextStatus = (string) ($input['status'] ?? $current['status']);
        if (!in_array($nextStatus, ['waiting', 'playing', 'finished'], true)) {
            $nextStatus = 'playing';
        }

        $winnerSide = $input['winner'] ?? null; // 'white' | 'black' | null
        $winnerId = parsePositiveInt($input['winner_id'] ?? $current['winner_id']);
        if ($winnerId === null && ($winnerSide === 'white' || $winnerSide === 'black')) {
            $winnerId = ($winnerSide === 'white')
                ? parsePositiveInt($current['player_white_id'])
                : parsePositiveInt($current['player_black_id']);
        }

        $upd = $pdo->prepare("
            UPDATE matches
            SET
                board_state = CAST(:board_state AS JSONB),
                current_turn = :current_turn,
                status = :status,
                winner_id = :winner_id,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
            RETURNING id, room_code, mode, status, player_white_id, player_black_id, board_state, current_turn, winner_id, created_at, updated_at
        ");
        $upd->execute([
            ':board_state' => $boardJson,
            ':current_turn' => $nextTurn,
            ':status' => $nextStatus,
            ':winner_id' => $winnerId,
            ':id' => $matchId,
        ]);
        $updated = $upd->fetch();

        if (!$wasFinished && $nextStatus === 'finished' && $winnerId !== null) {
            applyMatchOutcomeStats($pdo, $updated);
        }

        $pdo->commit();

        $fullMatch = fetchMatchWithPlayers($pdo, $matchId);
        jsonOut(200, ['ok' => true, 'data' => $fullMatch]);
    }

    jsonOut(405, ['ok' => false, 'error' => 'Método não permitido.']);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    jsonOut(500, ['ok' => false, 'error' => $e->getMessage()]);
}
