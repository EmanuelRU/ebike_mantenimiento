<?php

class RegisterController {
    public function registrar($datos) {
        return !empty($datos['nombre']) && !empty($datos['email']);
    }
}