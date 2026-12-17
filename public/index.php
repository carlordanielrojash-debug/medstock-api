<?php
header('Content-Type: application/json; charset=utf-8');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/health' || $uri === '/api/health') {
    echo json_encode([
        'status' => 'ok',
        'service' => 'medstock-api',
        'timestamp' => date('c'),
    ]);
    exit;
}

http_response_code(404);
echo json_encode([
    'error' => 'Endpoint no encontrado',
    'path' => $uri,
]);