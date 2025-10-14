-- Base de datos para la actividad de listados dinámicos
-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS inmobiliaria;
USE inmobiliaria;

-- Crear la tabla viviendas
CREATE TABLE viviendas (
    id INT(3) AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(15),
    zona VARCHAR(15),
    direccion VARCHAR(30),
    dormitorios INT(1),
    precio FLOAT(10,2),
    tamano INT(5),
    extras SET('Piscina','Jardín','Garage')
);

-- Insertar datos de ejemplo
INSERT INTO viviendas (tipo, zona, direccion, dormitorios, precio, tamano, extras) VALUES
('Casa', 'Norte', 'Av. Santa Fe 1234', 3, 150000.00, 120, 'Piscina,Jardín'),
('Departamento', 'Centro', 'Corrientes 567', 2, 120000.00, 80, 'Garage'),
('Casa', 'Sur', 'Rivadavia 890', 4, 180000.00, 150, 'Piscina,Jardín,Garage'),
('Departamento', 'Norte', 'Libertador 2345', 2, 135000.00, 90, 'Garage'),
('Casa', 'Oeste', 'San Martín 456', 3, 160000.00, 130, 'Jardín'),
('Departamento', 'Centro', 'Florida 789', 1, 95000.00, 60, ''),
('Casa', 'Norte', 'Cabildo 1234', 5, 220000.00, 200, 'Piscina,Jardín,Garage'),
('Departamento', 'Sur', 'Av. 9 de Julio 567', 3, 110000.00, 100, 'Garage'),
('Casa', 'Este', 'Av. del Libertador 890', 4, 190000.00, 160, 'Piscina,Garage'),
('Departamento', 'Norte', 'Av. Las Heras 234', 2, 125000.00, 85, 'Jardín'),
('Casa', 'Oeste', 'Av. Córdoba 3456', 3, 170000.00, 140, 'Piscina,Jardín'),
('Departamento', 'Centro', 'Av. Callao 678', 1, 105000.00, 70, 'Garage'),
('Casa', 'Sur', 'Av. San Juan 901', 4, 200000.00, 180, 'Piscina,Jardín,Garage'),
('Departamento', 'Norte', 'Av. Santa Fe 2345', 2, 140000.00, 95, 'Garage'),
('Casa', 'Este', 'Av. Corrientes 1234', 3, 155000.00, 125, 'Jardín');
