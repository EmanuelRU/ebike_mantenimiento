<?php

session_start();

if (!isset($_SESSION["id_usuarios"])) {
    http_response_code(401);
    echo "unauthorized";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../frontend/views/profile.php");
    exit();
}

require_once __DIR__ . '/../config/conexion.php';

$requestedTheme = $_POST['theme'] ?? null;

$themeAct = $_SESSION['theme'] ?? 'light';
if (!in_array($themeAct, ['light', 'dark'], true)) {
    $themeAct = 'light';
}

if ($requestedTheme !== null) {
    if (!in_array($requestedTheme, ['light', 'dark'], true)) {
        http_response_code(400);
        echo "invalid_theme";
        exit();
    }
    $newTheme = $requestedTheme;
} else {
    if ($themeAct = 'light') {
        $newTheme = 'dark';
    } else {
        $newTheme = 'light';
    }
}

try {
    $sql = "UPDATE usuarios SET theme = :theme WHERE id_usuarios = :id_usuarios";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":theme" => $newTheme,
        ":id_usuarios" => $_SESSION["id_usuarios"],
    ]);

    $_SESSION['theme'] = $newTheme;

    http_response_code(200);
    echo $newTheme;
    exit();
} catch (PDOException $e) {
    error_log("Error al actualizar el tema: " . $e->getMessage());
    http_response_code(500);
    echo "update_failed";
    exit();
}