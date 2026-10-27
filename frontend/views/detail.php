<?php include '../config/conexion.php'; ?>
<h1>Detalle de bicicleta</h1>
<div id="detalle-bicicleta" class="card">
    <p id="detalle-texto">Selecciona una bicicleta del inventario para ver sus datos.</p>
</div>
<script src="../assets/js/components.js"></script>
<script src="../assets/js/data.js" type="module"></script>
<script>
import { bicicletas } from '../assets/js/data.js';
var b = bicicletas.find(function(x){ return x.id === 1; });
if (b) {
    document.getElementById('detalle-texto').textContent =
        b.marca + ' ' + b.modelo + ' (' + b.anio + ') - Estado: ' + b.estado;
}
</script>