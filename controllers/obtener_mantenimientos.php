<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION["id_usuarios"])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

require_once "../config/conexion.php";
require_once "../models/MantenimientoModel.php";

try {
    // Si se especifica un ID particular, retornar el detalle completo con repuestos
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = (int)$_GET['id'];
        $mantenimientoModel = new MantenimientoModel($pdo);
        $detalle = $mantenimientoModel->obtenerPorId($id);

        if (!$detalle) {
            http_response_code(404);
            echo json_encode(['error' => 'Mantenimiento no encontrado']);
            exit();
        }

        echo json_encode($detalle, JSON_UNESCAPED_UNICODE);
        exit();
    }

    // Listado general de mantenimientos
    $sql = "SELECT 
                m.id_manten,
                m.fecha_ingreso,
                m.id_tecnico,
                m.diagnostico,
                m.tipo_manten,
                m.estado,
                m.costo,
                m.fecha_salida,
                m.id_bicicleta,
                m.id_repuesto,
                COALESCE(NULLIF(m.modelo, ''), b.modelo, 'EcoBike') AS modelo
            FROM mantenimientos m
            LEFT JOIN bicicletas b ON m.id_bicicleta = b.id_bicicleta
            ORDER BY m.id_manten DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $mantenimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($mantenimientos, JSON_UNESCAPED_UNICODE);

} catch (\PDOException $e) {
    error_log("Error en obtener_mantenimientos: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error interno al consultar los mantenimientos']);
}
?>
