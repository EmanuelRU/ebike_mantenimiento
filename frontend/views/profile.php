<?php include '../config/conexion.php'; ?>
<h1>Mi perfil</h1>
<div class="card">
    <form method="post" action="config/procesarPerfil.php">
        <input name="nombre" placeholder="Nombre completo">
        <input name="email" placeholder="Correo">
        <button type="submit">Guardar cambios</button>
    </form>
</div>