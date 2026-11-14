<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../frontend/views/edit_profile.php");
    exit();
}

require_once "../config/conexion.php";

    $errores = [];

    $nombre = trim($_POST["nombre"] ?? '');
    $apellido = trim($_POST["apellido"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $telefono = trim($_POST["telefono"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirmar_password = $_POST["confirmar_password"] ?? '';

    $expTelefono = "/^\+?\d{7,15}$/";
    $expPassword = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/";

    $sql = "SELECT password, foto_perfil FROM usuarios WHERE id_usuarios = :id_usuarios";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id_usuarios" => $_SESSION["id_usuarios"]]);

    $usuarioActual = $stmt->fetch(PDO::FETCH_ASSOC);

    $passwordActual = $usuarioActual["password"];
    $fotoActual = $usuarioActual["foto_perfil"];

    if (empty($nombre)) {
        $errores["nombre"] = "Ingrese el nombre.";
    }

    if (empty($apellido)) {
        $errores["apellido"] = "Ingrese el apellido.";
    }

    if (empty($email)) {
        $errores["email"] = "Ingrese el correo electrónico.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores["email"] = "Correo inválido.";
    }

    if (empty($telefono)) {
        $errores["telefono"] = "Ingrese el teléfono de contacto.";
    } elseif (!preg_match($expTelefono, $telefono)) {
        $errores["telefono"] = "Teléfono inválido. Debe contener entre 7 y 15 dígitos, opcionalmente con un '+' al inicio.";
    }
    if (!empty($password) || !empty($confirmar_password)) {
        if ($password !== $confirmar_password) {
            $errores["confirmar_password"] = "Las contraseñas no coinciden.";
        } elseif (password_verify($password, $passwordActual)) {
            $errores["password"] = "La nueva contraseña no puede ser igual a la anterior.";
        }
        if (strlen($password) < 8 || !preg_match($expPassword, $password)) {
            $errores["password"] = "La contraseña debe tener al menos 8 caracteres, incluir una letra mayúscula, una minúscula y un número.";
        }
    }

    if (!empty($errores)) {
            $_SESSION["errores"] = $errores;

            $_SESSION["form_data"] = [
                "nombre" => $nombre,
                "apellido" => $apellido,
                "email" => $email,
                "telefono" => $telefono
            ];

            header("Location: ../frontend/views/edit_profile.php");
            exit();
        }

    if (empty($errores)) {

        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        } else {
            $hashed_password = $passwordActual;
        }

        $sqlComp = "SELECT id_usuarios FROM usuarios WHERE (email = :email AND id_usuarios != :id_usuarios1) OR (telefono = :telefono AND id_usuarios != :id_usuarios2)";
        $stmtComp = $pdo->prepare($sqlComp);
        $stmtComp->execute([
            ":email" => $email,
            ":id_usuarios1" => $_SESSION["id_usuarios"],
            ":telefono" => $telefono,
            ":id_usuarios2" => $_SESSION["id_usuarios"]
        ]);

        if ($stmtComp->fetch(PDO::FETCH_ASSOC)) {
            $errores["general"] = "El correo o teléfono ya están en uso por otro usuario.";
        }
    }
        $fotoPerfil = $fotoActual;
        if (empty($errores) && isset($_FILES["foto_perfil"]) && $_FILES["foto_perfil"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["foto_perfil"]["error"] !== UPLOAD_ERR_OK) {
                $errores["foto_perfil"] = "No se pudo subir la fotografía.";
            } elseif ($_FILES["foto_perfil"]["size"] > 2 * 1024 * 1024) {
                $errores["foto_perfil"] = "La fotografía no debe superar los 2 MB.";
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $tipoArchivo = $finfo->file($_FILES["foto_perfil"]["tmp_name"]);
                $formatosPermitidos = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (!isset($formatosPermitidos[$tipoArchivo]) ||getimagesize($_FILES["foto_perfil"]["tmp_name"]) === false) {
                    $errores["foto_perfil"] = "Formato de imagen no permitido.";
                } else {
                    $directorio = __DIR__ . "/../uploads/";
                    if (!is_dir($directorio) && !mkdir($directorio, 0755, true) && !is_dir($directorio)) {
                        $errores["foto_perfil"] = "No se pudo crear el directorio de fotografías.";
                    } else {
                        $nombreArchivo = bin2hex(random_bytes(16)) . "." . $formatosPermitidos[$tipoArchivo];
                        $rutaDestino = $directorio . $nombreArchivo;
                        if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $rutaDestino)) {
                            $fotoPerfil = $nombreArchivo;
                        } else {
                        $errores["foto_perfil"] = "No se pudo guardar la fotografía.";
                        }
                    }
                }
            }
        }

        if (empty($errores)) {
            $sqlUpdate = "UPDATE usuarios SET nombre = :nombre, apellido = :apellido, email = :email, telefono = :telefono, password = :password, foto_perfil = :foto_perfil WHERE id_usuarios = :id_usuarios";
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            $stmtUpdate->execute([
                ":nombre" => $nombre,
                ":apellido" => $apellido,
                ":email" => $email,
                ":telefono" => $telefono,
                ":password" => $hashed_password,
                ":foto_perfil" => $fotoPerfil,
                ":id_usuarios" => $_SESSION["id_usuarios"]
            ]);

            // Eliminar la fotografía anterior si fue reemplazada.
            if (!empty($fotoActual) && $fotoActual !== $fotoPerfil) {
                $fotoAnterior = __DIR__ . "/../uploads/" . basename($fotoActual);
                if (is_file($fotoAnterior)) {
                    unlink($fotoAnterior);
                }
            }

            $_SESSION["nombre"] = $nombre;
            $_SESSION["apellido"] = $apellido;
            $_SESSION["email"] = $email;
            $_SESSION["telefono"] = $telefono;
            $_SESSION["foto_perfil"] = $fotoPerfil;

            session_regenerate_id(true);

            $_SESSION["message"] = "1";

            header("Location: ../frontend/views/profile.php?success=1");
            exit();
        } else {
            $_SESSION["errores"] = $errores;
            header("Location: ../frontend/views/edit_profile.php?error=1");
            exit();
        }