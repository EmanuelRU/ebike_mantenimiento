<?php

class InventoryController {
    public function index() { return (new InventarioModel())->listar(); }
    public function agregar($datos) { return (new InventarioModel())->agregar($datos); }
    public function filtrar($marca) {
        return (new InventarioModel())->listar()->filter(function($b) use ($marca) {
            return stripos($b->marca ?? '', $marca) !== false;
        });
    }
}