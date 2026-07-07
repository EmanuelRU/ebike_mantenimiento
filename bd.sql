-- Esquema inicial base de datos EMS
CREATE TABLE usuarios (id INT PRIMARY KEY, nombre VARCHAR(100), email VARCHAR(100), rol VARCHAR(20));
CREATE TABLE bicicletas (id INT PRIMARY KEY, marca VARCHAR(50), modelo VARCHAR(50), anio INT);