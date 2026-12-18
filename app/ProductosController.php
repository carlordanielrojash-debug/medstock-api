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

    public static function actualizar($db, $id)
    {
        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            http_response_code(400);
            echo json_encode(array(
                'error' => 'ID de producto invalido',
            ));
            return;
        }

        $id = (int) $id;

        $stmtCheck = $db->prepare('SELECT * FROM productos WHERE id = :id');
        $stmtCheck->execute(array(':id' => $id));
        $actual = $stmtCheck->fetch();

        if (!$actual) {
            http_response_code(404);
            echo json_encode(array(
                'error' => 'Producto no encontrado',
            ));
            return;
        }

        $rawInput = file_get_contents('php://input');
        $datos = json_decode($rawInput, true);

        if (!is_array($datos)) {
            http_response_code(400);
            echo json_encode(array(
                'error' => 'El cuerpo de la peticion debe ser JSON valido',
            ));
            return;
        }

        $nombre = isset($datos['nombre']) && trim($datos['nombre']) !== ''
            ? trim($datos['nombre'])
            : $actual['nombre'];

        $categoria = isset($datos['categoria']) && trim($datos['categoria']) !== ''
            ? trim($datos['categoria'])
            : $actual['categoria'];

        $stock = isset($datos['stock']) ? (int) $datos['stock'] : (int) $actual['stock'];
        $stockMinimo = isset($datos['stock_minimo']) ? (int) $datos['stock_minimo'] : (int) $actual['stock_minimo'];

        $fechaCaducidad = array_key_exists('fecha_caducidad', $datos)
            ? ($datos['fecha_caducidad'] === '' ? null : $datos['fecha_caducidad'])
            : $actual['fecha_caducidad'];

        $sql = 'UPDATE productos
                SET nombre = :nombre,
                    categoria = :categoria,
                    stock = :stock,
                    stock_minimo = :stock_minimo,
                    fecha_caducidad = :fecha_caducidad
                WHERE id = :id';

        $stmt = $db->prepare($sql);
        $stmt->execute(array(
            ':id' => $id,
            ':nombre' => $nombre,
            ':categoria' => $categoria,
            ':stock' => $stock,
            ':stock_minimo' => $stockMinimo,
            ':fecha_caducidad' => $fechaCaducidad,
        ));

        echo json_encode(array(
            'status' => 'actualizado',
            'data' => array(
                'id' => $id,
                'nombre' => $nombre,
                'categoria' => $categoria,
                'stock' => $stock,
                'stock_minimo' => $stockMinimo,
                'fecha_caducidad' => $fechaCaducidad,
            ),
        ));
    }

    public static function eliminar($db, $id)
    {
        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            http_response_code(400);
            echo json_encode(array(
                'error' => 'ID de producto invalido',
            ));
            return;
        }

        $id = (int) $id;

        $stmt = $db->prepare('DELETE FROM productos WHERE id = :id');
        $stmt->execute(array(':id' => $id));

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(array(
                'error' => 'Producto no encontrado',
            ));
            return;
        }

        echo json_encode(array(
            'status' => 'eliminado',
            'id' => $id,
        ));
    }
}