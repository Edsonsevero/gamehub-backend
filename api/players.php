<?php

session_start();

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function readJsonOrFormInput(): array
{
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);

    if (is_array($input)) {
        return $input;
    }

    return is_array($_POST) ? $_POST : [];
}

function parseValidId(?string $rawId): ?int
{
    if ($rawId === null || $rawId === '' || !ctype_digit($rawId)) {
        return null;
    }

    $id = (int) $rawId;
    return $id > 0 ? $id : null;
}

function jsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = getDbConnection();
    $idParam = isset($_GET['id']) ? (string) $_GET['id'] : null;

    if ($method === 'GET') {
        $action = isset($_GET['action']) ? trim((string) $_GET['action']) : '';

        if ($action === 'me') {
            $sessionPlayerId = isset($_SESSION['player_id']) ? (int) $_SESSION['player_id'] : 0;
            if ($sessionPlayerId <= 0) {
                jsonResponse(200, [
                    'ok' => true,
                    'authenticated' => false,
                    'data' => null,
                ]);
            }

            $stmt = $pdo->prepare(
                'SELECT id, nickname, email, wins, losses, created_at FROM players WHERE id = :id'
            );
            $stmt->execute([':id' => $sessionPlayerId]);
            $player = $stmt->fetch();

            if (!$player) {
                $_SESSION = [];
                jsonResponse(200, [
                    'ok' => true,
                    'authenticated' => false,
                    'data' => null,
                ]);
            }

            jsonResponse(200, [
                'ok' => true,
                'authenticated' => true,
                'data' => $player,
            ]);
        }

        if ($idParam !== null) {
            $id = parseValidId($idParam);
            if ($id === null) {
                jsonResponse(400, [
                    'ok' => false,
                    'error' => 'Parâmetro id inválido.',
                ]);
            }

            $stmt = $pdo->prepare(
                'SELECT id, nickname, email, wins, losses, created_at FROM players WHERE id = :id'
            );
            $stmt->execute([':id' => $id]);
            $player = $stmt->fetch();

            if (!$player) {
                jsonResponse(404, [
                    'ok' => false,
                    'error' => 'Jogador não encontrado.',
                ]);
            }

            jsonResponse(200, [
                'ok' => true,
                'data' => $player,
            ]);
        }

        $stmt = $pdo->query(
            'SELECT id, nickname, email, wins, losses, created_at FROM players ORDER BY wins DESC, id DESC'
        );
        $players = $stmt->fetchAll();

        jsonResponse(200, [
            'ok' => true,
            'data' => $players,
        ]);
    }

    if ($method === 'POST') {
        $input = readJsonOrFormInput();
        $action = strtolower(trim((string) ($input['action'] ?? $_GET['action'] ?? 'register')));
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');
        $nickname = trim((string) ($input['nickname'] ?? ''));

        if ($action === 'logout') {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }
            session_destroy();

            jsonResponse(200, [
                'ok' => true,
                'logged_in' => false,
            ]);
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonResponse(422, [
                'ok' => false,
                'error' => 'Informe um e-mail válido.',
            ]);
        }

        if ($password === '') {
            jsonResponse(422, [
                'ok' => false,
                'error' => 'A senha é obrigatória.',
            ]);
        }

        if ($action === 'login') {
            $findStmt = $pdo->prepare(
                'SELECT id, nickname, email, password_hash, wins, losses, created_at FROM players WHERE LOWER(email) = :email'
            );
            $findStmt->execute([':email' => $email]);
            $player = $findStmt->fetch();

            if (!$player || empty($player['password_hash']) || !password_verify($password, (string) $player['password_hash'])) {
                jsonResponse(401, [
                    'ok' => false,
                    'error' => 'E-mail ou senha inválidos.',
                ]);
            }

            session_regenerate_id(true);
            $_SESSION['player_id'] = (int) $player['id'];
            unset($player['password_hash']);

            jsonResponse(200, [
                'ok' => true,
                'logged_in' => true,
                'data' => $player,
            ]);
        }

        if ($nickname === '') {
            jsonResponse(422, [
                'ok' => false,
                'error' => 'O campo nickname é obrigatório para criar conta.',
            ]);
        }

        if (mb_strlen($password) < 6) {
            jsonResponse(422, [
                'ok' => false,
                'error' => 'A senha deve ter pelo menos 6 caracteres.',
            ]);
        }

        $checkStmt = $pdo->prepare(
            'SELECT id FROM players WHERE LOWER(email) = :email'
        );
        $checkStmt->execute([':email' => $email]);
        if ($checkStmt->fetch()) {
            jsonResponse(409, [
                'ok' => false,
                'error' => 'Este e-mail já possui conta. Use a aba Entrar.',
            ]);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'INSERT INTO players (nickname, email, password_hash) VALUES (:nickname, :email, :password_hash) RETURNING id, nickname, email, wins, losses, created_at'
        );
        $stmt->execute([
            ':nickname' => $nickname,
            ':email' => $email,
            ':password_hash' => $passwordHash,
        ]);

        $created = $stmt->fetch();
        session_regenerate_id(true);
        $_SESSION['player_id'] = (int) $created['id'];

        jsonResponse(201, [
            'ok' => true,
            'logged_in' => true,
            'data' => $created,
        ]);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $id = parseValidId($idParam);
        if ($id === null) {
            jsonResponse(400, [
                'ok' => false,
                'error' => 'Parâmetro id inválido.',
            ]);
        }

        $input = readJsonOrFormInput();
        $increment = isset($input['increment']) ? strtolower(trim((string) $input['increment'])) : '';

        if ($increment === 'win' || $increment === 'loss') {
            $column = $increment === 'win' ? 'wins' : 'losses';
            $stmt = $pdo->prepare(
                "UPDATE players SET {$column} = {$column} + 1 WHERE id = :id RETURNING id, nickname, email, wins, losses, created_at"
            );
            $stmt->execute([':id' => $id]);
            $updated = $stmt->fetch();

            if (!$updated) {
                jsonResponse(404, [
                    'ok' => false,
                    'error' => 'Jogador não encontrado.',
                ]);
            }

            jsonResponse(200, [
                'ok' => true,
                'data' => $updated,
            ]);
        }

        $fields = [];
        $params = [':id' => $id];

        if (array_key_exists('nickname', $input)) {
            $nickname = trim((string) $input['nickname']);
            if ($nickname === '') {
                jsonResponse(422, [
                    'ok' => false,
                    'error' => 'O campo nickname não pode ser vazio.',
                ]);
            }
            $fields[] = 'nickname = :nickname';
            $params[':nickname'] = $nickname;
        }

        if (array_key_exists('email', $input)) {
            $email = strtolower(trim((string) $input['email']));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(422, [
                    'ok' => false,
                    'error' => 'Informe um e-mail válido.',
                ]);
            }
            $fields[] = 'email = :email';
            $params[':email'] = $email;
        }

        if (!empty($input['password'])) {
            $newPassword = (string) $input['password'];
            if (mb_strlen($newPassword) < 6) {
                jsonResponse(422, [
                    'ok' => false,
                    'error' => 'A nova senha deve ter pelo menos 6 caracteres.',
                ]);
            }
            $fields[] = 'password_hash = :password_hash';
            $params[':password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        if (empty($fields)) {
            jsonResponse(400, [
                'ok' => false,
                'error' => 'Nenhum campo válido enviado para atualização.',
            ]);
        }

        $sql = sprintf(
            'UPDATE players SET %s WHERE id = :id RETURNING id, nickname, email, wins, losses, created_at',
            implode(', ', $fields)
        );
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $updated = $stmt->fetch();

        if (!$updated) {
            jsonResponse(404, [
                'ok' => false,
                'error' => 'Jogador não encontrado.',
            ]);
        }

        jsonResponse(200, [
            'ok' => true,
            'data' => $updated,
        ]);
    }

    if ($method === 'DELETE') {
        $id = parseValidId($idParam);
        if ($id === null) {
            jsonResponse(400, [
                'ok' => false,
                'error' => 'Parâmetro id inválido.',
            ]);
        }

        $stmt = $pdo->prepare('DELETE FROM players WHERE id = :id RETURNING id');
        $stmt->execute([':id' => $id]);
        $deleted = $stmt->fetch();

        if (!$deleted) {
            jsonResponse(404, [
                'ok' => false,
                'error' => 'Jogador não encontrado.',
            ]);
        }

        if (isset($_SESSION['player_id']) && (int) $_SESSION['player_id'] === $id) {
            $_SESSION = [];
        }

        jsonResponse(200, [
            'ok' => true,
            'deleted_id' => (int) $deleted['id'],
        ]);
    }

    jsonResponse(405, [
        'ok' => false,
        'error' => 'Método não permitido.',
    ]);
} catch (Throwable $e) {
    jsonResponse(500, [
        'ok' => false,
        'error' => 'Erro interno no servidor.',
    ]);
}
