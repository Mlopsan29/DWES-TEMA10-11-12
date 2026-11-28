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