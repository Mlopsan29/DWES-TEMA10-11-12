-- ==========================================
-- 1. BASE DE DATOS PARA TU EJERCICIO 2 (MVC) mirar bien el nombre de cada una despues de IF NOT EXISTS.
-- ==========================================
CREATE DATABASE IF NOT EXISTS nombre_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nombre_bd;

CREATE TABLE IF NOT EXISTS elemento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

INSERT INTO elemento (nombre, descripcion) VALUES 
('Elemento 1', 'Primer registro de prueba en Docker'),
('Elemento 2', 'Segundo registro para listado MVC'),
('Elemento 3', 'Tercer registro de ejemplo'),
('Elemento 4', 'Cuarto registro para pruebas'),
('Elemento 5', 'Quinto registro de muestra'),
('Elemento 6', 'Sexto registro para comprobar paginación');


-- ==========================================
-- 2. BASE DE DATOS 'banco' (Tema 10 - Pág. 120)
-- ==========================================
CREATE DATABASE IF NOT EXISTS banco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE banco;

CREATE TABLE IF NOT EXISTS cliente (
    dni VARCHAR(15) PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(150),
    telefono VARCHAR(20)
);

INSERT INTO cliente (dni, nombre, direccion, telefono) VALUES 
('12345678A', 'Ana García', 'Calle Sol, 12', '600111222'),
('87654321B', 'Luis Pérez', 'Avda. Constitución, 45', '600333444'),
('11223344C', 'Marta Gómez', 'Calle Feria, 8', '600555666'),
('44332211D', 'Javier Ruiz', 'Plaza Nueva, 3', '600777888'),
('55667788E', 'Elena Torres', 'Calle Sierpes, 21', '600999000'),
('99887766F', 'Carlos Díaz', 'Avda. Palmera, 10', '611222333');


-- ==========================================
-- 3. BASE DE DATOS 'escuela' (Tema 11 - Pág. 132)
-- ==========================================
CREATE DATABASE IF NOT EXISTS escuela CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE escuela;

CREATE TABLE IF NOT EXISTS alumno (
    matricula VARCHAR(20) PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    curso VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS asignatura (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS alumno_asignatura (
    matricula VARCHAR(20),
    codigo_asignatura INT,
    PRIMARY KEY (matricula, codigo_asignatura),
    FOREIGN KEY (matricula) REFERENCES alumno(matricula) ON DELETE CASCADE,
    FOREIGN KEY (codigo_asignatura) REFERENCES asignatura(codigo) ON DELETE CASCADE
);

INSERT INTO alumno (matricula, nombre, apellidos, curso) VALUES 
('MAT01', 'Carlos', 'López Ruiz', '2º DAW'),
('MAT02', 'María', 'Sánchez Gómez', '2º DAW'),
('MAT03', 'Lucía', 'Fernández Gil', '2º DAW'),
('MAT04', 'Pablo', 'Martín Vega', '1º DAW'),
('MAT05', 'Sofía', 'Navarro Cruz', '2º DAW'),
('MAT06', 'Diego', 'Moreno Ortiz', '1º DAW');

INSERT INTO asignatura (nombre) VALUES 
('Desarrollo Web en Entorno Servidor'),
('Desarrollo Web en Entorno Cliente'),
('Despliegue de Aplicaciones Web'),
('Diseño de Interfaces Web');