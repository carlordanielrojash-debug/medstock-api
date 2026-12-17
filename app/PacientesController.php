<?php

class PacientesController
{
    public static function listar(PDO $db): void
    {
        $stmt = $db->query(
            'SELECT id, nombre_completo, telefono, fecha_nacimiento, alergias, creado_en
             FROM pacientes
             ORDER BY id DESC'
        );
        $pacientes = $stmt->fetchAll();

        echo json_encode([
            'status' => 'ok',
            'total' => count($pacientes),
            'data' => $pacientes,
        ]);
    }
}