<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION["id_usuarios"])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

require_once "../config/conexion.php";

try {
    $idManten = isset($_GET['id_manten']) ? (int)$_GET['id_manten'] : null;

    if ($idManten !== null && $idManten > 0) {
        $sql = "SELECT 
                    l.id_log,
                    l.id_manten,
                    l.estado_anterior,
                    l.estado_nuevo,
                    l.id_empleado,
                    l.fecha_hora,
                    COALESCE(CONCAT(u.nombre, ' ', u.apellido), u.nombre, 'Sistema') AS usuario_nombre,
                    r.nombre_rol AS usuario_rol
                FROM logs_auditoria l
                LEFT JOIN usuarios u ON l.id_empleado = u.id_usuarios
                LEFT JOIN roles r ON u.id_rol = r.id_rol
                WHERE l.id_manten = :id_manten
                ORDER BY l.fecha_hora ASC, l.id_log ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_manten' => $idManten]);
    } else {
        $sql = "SELECT 
                    l.id_log,
                    l.id_manten,
                    l.estado_anterior,
                    l.estado_nuevo,
                    l.id_empleado,
                    l.fecha_hora,
                    COALESCE(CONCAT(u.nombre, ' ', u.apellido), u.nombre, 'Sistema') AS usuario_nombre,
                    r.nombre_rol AS usuario_rol
                FROM logs_auditoria l
                LEFT JOIN usuarios u ON l.id_empleado = u.id_usuarios
                LEFT JOIN roles r ON u.id_rol = r.id_rol
                ORDER BY l.fecha_hora DESC, l.id_log DESC
                LIMIT 100";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }

    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($logs, JSON_UNESCAPED_UNICODE);

} catch (\PDOException $e) {
    error_log("Error en obtener_auditoria: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error interno al consultar logs de auditoría']);
}
?>
