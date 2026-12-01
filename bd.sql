-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 30, 2026 at 09:08 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ebike_mantenimiento`
--

-- --------------------------------------------------------

--
-- Table structure for table `alquileres`
-- 
drop DATABASE IF EXISTS `ebike_mantenimiento`;
CREATE DATABASE `ebike_mantenimiento` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
use `ebike_mantenimiento`;
CREATE TABLE `alquileres` (
  `id_usuarios` int DEFAULT NULL,
  `id_bicicleta` int DEFAULT NULL,
  `id_estacion` int NOT NULL,
  `estacion_dest` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_alquiler` int NOT NULL,
  `fecha_inicio` datetime DEFAULT CURRENT_TIMESTAMP,
  `fecha_fin` datetime DEFAULT NULL,
  `estacion_origen` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alquileres`
--

INSERT INTO `alquileres` (`id_usuarios`, `id_bicicleta`, `id_estacion`, `estacion_dest`, `id_alquiler`, `fecha_inicio`, `fecha_fin`, `estacion_origen`) VALUES
(1, 1, 1, 'Estacion Norte', 1, '2026-07-29 14:48:30', '2026-12-10 15:01:18', 'Estacion Centro'),
(2, 2, 2, 'Estacion Sur', 2, '2026-06-09 14:39:30', '2026-08-20 15:03:16', 'Estacion Este'),
(4, 4, 4, 'Estacion Centro', 3, '2025-12-18 14:48:30', '2026-03-02 15:03:29', 'Estacion Este'),
(5, 5, 5, 'Estacion Este', 4, '2026-03-14 14:48:30', '2026-06-09 15:03:41', 'Estacion Centro'),
(2, 3, 3, 'Estacion Oeste', 5, '2026-08-20 14:48:30', '2026-09-02 15:03:51', 'Estacion Sur');

-- --------------------------------------------------------

--
-- Table structure for table `bicicletas`
--

CREATE TABLE `bicicletas` (
  `id_bicicleta` int NOT NULL,
  `codigo_qr` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_estacion` int DEFAULT NULL,
  `modelo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nivel_bateria` int DEFAULT NULL,
  `estado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'disponible',
  `kilometraje` float DEFAULT '0',
  `num_serie` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bicicletas`
--

INSERT INTO `bicicletas` (`id_bicicleta`, `codigo_qr`, `id_estacion`, `modelo`, `nivel_bateria`, `estado`, `kilometraje`, `num_serie`) VALUES
(1, 'QR001', 1, 'Eco-1', 85, 'disponible', 125.5, 1001),
(2, 'QR002', 2, 'Urban-2', 60, 'disponible', 200, 1002),
(3, 'QR003', 3, 'Mountain-3', 45, 'mantenimiento', 350.2, 1003),
(4, 'QR004', 4, 'Speed-4', 90, 'disponible', 80.1, 1004),
(5, 'QR005', 5, 'City-5', 70, 'en uso', 150, 1005);

-- --------------------------------------------------------

--
-- Table structure for table `empleados`
--

