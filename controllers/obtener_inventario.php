<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION["id_usuarios"])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

require_once "../config/conexion.php";
require_once "../models/InventarioModel.php";

try {
    $inventarioModel = new InventarioModel($pdo);
    $items = $inventarioModel->obtenerTodos();

    echo json_encode($items, JSON_UNESCAPED_UNICODE);
} catch (\PDOException $e) {
    error_log("Error en obtener_inventario: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al consultar inventario']);
}
?>