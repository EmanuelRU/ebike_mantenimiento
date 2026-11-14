<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// La desactivación solo puede ser realizada por un administrador.
if (!isset($_SESSION['id_usuarios'])) {
    header("Location: ../frontend/views/login.php");
    exit();
}

if (($_SESSION['rol'] ?? '') !== 'Administrador') {
    header("Location: ../frontend/index.php?unauthorized=1");
    exit();
}

require_once __DIR__ . '/../config/conexion.php';

$errores = [];
$mensaje = '';
$tecnicos = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idTecnico = filter_input(INPUT_POST, 'id_usuarios', FILTER_VALIDATE_INT);

    if (!$idTecnico || $idTecnico <= 0) {
        $errores[] = "Seleccione un técnico válido.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "SELECT id_usuarios, nombre, apellido, estado
                 FROM usuarios
                 WHERE id_usuarios = :id AND id_rol = 3
                 LIMIT 1"
            );
            $stmt->execute([':id' => $idTecnico]);
            $tecnico = $stmt->fetch();

            if (!$tecnico) {
                $errores[] = "El técnico seleccionado no existe.";
            } elseif (strtolower($tecnico['estado'] ?? '') !== 'activo') {
                $errores[] = "Esta cuenta ya se encuentra inactiva.";
            } else {
                $stmt = $pdo->prepare(
                    "UPDATE usuarios
                     SET estado = 'inactivo'
                     WHERE id_usuarios = :id AND id_rol = 3 AND estado = 'activo'"
                );
                $stmt->execute([':id' => $idTecnico]);

                if ($stmt->rowCount() > 0) {
                    header("Location: deactivate.php?success=1");
                    exit();
                }

                $errores[] = "No fue posible desactivar la cuenta. Actualice la página e intente nuevamente.";
            }
        } catch (PDOException $e) {
            error_log("Error al desactivar técnico: " . $e->getMessage());
            $errores[] = "Ocurrió un error al desactivar el técnico. Intente nuevamente.";
        }
    }
}

try {
    $stmt = $pdo->prepare(
        "SELECT id_usuarios, nombre, apellido, email, telefono
         FROM usuarios
         WHERE id_rol = 3 AND estado = 'activo'
         ORDER BY nombre, apellido"
    );
    $stmt->execute();
    $tecnicos = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error al consultar técnicos activos: " . $e->getMessage());
    $errores[] = "No fue posible cargar la lista de técnicos.";
}
?>
