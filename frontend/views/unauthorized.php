<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION = [];
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Restringido - EMS</title>
    <link rel="stylesheet" href="../assets/css/unauthorizedstyles.css">
    <script src="../assets/js/sweetalert2@11.js"></script>
</head>

<body>

<div class="card-container">
    <div class="logo-wrapper">
        <img src="../assets/img/ems.png" alt="EMS Logo" class="logo-img">
        <span class="subtitle">eBike Management System</span>
    </div>

    <div class="status-error">
        <span class="dot-error"></span> Acceso restringido
    </div>

    <h1 class="title">Permisos insuficientes</h1>
    <p class="message-box">
        Tu cuenta no cuenta con permisos de <strong>Administrador</strong>, <strong>Gerente</strong> o <strong>Técnico</strong> para acceder a este módulo de taller.
    </p>

    <div class="actions">
        <a href="login.php" class="btn btn-primary">
            Volver a iniciar sesión
        </a>
    </div>

    <p class="footer-text">Sistema de Gestión de Mantenimiento</p>
</div>

</body>
</html>