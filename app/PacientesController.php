<?php

class PacientesController
{
    public static function listar($db)
    {
        $stmt = $db->query(
            'SELECT id, nombre_completo, telefono, fecha_nacimiento, alergias, creado_en
             FROM pacientes
             ORDER BY id DESC'
        );
        $pacientes = $stmt->fetchAll();

        echo json_encode(array(
            'status' => 'ok',
            'total' => count($pacientes),
            'data' => $pacientes,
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

        $nombre = isset($datos['nombre_completo']) ? trim($datos['nombre_completo']) : '';
        if ($nombre === '') {
            http_response_code(422);
            echo json_encode(array(
                'error' => 'El campo nombre_completo es obligatorio',
            ));
            return;
        }

        $telefono = isset($datos['telefono']) && trim($datos['telefono']) !== ''
            ? trim($datos['telefono'])
            : null;

        $fechaNacimiento = isset($datos['fecha_nacimiento']) && trim($datos['fecha_nacimiento']) !== ''
            ? trim($datos['fecha_nacimiento'])
            : null;

        $alergias = isset($datos['alergias']) && trim($datos['alergias']) !== ''
            ? trim($datos['alergias'])
            : null;

        $sql = 'INSERT INTO pacientes (nombre_completo, telefono, fecha_nacimiento, alergias)
                VALUES (:nombre_completo, :telefono, :fecha_nacimiento, :alergias)';

        $stmt = $db->prepare($sql);
        $stmt->execute(array(
            ':nombre_completo' => $nombre,
            ':telefono' => $telefono,
            ':fecha_nacimiento' => $fechaNacimiento,
            ':alergias' => $alergias,
        ));

        $nuevoId = (int) $db->lastInsertId();

        http_response_code(201);
        echo json_encode(array(
            'status' => 'creado',
            'id' => $nuevoId,
            'data' => array(
                'id' => $nuevoId,
                'nombre_completo' => $nombre,
                'telefono' => $telefono,
                'fecha_nacimiento' => $fechaNacimiento,
                'alergias' => $alergias,
            ),
        ));
    }
}