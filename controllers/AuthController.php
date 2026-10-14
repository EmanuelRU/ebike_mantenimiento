<?php

class AuthController {
    public function login($email, $pass) {
        if (Usuario::autenticar($email, $pass)) {
            $_SESSION['user'] = $email;
            $_SESSION['rol'] = 'mecanico';
            return true;
        }
        return false;
    }
    public function logout() { session_destroy(); }
    public function requiereAuth() { return isset($_SESSION['user']); }
}