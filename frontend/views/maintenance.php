<?php include '../config/conexion.php'; ?>
<h1>Programar mantenimiento</h1>
<div class="card">
    <form method="post" action="config/procesarMantenimiento.php">
        <input name="bicicleta_id" placeholder="ID bicicleta">
        <input name="tipo" placeholder="Tipo de servicio">
        <input name="fecha" type="date">
        <button type="submit">Programar</button>
    </form>
</div>