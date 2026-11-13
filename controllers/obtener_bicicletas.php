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
    $sql = "SELECT 
                id_bicicleta,
                modelo,
                codigo_qr,
                num_serie,
                estado,
                nivel_bateria
            FROM bicicletas 
            ORDER BY modelo ASC, id_bicicleta ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $bicicletas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($bicicletas, JSON_UNESCAPED_UNICODE);

} catch (\PDOException $e) {
    error_log("Error en obtener_bicicletas: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error al consultar la flota de bicicletas']);
}
?>
