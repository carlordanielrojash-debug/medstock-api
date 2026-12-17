<?php

function cargarEnv(string ): void
{
    if (!file_exists()) {
        return;
    }

     = file(, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ( as ) {
         = trim();
        if ( === '' || str_starts_with(, '#')) {
            continue;
        }
        [, ] = array_pad(explode('=', , 2), 2, '');
        [trim()] = trim();
    }
}

function obtenerConexion(): PDO
{
    cargarEnv(__DIR__ . '/../.env');

    System.Management.Automation.Internal.Host.InternalHost = ['DB_HOST'] ?? '127.0.0.1';
     = ['DB_PORT'] ?? '3306';
       = ['DB_NAME'] ?? 'medstock_db';
     = ['DB_USER'] ?? 'root';
     = ['DB_PASS'] ?? 'rootroot';

     = "mysql:host={System.Management.Automation.Internal.Host.InternalHost};port={};dbname={};charset=utf8mb4";

    return new PDO(, , , [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
