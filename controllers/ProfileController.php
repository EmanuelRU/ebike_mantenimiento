<?php

class ProfileController {
    public function editar($id, $datos) {
        return !empty($datos['nombre']) && filter_var($datos['email'] ?? '', FILTER_VALIDATE_EMAIL) !== false;
    }
    public function perfil($id) {
        return ['id' => $id, 'nombre' => 'Usuario EMS', 'email' => 'user@example.com', 'rol' => 'mecanico'];
    }
    public function requiereSesion() { return isset($_SESSION['user']); }
}