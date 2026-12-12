<?php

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
        if ($idParam !== null) {
            $id = parseValidId($idParam);
            if ($id === null) {
                jsonResponse(400, [
                    'ok' => false,
                    'error' => 'Parâmetro id inválido.',
                ]);
            }

            $stmt = $pdo->prepare(
                'SELECT id, nickname, email, created_at FROM players WHERE id = :id'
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
            'SELECT id, nickname, email, created_at FROM players ORDER BY id DESC'
        );
        $players = $stmt->fetchAll();

        jsonResponse(200, [
            'ok' => true,
            'data' => $players,
        ]);
    }

    if ($method === 'POST') {
        $input = readJsonOrFormInput();
        $nickname = trim((string) ($input['nickname'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));

        if ($nickname === '' || $email === '') {
            jsonResponse(400, [
                'ok' => false,
                'error' => 'Os campos nickname e email são obrigatórios.',
            ]);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonResponse(422, [
                'ok' => false,
                'error' => 'Informe um e-mail válido.',
            ]);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO players (nickname, email) VALUES (:nickname, :email) RETURNING id, nickname, email, created_at'
        );
        $stmt->execute([
            ':nickname' => $nickname,
            ':email' => $email,
        ]);

        $created = $stmt->fetch();

        jsonResponse(201, [
            'ok' => true,
            'data' => $created,
        ]);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $id = parseValidId($idParam);
        if ($id === null) {
            jsonResponse(400, [
                'ok' => false,
                'error' => 'Informe um id válido na query string (?id=...).',
            ]);
        }

        $input = readJsonOrFormInput();
        $fields = [];
        $params = [':id' => $id];

        if (array_key_exists('nickname', $input)) {
            $nickname = trim((string) $input['nickname']);
            if ($nickname === '') {
                jsonResponse(400, [
                    'ok' => false,
                    'error' => 'O campo nickname não pode ser vazio.',
                ]);
            }
            $fields[] = 'nickname = :nickname';
            $params[':nickname'] = $nickname;
        }

        if (array_key_exists('email', $input)) {
            $email = trim((string) $input['email']);
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(422, [
                    'ok' => false,
                    'error' => 'Informe um e-mail válido.',
                ]);
            }
            $fields[] = 'email = :email';
            $params[':email'] = $email;
        }

        if (empty($fields)) {
            jsonResponse(400, [
                'ok' => false,
                'error' => 'Envie ao menos nickname ou email para atualizar.',
            ]);
        }

        $sql = sprintf(
            'UPDATE players SET %s WHERE id = :id RETURNING id, nickname, email, created_at',
            implode(', ', $fields)
        );
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $updated = $stmt->fetch();

        if (!$updated) {
            jsonResponse(404, [
                'ok' => false,
                'error' => 'Jogador não encontrado para atualização.',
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
                'error' => 'Informe um id válido na query string (?id=...).',
            ]);
        }

        $stmt = $pdo->prepare('DELETE FROM players WHERE id = :id RETURNING id');
        $stmt->execute([':id' => $id]);
        $deleted = $stmt->fetch();

        if (!$deleted) {
            jsonResponse(404, [
                'ok' => false,
                'error' => 'Jogador não encontrado para remoção.',
            ]);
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
} catch (PDOException $e) {
    if ($e->getCode() === '23505') {
        jsonResponse(409, [
            'ok' => false,
            'error' => 'Já existe um jogador com esse dado único (ex.: email ou nickname).',
        ]);
    }

    jsonResponse(500, [
        'ok' => false,
        'error' => 'Erro interno no banco de dados.',
    ]);
} catch (Throwable $e) {
    jsonResponse(500, [
        'ok' => false,
        'error' => $e->getMessage(),
    ]);
}
