<?php

session_start();
require_once '../models/Usuario.php';
$ctrl = new AuthController();
if ($ctrl->login($_POST['email'] ?? '', $_POST['pass'] ?? '')) {
    header('Location: ../frontend/index.php');
    exit;
}
header('Location: ../frontend/views/login.php?error=1');