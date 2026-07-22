<?php include '../config/conexion.php'; ?>
<h1>Iniciar sesión</h1>
<form method="post" action="config/procesarLogin.php">
    <input name="email" placeholder="Correo">
    <input name="pass" type="password" placeholder="Contraseña">
    <button type="submit">Ingresar</button>
</form>