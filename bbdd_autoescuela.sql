CREATE DATABASE autoescuela;
USE autoescuela;

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    apellidos VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100),
    borrado TINYINT DEFAULT 0
);

CREATE TABLE profesores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    apellidos VARCHAR(100),
    horas_dia INT DEFAULT 0,
    borrado TINYINT DEFAULT 0
);

CREATE TABLE vehiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(20),
    modelo VARCHAR(100),
    profesor_asignado INT,
    borrado TINYINT DEFAULT 0,
    FOREIGN KEY (profesor_asignado) REFERENCES profesores(id)
);

CREATE TABLE clases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE,
    hora TIME,
    cliente_id INT,
    profesor_id INT,
    vehiculo_id INT,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (profesor_id) REFERENCES profesores(id),
    FOREIGN KEY (vehiculo_id) REFERENCES vehiculos(id)
);

-- Insertar 50 clientes
INSERT INTO clientes (nombre, apellidos, telefono, email)
SELECT CONCAT('Cliente', n), 'Apellido', '600000000', CONCAT('cliente', n, '@mail.com')
FROM (SELECT @row := @row + 1 AS n FROM
      (SELECT 0 UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
      (SELECT 0 UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4) t2,
      (SELECT @row:=0) t0) x
LIMIT 50;

-- Insertar 10 profesores
INSERT INTO profesores (nombre, apellidos)
SELECT CONCAT('Profesor', n), 'Apellido'
FROM (SELECT @row := @row + 1 AS n FROM
      (SELECT 0 UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
      (SELECT @row:=0) t0) x
LIMIT 10;

-- Insertar 5 vehículos
INSERT INTO vehiculos (matricula, modelo, profesor_asignado)
SELECT CONCAT('MAT', n), CONCAT('Modelo', n), n
FROM (SELECT @row := @row + 1 AS n FROM
      (SELECT 0 UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5) t1,
      (SELECT @row:=0) t0) x
LIMIT 5;

