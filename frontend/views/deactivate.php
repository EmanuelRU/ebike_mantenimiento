<?php include '../config/conexion.php'; ?>
<h1>Desactivar bicicleta</h1>
<div class="card alert alert-danger">
    <p>¿Estás seguro de desactivar esta bicicleta?</p>
</div>
<form method="post" action="config/procesarDesactivar.php">
    <input name="id" type="hidden">
    <button type="submit" class="btn">Desactivar</button>
    <a href="inventory.php" style="margin-left:8px;">Cancelar</a>
</form>