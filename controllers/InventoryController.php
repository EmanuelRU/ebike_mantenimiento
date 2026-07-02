<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    if (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json')) {
        http_response_code(401);
        echo json_encode(['error' => 'No autorizado']);
    } else {
        header("Location: ../frontend/views/login.php");
    }
    exit();
}

require_once "../config/conexion.php";
require_once "../models/InventarioModel.php";

$inventarioModel = new InventarioModel($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../frontend/views/inventory.php");
    exit();
}

$action = $_GET['action'] ?? '';
$isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
          (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'));

switch ($action) {
    case 'guardar':
        $nombre_rep = trim($_POST['nombre_rep'] ?? '');
        $sku        = trim($_POST['sku'] ?? '');
        $categoria  = trim($_POST['categoria'] ?? 'General');
        $cantidad   = filter_var($_POST['cantidad_disponible'] ?? 0, FILTER_VALIDATE_INT);
        $stock_min  = filter_var($_POST['stock_minimo'] ?? 5, FILTER_VALIDATE_INT);
        
        $precio_raw = str_replace(['$', ','], '', $_POST['precio_actual'] ?? '0');
        $precio     = is_numeric($precio_raw) && floatval($precio_raw) >= 0 ? floatval($precio_raw) : 0.00;

        $costo_rep_raw = str_replace(['$', ','], '', $_POST['costo_repuestos'] ?? '0');
        $costo_rep     = is_numeric($costo_rep_raw) && floatval($costo_rep_raw) >= 0 ? floatval($costo_rep_raw) : 0.00;

        $costo_mo_raw = str_replace(['$', ','], '', $_POST['costo_mano_obra'] ?? '0');
        $costo_mo     = is_numeric($costo_mo_raw) && floatval($costo_mo_raw) >= 0 ? floatval($costo_mo_raw) : 0.00;

        $proveedor = trim($_POST['proveedor'] ?? 'General');
        $imagen    = trim($_POST['imagen'] ?? '');

        if (empty($nombre_rep)) {
            $msg = "Error: El nombre del repuesto es obligatorio.";
            if ($isAjax) {
                http_response_code(400);
                echo json_encode(['error' => $msg]);
            } else {
                die($msg);
            }
            exit();
        }

        if (empty($sku)) {
            $sku = 'REP-' . strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $nombre_rep), 0, 3)) . '-' . rand(100, 999);
        }

        // Si no se proporcionó imagen, asignar una representativa por defecto
        if (empty($imagen)) {
            $imagenesPorCategoria = [
                'Frenado'     => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5',
                'Transmisión' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEsnNE9XmT0frJ8cvOiqTnhVVn74s3Tz-hWD3DUd-eQR1oHLsxGy0u3ACwqZb3jifO43MqS5bnS0zsgfhxb6rY_KAXrUxOPU29TU1A8gsAe9-I9R1KlHaUVFJW5qNnxqjM99C8hRXaJ1uJwpyGnOc5y1gc9YDV96rBi7059m4EW4M1JEboMuUdY7ns4W_LmEu_AfzgQit1_yAi1hSO6b2JdzeC2GSCqpTka9r73qnVWRGNwDOettSA',
                'Tracción'    => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD_5sMK1Z1ZbanLQdEVhoNekWUBviy1XxN2H7MpJqh_qqFvo6hqEPJsE_p5cMcqnZ7622UvzG7MZSjckvggzJaNIQxe64taJ2FsfWnWMCm6dker3V5KBJpMuxBkm2GROcyQ1U1LcCz4gMqJ-ogXEkfnzri8vLVou_58W1wd0MbEt_AxXoLPpFLtpdAzjJBD8xdOEORY1ISFiebF9c2nMSTUSzDoJLMnDzhvy2S6BYh1RMrc7n_ZJOFF',
                'Energía'     => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEsnNE9XmT0frJ8cvOiqTnhVVn74s3Tz-hWD3DUd-eQR1oHLsxGy0u3ACwqZb3jifO43MqS5bnS0zsgfhxb6rY_KAXrUxOPU29TU1A8gsAe9-I9R1KlHaUVFJW5qNnxqjM99C8hRXaJ1uJwpyGnOc5y1gc9YDV96rBi7059m4EW4M1JEboMuUdY7ns4W_LmEu_AfzgQit1_yAi1hSO6b2JdzeC2GSCqpTka9r73qnVWRGNwDOettSA',
                'Electrónica' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDYhM_5qNIoepOiVx18i8OpkkwUcdnD2kxLCMYmwlnuiGoMRc5yY38GQCYylrT8_wWrs_PhQ_9GPlhUmIUxcGxoZlZ4HK1cf9lauSyCl6yxyeJPZAGZKs0YCJdeE8hSfBxakt0J0S-EogHQh70E_8pYhggPDUEkbU8Om970o1u2prh2i39wG5QNWx9W86j2NZyyTRipRGGauyhvpUkjJ_q5nOpVpomy0YjJry9zjj3M8133qLBwlV4X',
                'Ruedas'      => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5'
            ];
            $imagen = $imagenesPorCategoria[$categoria] ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5';
        }

        $datos = [
            'sku'                 => mb_substr($sku, 0, 50),
            'nombre_rep'          => mb_substr($nombre_rep, 0, 100),
            'categoria'           => mb_substr($categoria, 0, 50),
            'cantidad_disponible' => max(0, $cantidad),
            'stock_minimo'        => max(1, $stock_min),
            'precio_actual'       => number_format($precio, 2, '.', ''),
            'costo_repuestos'     => number_format($costo_rep, 2, '.', ''),
            'proveedor'           => mb_substr($proveedor, 0, 100),
            'costo_mano_obra'     => number_format($costo_mo, 2, '.', ''),
            'imagen'              => $imagen
        ];

        try {
            $nuevoId = $inventarioModel->registrarRepuesto($datos);
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => true, 'id_repuesto' => $nuevoId, 'item' => $datos]);
            } else {
                header("Location: ../frontend/views/inventory.php?msg=repuesto_guardado");
            }
            exit();
        } catch (\PDOException $e) {
            error_log("Error al registrar repuesto: " . $e->getMessage());
            if ($isAjax) {
                http_response_code(500);
                echo json_encode(['error' => 'Error al guardar el repuesto en la base de datos.']);
            } else {
                echo "Error al guardar el repuesto en la base de datos.";
            }
        }
        break;

    case 'actualizar_stock':
        $sku    = trim($_POST['sku'] ?? '');
        $id_rep = filter_var($_POST['id_repuesto'] ?? null, FILTER_VALIDATE_INT);
        $delta  = filter_var($_POST['delta'] ?? 0, FILTER_VALIDATE_INT);

        $identificador = $id_rep ?: $sku;

        if ($identificador && $delta !== false) {
            try {
                $ok = $inventarioModel->actualizarStock($identificador, $delta);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => $ok]);
                exit();
            } catch (\PDOException $e) {
                error_log("Error al actualizar stock: " . $e->getMessage());
                http_response_code(500);
                echo json_encode(['error' => 'Error al actualizar el stock en BD']);
                exit();
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Parámetros inválidos']);
            exit();
        }
        break;

    default:
        header("Location: ../frontend/views/inventory.php");
        exit();
}
?>