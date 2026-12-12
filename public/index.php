
<?php

header('Content-Type: application/json; charset=utf-8');

// Identifica a requisicao recebida
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Inicializa a resposta
$response = [];
$statusCode = 200;

// Rota principal
if ($method === 'GET' && $path === '/') {

    $response = [
        'application' => 'GameHub Backend',
        'version' => '1.0.0',
        'status' => 'online'
    ];

// Verifica a saude da API
} elseif ($method === 'GET' && $path === '/health') {

    $response = [
        'status' => 'healthy',
        'message' => 'GameHub API is operational'
    ];

// Cadastro de jogadores
} elseif ($method === 'POST' && $path === '/players') {

    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {

        $statusCode = 400;

        $response = [
            'error' => 'Invalid JSON'
        ];

    } elseif (
        empty($data['nickname']) ||
        empty($data['email']) ||
        !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
    ) {

        $statusCode = 422;

        $response = [
            'error' => 'Invalid player data'
        ];

    } else {

        $statusCode = 201;

        $response = [
            'message' => 'Player created successfully',
            'player' => [
                'nickname' => trim($data['nickname']),
                'email' => $data['email']
            ]
        ];
    }

// Rota inexistente
} else {

    $statusCode = 404;

    $response = [
        'error' => 'Not Found',
        'message' => 'Endpoint not found'
    ];
}

// Envia o codigo HTTP
http_response_code($statusCode);

// Devolve a resposta em JSON
echo json_encode($response, JSON_PRETTY_PRINT);
