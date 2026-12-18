<?php

class ProductosController
{
    public static function listar($db)
    {
        $stmt = $db->query(
            'SELECT id, nombre, categoria, stock, stock_minimo, fecha_caducidad, actualizado_en
             FROM productos
             ORDER BY id DESC'
        );
        $productos = $stmt->fetchAll();

        echo json_encode(array(
            'status' => 'ok',
            'total' => count($productos),
            'data' => $productos,
        ));
    }

    public static function crear($db)
    {
        $rawInput = file_get_contents('php://input');
        $datos = json_decode($rawInput, true);

        if (!is_array($datos)) {
            http_response_code(400);
            echo json_encode(array(
                'error' => 'El cuerpo de la peticion debe ser JSON valido',
            ));
            return;
        }

        $nombre = isset($datos['nombre']) ? trim($datos['nombre']) : '';
        $categoria = isset($datos['categoria']) ? trim($datos['categoria']) : '';

        if ($nombre === '' || $categoria === '') {
            http_response_code(422);
            echo json_encode(array(
                'error' => 'Los campos nombre y categoria son obligatorios',
            ));
            return;
        }

        $stock = isset($datos['stock']) ? (int) $datos['stock'] : 0;
        $stockMinimo = isset($datos['stock_minimo']) ? (int) $datos['stock_minimo'] : 5;
        $fechaCaducidad = isset($datos['fecha_caducidad']) && trim($datos['fecha_caducidad']) !== ''
            ? trim($datos['fecha_caducidad'])
            : null;

        $sql = 'INSERT INTO productos (nombre, categoria, stock, stock_minimo, fecha_caducidad)
                VALUES (:nombre, :categoria, :stock, :stock_minimo, :fecha_caducidad)';

        $stmt = $db->prepare($sql);
        $stmt->execute(array(
            ':nombre' => $nombre,
            ':categoria' => $categoria,
            ':stock' => $stock,
            ':stock_minimo' => $stockMinimo,
            ':fecha_caducidad' => $fechaCaducidad,
        ));

        $nuevoId = (int) $db->lastInsertId();

        http_response_code(201);
        echo json_encode(array(
            'status' => 'creado',
            'id' => $nuevoId,
            'data' => array(
                'id' => $nuevoId,
                'nombre' => $nombre,
                'categoria' => $categoria,
                'stock' => $stock,
                'stock_minimo' => $stockMinimo,
                'fecha_caducidad' => $fechaCaducidad,
            ),
        ));
    }
}