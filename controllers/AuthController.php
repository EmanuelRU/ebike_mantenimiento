<?php
session_start();

require_once "../config/conexion.php";
require_once "../models/Usuario.php";

$usuarioModel = new Usuario($pdo);

$action = $_GET['action'] ?? '';

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = $usuarioModel->login($email, $password);

    if ($user) {
        session_regenerate_id(true);
        $_SESSION['id_usuarios'] = $user['id_usuarios'];
        $_SESSION['nombre']      = $user['nombre'];
        $_SESSION['apellido']    = $user['apellido'];
        $_SESSION['email']       = $user['email'];
        $_SESSION['rol']         = $user['nombre_rol'];
        $_SESSION['telefono']    = $user['telefono'];

        if (in_array($user['nombre_rol'], ['Administrador', 'Gerente', 'Técnico'], true)) {
            header("Location: ../frontend/index.php");
        } else {
            header("Location: ../frontend/views/unauthorized.php");
        }
        exit();
    } else {
        header("Location: ../frontend/views/login.php?error=credenciales_incorrectas");
        exit();
    }
} elseif ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    header("Location: ../frontend/views/logout.php");
    exit();
} else {
    header("Location: ../frontend/views/login.php");
    exit();
}
?>