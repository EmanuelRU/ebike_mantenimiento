<?php
// Configuración de las credenciales del servidor de base de datos (XAMPP / Laragon)
$host     = '127.0.0.1';
$db       = 'ebike_mantenimiento';
$user     = 'root';
$password = ''; // Por defecto en XAMPP y Laragon viene vacío
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (\PDOException $e) {
    // Intento con 'secreto' para entornos locales específicos
    try {
        $pdo = new PDO($dsn, $user, 'secreto', $options);
    } catch (\PDOException $e2) {
        error_log("Error de conexión PDO: " . $e->getMessage());
        die("Error: No se pudo conectar a la base de datos. Verifique que MySQL esté en ejecución.");
    }
}
?>