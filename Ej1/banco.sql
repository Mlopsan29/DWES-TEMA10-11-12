CREATE DATABASE IF NOT EXISTS banco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE banco;

-- Abrir localhost:8081, ir a pestaña SQL. Copiar todo, pegarlo y darle a continuar. --
CREATE TABLE IF NOT EXISTS cliente (
    dni VARCHAR(15) PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(150),
    telefono VARCHAR(20)
);

INSERT INTO cliente (dni, nombre, direccion, telefono) VALUES
('10000001A', 'Ana García', 'Calle Sol, 12', '600111222'),
('10000002B', 'Luis Pérez', 'Avda. Constitución, 45', '600333444'),
('10000003C', 'Marta Gómez', 'Calle Feria, 8', '600555666'),
('10000004D', 'Javier Ruiz', 'Plaza Nueva, 3', '600777888'),
('10000005E', 'Elena Torres', 'Calle Sierpes, 21', '600999000'),
('10000006F', 'Carlos Díaz', 'Avda. Palmera, 10', '611222333'),
('10000007G', 'Laura Martín', 'Calle Betis, 14', '611444555'),
('10000008H', 'Pedro Jiménez', 'Calle Torneo, 29', '611666777'),
('10000009J', 'Sofía Navarro', 'Avda. República Argentina, 5', '611888999'),
('10000010K', 'Diego Moreno', 'Calle San Jacinto, 19', '622111333');

