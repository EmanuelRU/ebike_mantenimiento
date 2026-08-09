<?php

require_once 'models/InventarioModel.php';
class InventoryController {
    public function index() { return (new InventarioModel())->listar(); }
    public function agregar($datos) { return (new InventarioModel())->agregar($datos); }
}