<?php
require_once("conexion.php");

$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    $expEmail = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";

    if (empty($email) || !preg_match($expEmail, $email)) {
        $errores["email"] = "Ingrese un correo electrónico válido.";
    }

    if (empty($password)) {
        $errores["password"] = "Ingrese la contraseña.";
    }

    if (empty($errores)) {
        try {
            $sql = "SELECT
                        u.id_usuarios,
                        u.nombre,
                        u.apellido,
                        u.email,
                        u.password,
                        u.estado,
                        u.telefono,
                        u.foto_perfil,
                        u.theme,
                        r.nombre_rol
                    FROM usuarios u
                    INNER JOIN roles r ON u.id_rol = r.id_rol
                    WHERE u.email = :email
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);
            $stmt->execute(["email" => $email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($password, $usuario["password"])) {
                if (strtolower($usuario["estado"] ?? '') !== 'activo') {
                    $errores["general"] = "Esta cuenta de usuario se encuentra inactiva.";
                } else {
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    session_regenerate_id(true);

                    $_SESSION["id_usuarios"] = $usuario["id_usuarios"];
                    $_SESSION["nombre"]      = $usuario["nombre"];
                    $_SESSION["apellido"]    = $usuario["apellido"];
                    $_SESSION["email"]       = $usuario["email"];
                    $_SESSION["rol"]         = $usuario["nombre_rol"];
                    $_SESSION["telefono"]    = $usuario["telefono"];
                    $_SESSION["foto_perfil"] = $usuario["foto_perfil"] ?? null;
                    $_SESSION["theme"]       = $usuario["theme"];

                    switch ($usuario["nombre_rol"]) {
                        case "Administrador":
                        case "Gerente":
                        case "Técnico":
                            header("Location: ../index.php");
                            exit();

                        case "Usuario":
                        case "Invitado":
                            header("Location: unauthorized.php");
                            exit();

                        default:
                            $_SESSION = [];
                            session_destroy();
                            $errores["general"] = "Rol de usuario no autorizado para acceder.";
                            break;
                    }
                }
            } else {
                $errores["general"] = "Credenciales incorrectas.";
            }
        } catch (\PDOException $e) {
            error_log("Error en autenticación: " . $e->getMessage());
            $errores["general"] = "Error al procesar la solicitud. Intente nuevamente.";
        }
    }
}
?>