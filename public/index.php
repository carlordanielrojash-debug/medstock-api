<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/PacientesController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET' && ($uri === '/health' || $uri === '/api/health')) {
    echo json_encode([
        'status' => 'ok',
        'service' => 'medstock-api',
        'timestamp' => date('c'),
    ]);
    exit;
}

if ($method === 'GET' && $uri === '/api/pacientes') {
    try {
        $db = obtenerConexion();
        PacientesController::listar($db);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'error' => 'Error al consultar pacientes',
            'detalle' => $e->getMessage(),
        ]);
    }
    exit;
}

http_response_code(404);
echo json_encode([
    'error' => 'Endpoint no encontrado',
    'path' => $uri,
]);