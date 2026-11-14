<?php
require_once __DIR__ . '/../config/conexion.php';

$errores = [];
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre  = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirmar_password  = $_POST['confirmar_password'] ?? '';
    $estado = 'activo';
    $id_rol = '3';
    $telefono = trim($_POST['telefono'] ?? '');

    $expNombre = "/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u";
    if (empty($nombre)) {
        $errores["nombre"] = "Error: Debe de ingresar un nombre.";
    } elseif (!preg_match($expNombre, $nombre)) {
        $errores["nombre"] = "Error: El nombre solo debe contener letras y espacios.";
    }

    if (empty($apellido)) {
        $errores["apellido"] = "Error: Debe de ingresar un apellido.";
    } elseif (!preg_match($expNombre, $apellido)) {
        $errores["apellido"] = "Error: El apellido solo debe contener letras y espacios.";
    }

    if (empty($email)) {
        $errores["email"] = "Error: Debe de ingresar un correo electrónico.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores["email"] = "Error: El formato del correo electrónico no es válido.";
    } else {
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = :email");
        $stmt_check->execute([':email' => $email]);
        if ($stmt_check->fetchColumn() > 0) {
            $errores["email"] = "Error: El correo electrónico ya se encuentra registrado.";
        }
    }

    $expTelefono = "/^[0-9]{10}$/";
    if (empty($telefono)) {
        $errores["telefono"] = "Error: Debe de ingresar un teléfono.";
    } elseif (!preg_match($expTelefono, $telefono)) {
        $errores["telefono"] = "Error: El teléfono debe contener solo números (10 dígitos).";
    }

    $expPassword = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/";
    if (strlen($password) >= 1 || strlen($confirmar_password) >=1) {
        if ($password !== $confirmar_password) {
            $errores["confirmar_password"] = "Error: Las contraseñas no coinciden.";
        }
        if (!preg_match($expPassword, $password)) {
        $errores["password"] = "Error: La contraseña debe tener al menos 8 caracteres, incluir una letra mayúscula, una minúscula y un número.";
        }
    }

    if (empty($errores)) {
        try {
            $pdo->beginTransaction();
            if (empty($password)) {
                $password = 'Tecnico123';
            }
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            $sql_reg = "INSERT INTO usuarios (nombre, apellido, email, password, estado, id_rol, telefono) VALUES (:nombre, :apellido, :email, :password, :estado, :id_rol, :telefono)";
            $stmt_reg = $pdo->prepare($sql_reg);
            $stmt_reg->execute([
                ':nombre' => $nombre,
                ':apellido' => $apellido,
                ':email' => $email,
                ':password' => $passwordHash,
                ':estado' => $estado,
                ':id_rol' => (int) $id_rol,
                ':telefono' => $telefono,
            ]);

            $pdo->commit();

            echo "<script>
            window.addEventListener('load', function () {
                Swal.fire({
                    icon: 'success',
                    title: '¡Técnico registrado correctamente!',
                    text: 'El técnico fue registrado en el sistema.'
                });
            });
            </script>";
            $_POST = [];

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $mensaje = "<div class='errores-box'>Error al registrar el técnico. Intente nuevamente.</div>";
        }
    }
}
?>