CREATE TABLE `empleados` (
  `id_empleado` int NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `apellido` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `telefono` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `empleados`
--

INSERT INTO `empleados` (`id_empleado`, `nombre`, `apellido`, `email`, `telefono`) VALUES
(1, 'Ana', 'García', 'ana.garcia@mail.com', '3001112222'),
(2, 'Luis', 'Pérez', 'luis.perez@mail.com', '3002223333'),
(3, 'María', 'Rodríguez', 'maria.rodriguez@mail.com', '3003334444'),
(4, 'Carlos', 'Gómez', 'carlos.gomez@mail.com', '3004445555'),
(5, 'Laura', 'Martínez', 'laura.martinez@mail.com', '3005556666');

-- --------------------------------------------------------

--
-- Table structure for table `estacion`
--

CREATE TABLE `estacion` (
  `id_estacion` int NOT NULL,
  `nombre_estacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `energia_disponible` int DEFAULT NULL,
  `direccion` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_bicicleta` int DEFAULT NULL,
  `capacidad` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `estacion`
--

INSERT INTO `estacion` (`id_estacion`, `nombre_estacion`, `energia_disponible`, `direccion`, `id_bicicleta`, `capacidad`) VALUES
(1, 'Estacion Centro', 100, 'Calle 1 #123', NULL, 10),
(2, 'Estacion Norte', 80, 'Avenida 2 #456', NULL, 8),
(3, 'Estacion Sur', 120, 'Calle 3 #789', NULL, 15),
(4, 'Estacion Este', 90, 'Avenida 4 #101', NULL, 12),
(5, 'Estacion Oeste', 70, 'Calle 5 #112', NULL, 9);

-- --------------------------------------------------------

--
-- Table structure for table `inventario_costos_arreglos`
--

CREATE TABLE `inventario_costos_arreglos` (
  `id_repuesto` int NOT NULL,
  `sku` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nombre_rep` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `categoria` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'General',
  `cantidad_disponible` int DEFAULT '0',
  `stock_minimo` int DEFAULT '5',
  `precio_actual` decimal(10,2) DEFAULT '0.00',
  `costo_repuestos` decimal(10,2) DEFAULT '0.00',
  `proveedor` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `costo_mano_obra` decimal(10,2) DEFAULT '0.00',
  `costo_total` decimal(10,2) GENERATED ALWAYS AS ((`costo_repuestos` + `costo_mano_obra`)) STORED,
  `imagen` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventario_costos_arreglos`
--

INSERT INTO `inventario_costos_arreglos` (`id_repuesto`, `sku`, `nombre_rep`, `categoria`, `cantidad_disponible`, `stock_minimo`, `precio_actual`, `costo_repuestos`, `proveedor`, `costo_mano_obra`, `imagen`) VALUES
(1, 'LLN-001', 'Llanta delantera', 'Ruedas', 10, 5, 20.00, 15.00, 'Proveedor A', 5.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5'),
(2, 'LLN-002', 'Llanta trasera', 'Ruedas', 8, 5, 22.00, 17.00, 'Proveedor A', 5.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5'),
(3, 'BAT-045', 'Batería 48V 15Ah Pro', 'Energía', 5, 3, 50.00, 40.00, 'BatteryCo', 10.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEsnNE9XmT0frJ8cvOiqTnhVVn74s3Tz-hWD3DUd-eQR1oHLsxGy0u3ACwqZb3jifO43MqS5bnS0zsgfhxb6rY_KAXrUxOPU29TU1A8gsAe9-I9R1KlHaUVFJW5qNnxqjM99C8hRXaJ1uJwpyGnOc5y1gc9YDV96rBi7059m4EW4M1JEboMuUdY7ns4W_LmEu_AfzgQit1_yAi1hSO6b2JdzeC2GSCqpTka9r73qnVWRGNwDOettSA'),
(4, 'FRN-009', 'Juego Frenos Hidráulicos', 'Frenado', 12, 3, 15.00, 10.00, 'FrenoPlus', 3.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5'),
(5, 'CAD-001', 'Cadena Reforzada', 'Transmisión', 20, 5, 10.00, 7.00, 'ChainWorld', 2.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEsnNE9XmT0frJ8cvOiqTnhVVn74s3Tz-hWD3DUd-eQR1oHLsxGy0u3ACwqZb3jifO43MqS5bnS0zsgfhxb6rY_KAXrUxOPU29TU1A8gsAe9-I9R1KlHaUVFJW5qNnxqjM99C8hRXaJ1uJwpyGnOc5y1gc9YDV96rBi7059m4EW4M1JEboMuUdY7ns4W_LmEu_AfzgQit1_yAi1hSO6b2JdzeC2GSCqpTka9r73qnVWRGNwDOettSA');

-- --------------------------------------------------------

--
-- Table structure for table `logs_auditoria`
--

CREATE TABLE `logs_auditoria` (
  `id_log` int NOT NULL,
  `id_manten` int DEFAULT NULL,
  `estado_anterior` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `estado_nuevo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `id_empleado` int DEFAULT NULL,
  `fecha_hora` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs_auditoria`
--

INSERT INTO `logs_auditoria` (`id_log`, `id_manten`, `estado_anterior`, `estado_nuevo`, `id_empleado`, `fecha_hora`) VALUES
(6, 12, 'critico', 'en_proceso', 1, '2026-11-30 11:15:31'),
(7, 12, 'en_proceso', 'listo', 1, '2026-11-30 11:15:34');

-- --------------------------------------------------------

--
-- Table structure for table `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id_manten` int NOT NULL,
  `fecha_ingreso` datetime DEFAULT CURRENT_TIMESTAMP,
  `id_tecnico` int NOT NULL,
  `diagnostico` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tipo_manten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `estado` enum('pendiente','en_proceso','critico','listo') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pendiente',
  `costo` decimal(10,2) NOT NULL,
  `fecha_salida` datetime DEFAULT NULL,
  `id_bicicleta` int DEFAULT NULL,
  `id_repuesto` int DEFAULT NULL,
  `modelo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mantenimientos`
--

INSERT INTO `mantenimientos` (`id_manten`, `fecha_ingreso`, `id_tecnico`, `diagnostico`, `tipo_manten`, `estado`, `costo`, `fecha_salida`, `id_bicicleta`, `id_repuesto`, `modelo`) VALUES
(6, '2026-09-01 08:00:00', 3, 'Cambio de llanta delantera', 'Correctivo', 'listo', 20.00, '2026-09-02 10:00:00', 1, 1, 'Eco-1'),
(7, '2026-08-15 09:30:00', 3, 'Reemplazo de batería', 'Correctivo', 'en_proceso', 50.00, NULL, 2, 3, 'Urban-2'),
(8, '2026-07-20 11:15:00', 3, 'Ajuste de frenos', 'Preventivo', 'pendiente', 13.00, NULL, 3, 4, 'Mountain-3'),
(9, '2026-09-05 14:00:00', 3, 'Cambio de cadena', 'Preventivo', 'listo', 9.00, '2026-09-06 09:00:00', 4, 5, 'Speed-4'),
(10, '2026-08-25 16:45:00', 3, 'Lubricación y ajuste general', 'Preventivo', 'listo', 15.00, '2026-08-26 12:00:00', 5, 2, 'City-5'),
(11, '2026-11-09 20:56:52', 1, 'Lubricación y ajuste general', 'Preventivo Completo', 'pendiente', 34.80, NULL, NULL, NULL, 'City-5'),
(12, '2026-11-09 20:57:04', 1, 'Lubricación y ajuste general', 'Preventivo Completo', 'listo', 52.20, '2026-11-30 11:15:34', NULL, NULL, 'City-5');

--
-- Triggers `mantenimientos`
--
DELIMITER $$
CREATE TRIGGER `trg_bicicleta_liberacion` AFTER UPDATE ON `mantenimientos` FOR EACH ROW BEGIN
    IF NEW.id_bicicleta IS NOT NULL AND NEW.estado = 'listo' AND OLD.estado <> 'listo' THEN
        UPDATE bicicletas 
        SET estado = 'disponible' 
        WHERE id_bicicleta = NEW.id_bicicleta;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_bicicleta_mantenimiento` AFTER INSERT ON `mantenimientos` FOR EACH ROW BEGIN
    IF NEW.id_bicicleta IS NOT NULL AND NEW.estado IN ('pendiente', 'en_proceso', 'critico') THEN
        UPDATE bicicletas 
        SET estado = 'mantenimiento' 
        WHERE id_bicicleta = NEW.id_bicicleta;
    END IF;
END
$$
DELIMITER ;

-- NOTA: trg_auditoria_mantenimiento fue ELIMINADO intencionalmente.
-- La auditoría de cambios de estado la gestiona MantenimientoModel::actualizarEstado()
-- directamente en PHP, usando el id_usuario de la sesión activa (no id_tecnico de la fila),
-- lo que garantiza que se registra quién realmente realizó el cambio.

-- --------------------------------------------------------

--
-- Table structure for table `mantenimiento_repuestos`
--

CREATE TABLE `mantenimiento_repuestos` (
  `id_manten_repuesto` int NOT NULL,
  `id_manten` int NOT NULL,
  `id_repuesto` int NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  `precio_unitario` decimal(10,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(10,2) GENERATED ALWAYS AS ((`cantidad` * `precio_unitario`)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mantenimiento_repuestos`
--

INSERT INTO `mantenimiento_repuestos` (`id_manten_repuesto`, `id_manten`, `id_repuesto`, `cantidad`, `precio_unitario`) VALUES
(1, 6, 1, 1, 20.00),
(2, 7, 3, 1, 50.00),
(3, 8, 4, 1, 15.00),
(4, 9, 5, 1, 10.00),
(5, 10, 2, 1, 22.00);

-- --------------------------------------------------------

--
-- Table structure for table `metodos_pago`
--

CREATE TABLE `metodos_pago` (
  `id_usuarios` int DEFAULT NULL,
  `token_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `metodos_pago`
--

INSERT INTO `metodos_pago` (`id_usuarios`, `token_hash`) VALUES
(1, 'a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6'),
(2, 'b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6g7'),
(3, 'c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6g7h8'),
(4, 'd4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6g7h8i9'),
(5, 'e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6g7h8i9j0');

-- --------------------------------------------------------

--
-- Table structure for table `registro_energia`
--

CREATE TABLE `registro_energia` (
  `id_bicicleta` int DEFAULT NULL,
  `id_estacion` int DEFAULT NULL,
  `energia_disponible` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registro_energia`
--

INSERT INTO `registro_energia` (`id_bicicleta`, `id_estacion`, `energia_disponible`) VALUES
(1, 1, 85),
(2, 2, 60),
(3, 3, 45),
(4, 4, 90),
(5, 5, 70);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id_rol` int NOT NULL,
  `codigo_rol` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nombre_rol` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `permisos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `nivel_acceso` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id_rol`, `codigo_rol`, `nombre_rol`, `permisos`, `nivel_acceso`) VALUES
(1, 'ADMIN', 'Administrador', '{\"all\": true}', 5),
(2, 'USER', 'Usuario', '{\"read\": true, \"write\": false}', 1),
(3, 'TECNICO', 'Técnico', '{\"read\": true, \"write\": true}', 3),
(4, 'GERENTE', 'Gerente', '{\"all\": true, \"finance\": true}', 4),
(5, 'INVITADO', 'Invitado', '{\"read\": false}', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tarifas`
--

CREATE TABLE `tarifas` (
  `id_tarifa` bigint UNSIGNED NOT NULL,
  `tipo_tarifa` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `precio_por_minuto` decimal(5,2) NOT NULL,
  `fecha_vigencia` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tarifas`
--

INSERT INTO `tarifas` (`id_tarifa`, `tipo_tarifa`, `precio_por_minuto`, `fecha_vigencia`) VALUES
(1, 'Estandar', 0.15, '2026-01-01'),
(2, 'Premium', 0.25, '2026-01-01'),
(3, 'Estudiante', 0.10, '2026-01-01'),
(4, 'Senior', 0.05, '2026-01-01'),
(5, 'Noche', 0.20, '2026-01-01');

-- --------------------------------------------------------

--
-- Table structure for table `transacciones`
--

CREATE TABLE `transacciones` (
  `id_alquiler` int NOT NULL,
  `token_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `monto` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transacciones`
--

INSERT INTO `transacciones` (`id_alquiler`, `token_hash`, `monto`) VALUES
(1, 'a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6', 15.50),
(2, 'b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6g7', 20.00),
(3, 'c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6g7h8', 10.75),
(4, 'd4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6g7h8i9', 30.20),
(5, 'e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a1b2c3d4e5f6g7h8i9j0', 8.90);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuarios` int NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `apellido` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `estado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_rol` int DEFAULT NULL,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `telefono` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto_perfil` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `theme` enum('light','dark') COLLATE utf8mb4_general_ci DEFAULT 'light'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id_usuarios`, `nombre`, `apellido`, `email`, `password`, `estado`, `fecha_registro`, `id_rol`, `fecha_actualizacion`, `telefono`, `foto_perfil`, `theme`) VALUES
(1, 'Liliana', 'Uribe', 'liliteamamos123@mail.com', '$2y$10$6z8Oo1oyBBLWfSaoxmK2JeA5dASdAYdzQMBFJM9AF4n2Z/cA1US6i', 'activo', '2026-08-20 18:54:32', 1, '2026-08-20 18:54:32', '3063142099', 'e3a058c9bcd87484e6b3e22666459cd3.jpg', 'dark'),
(2, 'Jorge', 'Nitales', 'JgeNital@mail.com', '$2y$10$6z8Oo1oyBBLWfSaoxmK2JeA5dASdAYdzQMBFJM9AF4n2Z/cA1US6i', 'activo', '2026-08-20 18:54:32', 2, '2026-08-20 18:54:32', '3002221144', NULL, 'light'),
(3, 'Carlos', 'Lopez', 'carlangas777@mail.com', '$2y$10$6z8Oo1oyBBLWfSaoxmK2JeA5dASdAYdzQMBFJM9AF4n2Z/cA1US6i', 'activo', '2026-08-20 18:54:32', 3, '2026-08-20 18:54:32', '3013332255', NULL, 'light'),
(4, 'Analisa', 'Melano', 'sinideas@mail.com', '$2y$10$6z8Oo1oyBBLWfSaoxmK2JeA5dASdAYdzQMBFJM9AF4n2Z/cA1US6i', 'activo', '2026-08-20 18:54:32', 4, '2026-08-20 18:54:32', '3053132077', NULL, 'light'),
(5, 'Cristiano', 'Ronaldo', 'thegoat@mail.com', '$2y$10$6z8Oo1oyBBLWfSaoxmK2JeA5dASdAYdzQMBFJM9AF4n2Z/cA1US6i', 'activo', '2026-08-20 18:54:32', 2, '2026-08-20 18:54:32', '3045142179', NULL, 'light');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alquileres`
--
ALTER TABLE `alquileres`
  ADD PRIMARY KEY (`id_alquiler`),
  ADD KEY `id_usuarios` (`id_usuarios`),
  ADD KEY `id_bicicleta` (`id_bicicleta`),
  ADD KEY `id_estacion` (`id_estacion`);

--
-- Indexes for table `bicicletas`
--
ALTER TABLE `bicicletas`
  ADD PRIMARY KEY (`id_bicicleta`),
  ADD UNIQUE KEY `codigo_qr` (`codigo_qr`),
  ADD UNIQUE KEY `num_serie` (`num_serie`),
  ADD KEY `id_estacion` (`id_estacion`);

--
-- Indexes for table `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id_empleado`);

--
-- Indexes for table `estacion`
--
ALTER TABLE `estacion`
  ADD PRIMARY KEY (`id_estacion`),
  ADD KEY `id_bicicleta` (`id_bicicleta`);

--
-- Indexes for table `inventario_costos_arreglos`
--
ALTER TABLE `inventario_costos_arreglos`
  ADD PRIMARY KEY (`id_repuesto`);

--
-- Indexes for table `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_manten` (`id_manten`),
  ADD KEY `id_empleado` (`id_empleado`);

--
-- Indexes for table `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id_manten`),
  ADD KEY `id_tecnico` (`id_tecnico`),
  ADD KEY `id_bicicleta` (`id_bicicleta`),
  ADD KEY `id_repuesto` (`id_repuesto`);

--
-- Indexes for table `mantenimiento_repuestos`
--
ALTER TABLE `mantenimiento_repuestos`
  ADD PRIMARY KEY (`id_manten_repuesto`),
  ADD UNIQUE KEY `uq_manten_repuesto` (`id_manten`,`id_repuesto`),
  ADD KEY `idx_manten` (`id_manten`),
  ADD KEY `idx_repuesto` (`id_repuesto`);

--
-- Indexes for table `metodos_pago`
--
ALTER TABLE `metodos_pago`
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `id_usuarios` (`id_usuarios`);

--
-- Indexes for table `registro_energia`
--
ALTER TABLE `registro_energia`
  ADD KEY `id_bicicleta` (`id_bicicleta`),
  ADD KEY `id_estacion` (`id_estacion`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `codigo_rol` (`codigo_rol`);

--
-- Indexes for table `tarifas`
--
ALTER TABLE `tarifas`
  ADD PRIMARY KEY (`id_tarifa`);

--
-- Indexes for table `transacciones`
--
ALTER TABLE `transacciones`
  ADD KEY `id_alquiler` (`id_alquiler`),
  ADD KEY `token_hash` (`token_hash`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuarios`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_rol` (`id_rol`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alquileres`
--
ALTER TABLE `alquileres`
  MODIFY `id_alquiler` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `bicicletas`
--
ALTER TABLE `bicicletas`
  MODIFY `id_bicicleta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id_empleado` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `estacion`
--
ALTER TABLE `estacion`
  MODIFY `id_estacion` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inventario_costos_arreglos`
--
ALTER TABLE `inventario_costos_arreglos`
  MODIFY `id_repuesto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id_manten` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `mantenimiento_repuestos`
--
ALTER TABLE `mantenimiento_repuestos`
  MODIFY `id_manten_repuesto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tarifas`
--
ALTER TABLE `tarifas`
  MODIFY `id_tarifa` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuarios` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alquileres`
--
ALTER TABLE `alquileres`
  ADD CONSTRAINT `alquileres_ibfk_1` FOREIGN KEY (`id_usuarios`) REFERENCES `usuarios` (`id_usuarios`),
  ADD CONSTRAINT `alquileres_ibfk_2` FOREIGN KEY (`id_bicicleta`) REFERENCES `bicicletas` (`id_bicicleta`),
  ADD CONSTRAINT `alquileres_ibfk_3` FOREIGN KEY (`id_estacion`) REFERENCES `estacion` (`id_estacion`);

--
-- Constraints for table `bicicletas`
--
ALTER TABLE `bicicletas`
  ADD CONSTRAINT `bicicletas_ibfk_1` FOREIGN KEY (`id_estacion`) REFERENCES `estacion` (`id_estacion`);

--
-- Constraints for table `estacion`
--
ALTER TABLE `estacion`
  ADD CONSTRAINT `estacion_ibfk_1` FOREIGN KEY (`id_bicicleta`) REFERENCES `bicicletas` (`id_bicicleta`);

--
-- Constraints for table `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  ADD CONSTRAINT `logs_auditoria_ibfk_1` FOREIGN KEY (`id_manten`) REFERENCES `mantenimientos` (`id_manten`),
  ADD CONSTRAINT `logs_auditoria_ibfk_2` FOREIGN KEY (`id_empleado`) REFERENCES `usuarios` (`id_usuarios`);

--
-- Constraints for table `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD CONSTRAINT `mantenimientos_ibfk_1` FOREIGN KEY (`id_bicicleta`) REFERENCES `bicicletas` (`id_bicicleta`),
  ADD CONSTRAINT `mantenimientos_ibfk_2` FOREIGN KEY (`id_repuesto`) REFERENCES `inventario_costos_arreglos` (`id_repuesto`),
  ADD CONSTRAINT `mantenimientos_ibfk_3` FOREIGN KEY (`id_tecnico`) REFERENCES `usuarios` (`id_usuarios`);

--
-- Constraints for table `mantenimiento_repuestos`
--
ALTER TABLE `mantenimiento_repuestos`
  ADD CONSTRAINT `fk_mantenrep_inventario` FOREIGN KEY (`id_repuesto`) REFERENCES `inventario_costos_arreglos` (`id_repuesto`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mantenrep_mantenimiento` FOREIGN KEY (`id_manten`) REFERENCES `mantenimientos` (`id_manten`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `metodos_pago`
--
ALTER TABLE `metodos_pago`
  ADD CONSTRAINT `metodos_pago_ibfk_1` FOREIGN KEY (`id_usuarios`) REFERENCES `usuarios` (`id_usuarios`);

--
-- Constraints for table `registro_energia`
--
ALTER TABLE `registro_energia`
  ADD CONSTRAINT `registro_energia_ibfk_1` FOREIGN KEY (`id_bicicleta`) REFERENCES `bicicletas` (`id_bicicleta`),
  ADD CONSTRAINT `registro_energia_ibfk_2` FOREIGN KEY (`id_estacion`) REFERENCES `estacion` (`id_estacion`);

--
-- Constraints for table `transacciones`
--
ALTER TABLE `transacciones`
  ADD CONSTRAINT `transacciones_ibfk_1` FOREIGN KEY (`id_alquiler`) REFERENCES `alquileres` (`id_alquiler`),
  ADD CONSTRAINT `transacciones_ibfk_2` FOREIGN KEY (`token_hash`) REFERENCES `metodos_pago` (`token_hash`);

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
USE `ebike_mantenimiento`;
SELECT * FROM usuarios WHERE nombre = 'Liliana';
SELECT * FROM usuarios WHERE nombre = 'Emanuel';
SELECT * FROM inventario_costos_arreglos;
SELECT * FROM usuarios;
DESCRIBE usuarios;
UPDATE usuarios SET estado = 'activo' WHERE id_usuarios = 6;
ALTER TABLE `usuarios` ADD COLUMN `theme` ENUM('light', 'dark') DEFAULT 'light';
UPDATE `usuarios` SET `theme` = 'dark' WHERE `id_usuarios` = 1;

use ebike_mantenimiento;
select * from usuarios where nombre = 'Liliana';
DELIMITER $$

DROP PROCEDURE IF EXISTS sp_cambiar_estado_mantenimiento $$

CREATE PROCEDURE sp_cambiar_estado_mantenimiento(
    IN p_id_manten INT,
    IN p_nuevo_estado VARCHAR(30),
    IN p_id_empleado INT
)
BEGIN
    DECLARE v_estado_anterior VARCHAR(30);
    DECLARE v_existe INT DEFAULT 0;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    IF p_nuevo_estado NOT IN ('pendiente', 'en_proceso', 'critico', 'listo') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Estado no válido. Use: pendiente, en_proceso, critico o listo.';
    END IF;

    START TRANSACTION;

    SELECT COUNT(*), MAX(estado)
      INTO v_existe, v_estado_anterior
      FROM mantenimientos
     WHERE id_manten = p_id_manten
     FOR UPDATE;

    IF v_existe = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'El mantenimiento indicado no existe.';
    END IF;

    UPDATE mantenimientos
       SET estado = p_nuevo_estado,
           fecha_salida = CASE
               WHEN p_nuevo_estado = 'listo' THEN COALESCE(fecha_salida, NOW())
               ELSE fecha_salida
           END
     WHERE id_manten = p_id_manten;

    INSERT INTO logs_auditoria (
        id_manten,
        estado_anterior,
        estado_nuevo,
        id_empleado,
        fecha_hora
    ) VALUES (
        p_id_manten,
        v_estado_anterior,
        p_nuevo_estado,
        p_id_empleado,
        NOW()
    );

    COMMIT;
END $$

DELIMITER ;