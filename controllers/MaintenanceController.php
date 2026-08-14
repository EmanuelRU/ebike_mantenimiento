<?php

require_once 'models/MantenimientoModel.php';
class MaintenanceController {
    public function programar($idBici, $tipo, $fecha) {
        return (new MantenimientoModel())->registrar($idBici, $tipo, $fecha);
    }
    public function historial($idBici) {
        return (new MantenimientoModel())->historial($idBici);
    }
}