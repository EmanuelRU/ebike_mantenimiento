<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: ../frontend/views/login.php");
    exit();
}

require_once "../config/conexion.php";
require_once "../models/MantenimientoModel.php";

$mantenimientoModel = new MantenimientoModel($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../frontend/views/maintenance.php");
    exit();
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'actualizar_estado':
        $id_mantenimiento = filter_var($_POST['id_mantenimiento'] ?? null, FILTER_VALIDATE_INT);
        $nuevo_estado     = trim($_POST['nuevo_estado'] ?? '');
        $id_usuario       = (int)$_SESSION['id_usuarios'];

        // Normalización de estados
        if ($nuevo_estado === 'crítico') {
            $nuevo_estado = 'critico';
        } elseif ($nuevo_estado === 'completado') {
            $nuevo_estado = 'listo';
        }

        $estadosPermitidos = ['pendiente', 'en_proceso', 'critico', 'listo'];

        if ($id_mantenimiento && in_array($nuevo_estado, $estadosPermitidos, true)) {
            try {
                if ($mantenimientoModel->actualizarEstado($id_mantenimiento, $nuevo_estado, $id_usuario)) {
                    header("Location: ../frontend/views/maintenance.php?msg=estado_actualizado");
                    exit();
                } else {
                    echo "Error al actualizar el estado en la base de datos.";
                }
            } catch (\PDOException $e) {
                error_log("Error al actualizar estado: " . $e->getMessage());
                echo "Error en la base de datos al actualizar el estado.";
            }
        } else {
            echo "Datos inválidos o faltantes para actualizar el estado.";
        }
        break;

    case 'guardar':
        $id_mantenimiento   = filter_var($_POST['id_mantenimiento'] ?? null, FILTER_VALIDATE_INT);
        $tipo_mantenimiento = trim($_POST['tipo_mantenimiento'] ?? '');
        $detalles_problema  = trim($_POST['detalles_problema'] ?? '');
        $modelo             = trim($_POST['modelo'] ?? '');
        $id_bicicleta       = filter_var($_POST['id_bicicleta'] ?? null, FILTER_VALIDATE_INT);
        $costo_raw          = $_POST['costo'] ?? '0';

        // Procesar repuestos seleccionados (recibidos como JSON desde el frontend)
        $repuestos_raw = $_POST['repuestos_json'] ?? '[]';
        $repuestos     = json_decode($repuestos_raw, true);
        if (!is_array($repuestos)) {
            $repuestos = [];
        }

        // Limpieza de formato de costo (ej: $1,250.00 o 35.50)
        $costo_limpio = str_replace(['$', ','], '', $costo_raw);
        $costo_valido = is_numeric($costo_limpio) && floatval($costo_limpio) >= 0 ? floatval($costo_limpio) : 0.00;

        if (empty($tipo_mantenimiento)) {
            die("Error: El tipo de mantenimiento es obligatorio.");
        }
        if (empty($detalles_problema)) {
            die("Error: El diagnóstico / problema reportado es obligatorio.");
        }
        if (empty($modelo)) {
            $modelo = 'EcoBike General';
        }

        // Limitar longitudes para ajustarse al esquema
        $detalles_problema = mb_substr($detalles_problema, 0, 255);
        $modelo            = mb_substr($modelo, 0, 50);

        $datos = [
            'diagnostico'  => $detalles_problema,
            'tipo_manten'  => $tipo_mantenimiento,
            'id_tecnico'   => (int)$_SESSION['id_usuarios'],
            'costo'        => number_format($costo_valido, 2, '.', ''),
            'estado'       => 'pendiente',
            'modelo'       => $modelo,
            'id_bicicleta' => $id_bicicleta ?: null
        ];

        try {
            if ($id_mantenimiento) {
                // Modo Edición / Actualización
                if ($mantenimientoModel->actualizarDiagnostico($id_mantenimiento, $datos, $repuestos)) {
                    header("Location: ../frontend/views/maintenance.php?msg=actualizado_exitoso");
                    exit();
                } else {
                    echo "Hubo un error al actualizar el mantenimiento.";
                }
            } else {
                // Modo Creación / Nueva Orden
                if ($mantenimientoModel->registrarDiagnostico($datos, $repuestos)) {
                    header("Location: ../frontend/views/maintenance.php?msg=guardado_exitoso");
                    exit();
                } else {
                    echo "Hubo un error al guardar en la base de datos.";
                }
            }
        } catch (\PDOException $e) {
            error_log("Error al procesar mantenimiento: " . $e->getMessage());
            echo "Error en la base de datos al procesar la solicitud.";
        }
        break;

    default:
        header("Location: ../frontend/views/maintenance.php");
        exit();
}
?>
