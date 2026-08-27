<?php include '../config/conexion.php'; ?>
<h1>Editar perfil</h1>
<div class="card">
    <form method="post" action="config/procesarPerfil.php">
        <input name="nombre" placeholder="Nombre completo">
        <button type="submit">Actualizar</button>
    </form>
</div>