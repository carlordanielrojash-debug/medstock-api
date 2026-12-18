<?php

function cargarEnv($ruta)
{
    if (!file_exists($ruta)) {
        return;
    }

    $lineas = file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lineas as $linea) {
        $linea = trim($linea);
        if ($linea === '' || strpos($linea, '#') === 0) {
            continue;
        }
        $partes = explode('=', $linea, 2);
        $clave = trim($partes[0]);
        $valor = isset($partes[1]) ? trim($partes[1]) : '';
        $_ENV[$clave] = $valor;
    }
}

function obtenerConexion()
{
    cargarEnv(__DIR__ . '/../.env');

    $host = isset($_ENV['DB_HOST']) ? $_ENV['DB_HOST'] : '127.0.0.1';
    $port = isset($_ENV['DB_PORT']) ? $_ENV['DB_PORT'] : '3306';
    $db   = isset($_ENV['DB_NAME']) ? $_ENV['DB_NAME'] : 'medstock_db';
    $user = isset($_ENV['DB_USER']) ? $_ENV['DB_USER'] : 'root';
    $pass = isset($_ENV['DB_PASS']) ? $_ENV['DB_PASS'] : '';

    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";

    return new PDO($dsn, $user, $pass, array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ));
}