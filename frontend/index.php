<?php

session_start();
if (!isset($_SESSION['user']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header('Location: views/login.php');
    exit;
}
$page = $_GET['page'] ?? 'login';
$allowed = ['login','register','inventory','maintenance','profile','detail','deactivate','audit','logout'];
if (!in_array($page, $allowed)) { $page = 'login'; }
include "views/$page.php";