CREATE DATABASE IF NOT EXISTS db_ejm1;
USE db_ejm1;

CREATE TABLE IF NOT EXISTS Usuarios (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO Usuarios (nombre) VALUES 
('Juan Ramirez'),
('Ana Perez'),
('Miguel Torrez'),
('Sofia Pereira');
