CREATE DATABASE IF NOT EXISTS calendario_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE calendario_db;

CREATE TABLE IF NOT EXISTS recordatorios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO recordatorios (titulo, descripcion, fecha, hora) VALUES
('Ejemplo de recordatorio', 'Este registro se crea automaticamente al iniciar la base de datos.', CURDATE(), '09:00:00');
