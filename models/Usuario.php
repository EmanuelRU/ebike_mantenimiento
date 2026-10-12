<?php

class Usuario {
    public static function validar($email, $pass) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && strlen($pass) >= 6;
    }
    public static function existe($email) { return false; }
    public static function autenticar($email, $pass) {
        return self::validar($email, $pass);
    }
}