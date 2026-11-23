<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION["id_usuarios"])) {
    header("Location: ../index.php");
    exit();
}
include("../../config/procesarLogin.php");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EMS Taller de Mantenimiento</title>
    <link rel="stylesheet" href="../assets/css/loginstyles.css">
    <script src="../assets/js/sweetalert2@11.js"></script>
</head>

<body>

    <div class="contenedor">

        <div class="header-login">
            <img src="../assets/img/ems.png" alt="EMS Logo" class="logo-img">
        </div>

        <div class="info-box">
            <strong>Ingrese su correo y contraseña<br>para acceder al sistema EMS</strong>
        </div>

        <?php if (!empty($errores["general"])): ?>
            <p class="error" style="text-align: center; margin-bottom: 15px; font-weight: bold; background: #fee2e2; padding: 8px; border-radius: 6px;">
                <?= htmlspecialchars($errores["general"]) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="campo">
                <label for="email">Correo Electrónico</label>
                <div class="input-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <input type="email" id="email" name="email" placeholder="Ingresa tu correo" value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <?php if (isset($errores["email"])): ?>
                    <p class="error"><?= htmlspecialchars($errores["email"]) ?></p>
                <?php endif; ?>
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <div class="input-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                </div>
                <?php if (isset($errores["password"])): ?>
                    <p class="error"><?= htmlspecialchars($errores["password"]) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Acceder</button>

        </form>

    </div>
    
    <script>
        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function () {
            window.location.replace("login.php");
        };
    </script>

</body>
</html>