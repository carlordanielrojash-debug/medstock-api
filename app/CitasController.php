<?php

class CitasController
{
    public static function listar($db)
    {
        $sql = 'SELECT c.id, c.paciente_id, p.nombre_completo AS paciente,
                       c.usuario_id, c.fecha_hora, c.motivo, c.estado, c.creado_en
                FROM citas c
                INNER JOIN pacientes p ON p.id = c.paciente_id
                ORDER BY c.fecha_hora DESC';

        $stmt = $db->query($sql);
        $citas = $stmt->fetchAll();

        echo json_encode(array(
            'status' => 'ok',
            'total' => count($citas),
            'data' => $citas,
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

        $pacienteId = isset($datos['paciente_id']) ? (int) $datos['paciente_id'] : 0;
        $fechaHora  = isset($datos['fecha_hora']) ? trim($datos['fecha_hora']) : '';
        $motivo     = isset($datos['motivo']) ? trim($datos['motivo']) : '';
        $estado     = isset($datos['estado']) && trim($datos['estado']) !== ''
            ? trim($datos['estado'])
            : 'programada';

        if ($pacienteId <= 0 || $fechaHora === '' || $motivo === '') {
            http_response_code(422);
            echo json_encode(array(
                'error' => 'Los campos paciente_id, fecha_hora y motivo son obligatorios',
            ));
            return;
        }

        $estadosPermitidos = array('programada', 'completada', 'cancelada');
        if (!in_array($estado, $estadosPermitidos, true)) {
            http_response_code(422);
            echo json_encode(array(
                'error' => 'Estado invalido. Usa: programada, completada o cancelada',
            ));
            return;
        }

        $stmtPaciente = $db->prepare('SELECT id FROM pacientes WHERE id = :id');
        $stmtPaciente->execute(array(':id' => $pacienteId));
        if (!$stmtPaciente->fetch()) {
            http_response_code(404);
            echo json_encode(array(
                'error' => 'El paciente indicado no existe',
            ));
            return;
        }

        $usuarioId = isset($datos['usuario_id']) && (int) $datos['usuario_id'] > 0
            ? (int) $datos['usuario_id']
            : null;

        $sql = 'INSERT INTO citas (paciente_id, usuario_id, fecha_hora, motivo, estado)
                VALUES (:paciente_id, :usuario_id, :fecha_hora, :motivo, :estado)';

        $stmt = $db->prepare($sql);
        $stmt->execute(array(
            ':paciente_id' => $pacienteId,
            ':usuario_id'  => $usuarioId,
            ':fecha_hora'  => $fechaHora,
            ':motivo'      => $motivo,
            ':estado'      => $estado,
        ));

        $nuevoId = (int) $db->lastInsertId();

        http_response_code(201);
        echo json_encode(array(
            'status' => 'creado',
            'id' => $nuevoId,
            'data' => array(
                'id' => $nuevoId,
                'paciente_id' => $pacienteId,
                'usuario_id' => $usuarioId,
                'fecha_hora' => $fechaHora,
                'motivo' => $motivo,
                'estado' => $estado,
            ),
        ));
    }
}