CREATE DATABASE asena_db;

USE asena_db;

CREATE TABLE actas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE NOT NULL,
    nombre VARCHAR(255) NOT NULL
);

INSERT INTO actas (fecha, nombre) VALUES
('2026-05-01', 'Acta Reunión Académica'),
('2026-05-15', 'Acta Comité Curricular');
