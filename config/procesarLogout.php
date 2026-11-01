<?php

session_start();
$usuario = $_SESSION['user'] ?? null;
session_destroy();
header('Location: ../frontend/views/login.php?msg=sesion_cerrada&usuario=' . urlencode($usuario ?? ''));