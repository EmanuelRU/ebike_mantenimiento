<?php

class AuthController {
    public function login($email, $pass) {
        if (Usuario::validar($email, $pass)) { $_SESSION['user'] = $email; return true; }
        return false;
    }
    public function logout() { session_destroy(); }
}