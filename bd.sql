-- Esquema base de datos EMS v2
CREATE TABLE usuarios (id INT PRIMARY KEY, nombre VARCHAR(100), email VARCHAR(100), rol VARCHAR(20));
CREATE TABLE bicicletas (id INT PRIMARY KEY, marca VARCHAR(50), modelo VARCHAR(50), anio INT);
CREATE TABLE inventario (id INT PRIMARY KEY, bicicleta_id INT, cantidad INT DEFAULT 1);
CREATE TABLE mantenimientos (id INT PRIMARY KEY, bicicleta_id INT, tipo VARCHAR(100), fecha DATE, observaciones TEXT);
CREATE TABLE auditoria (id INT PRIMARY KEY, usuario_id INT, accion VARCHAR(100), fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP);