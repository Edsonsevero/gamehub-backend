<?php

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $pdo = getDbConnection();

    if ($method === 'GET') {
        $stmt = $pdo->query('SELECT id, nickname, email, created_at FROM players ORDER BY id DESC');
        $players = $stmt->fetchAll();

        echo json_encode([
            'ok' => true,
            'data' => $players,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($method === 'POST') {
        $rawInput = file_get_contents('php://input');
        $input = json_decode($rawInput, true);

        if (!is_array($input) || empty($input)) {
            $input = $_POST;
        }

        $nickname = trim((string)($input['nickname'] ?? ''));
        $email = trim((string)($input['email'] ?? ''));

        if ($nickname === '' || $email === '') {
            http_response_code(400);
            echo json_encode([
                'ok' => false,
                'error' => 'Os campos nickname e email são obrigatórios.',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo json_encode([
                'ok' => false,
                'error' => 'Informe um e-mail válido.',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO players (nickname, email) VALUES (:nickname, :email) RETURNING id, nickname, email, created_at'
        );
        $stmt->execute([
            ':nickname' => $nickname,
            ':email' => $email,
        ]);

        $created = $stmt->fetch();

        http_response_code(201);
        echo json_encode([
            'ok' => true,
            'data' => $created,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'error' => 'Método não permitido.',
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    // 23505 = unique_violation no PostgreSQL (ex.: e-mail ou nickname duplicado)
    if ($e->getCode() === '23505') {
        http_response_code(409);
        echo json_encode([
            'ok' => false,
            'error' => 'Já existe um jogador com esse dado único (ex.: email).',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Erro interno no banco de dados.',
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
