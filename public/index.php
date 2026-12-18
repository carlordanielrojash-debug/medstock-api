<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if (\['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}


require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/PacientesController.php';
require_once __DIR__ . '/../app/ProductosController.php';
require_once __DIR__ . '/../app/CitasController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET' && ($uri === '/health' || $uri === '/api/health')) {
    echo json_encode(array(
        'status' => 'ok',
        'service' => 'medstock-api',
        'timestamp' => date('c'),
    ));
    exit;
}

if ($uri === '/api/pacientes') {
    try {
        $db = obtenerConexion();

        if ($method === 'GET') {
            PacientesController::listar($db);
            exit;
        }

        if ($method === 'POST') {
            PacientesController::crear($db);
            exit;
        }

        http_response_code(405);
        echo json_encode(array('error' => 'Metodo no permitido para este endpoint'));
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(array(
            'error' => 'Error en el servidor al procesar pacientes',
            'detalle' => $e->getMessage(),
        ));
        exit;
    }
}

if ($uri === '/api/productos') {
    try {
        $db = obtenerConexion();

        if ($method === 'GET') {
            ProductosController::listar($db);
            exit;
        }

        if ($method === 'POST') {
            ProductosController::crear($db);
            exit;
        }

        http_response_code(405);
        echo json_encode(array('error' => 'Metodo no permitido para este endpoint'));
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(array(
            'error' => 'Error en el servidor al procesar productos',
            'detalle' => $e->getMessage(),
        ));
        exit;
    }
}

if (preg_match('#^/api/productos/([^/]+)$#', $uri, $coincidencias)) {
    $idProducto = $coincidencias[1];

    try {
        $db = obtenerConexion();

        if ($method === 'PUT') {
            ProductosController::actualizar($db, $idProducto);
            exit;
        }

        if ($method === 'DELETE') {
            ProductosController::eliminar($db, $idProducto);
            exit;
        }

        http_response_code(405);
        echo json_encode(array('error' => 'Metodo no permitido para este endpoint'));
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(array(
            'error' => 'Error en el servidor al procesar el producto',
            'detalle' => $e->getMessage(),
        ));
        exit;
    }
}

if ($uri === '/api/citas') {
    try {
        $db = obtenerConexion();

        if ($method === 'GET') {
            CitasController::listar($db);
            exit;
        }

        if ($method === 'POST') {
            CitasController::crear($db);
            exit;
        }

        http_response_code(405);
        echo json_encode(array('error' => 'Metodo no permitido para este endpoint'));
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(array(
            'error' => 'Error en el servidor al procesar citas',
            'detalle' => $e->getMessage(),
        ));
        exit;
    }
}

http_response_code(404);
echo json_encode(array(
    'error' => 'Endpoint no encontrado',
    'path' => $uri,
));