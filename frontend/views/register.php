<?php include '../config/conexion.php'; ?>
<h1>Registro de usuario</h1>
<form method="post" action="config/procesarRegistro.php">
    <input name="nombre" placeholder="Nombre">
    <input name="email" placeholder="Correo">
    <input name="pass" type="password" placeholder="Contraseña">
    <button type="submit">Registrar</button>
</form>