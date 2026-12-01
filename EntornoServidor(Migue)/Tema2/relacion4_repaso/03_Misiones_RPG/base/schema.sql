CREATE DATABASE IF NOT EXISTS ud2_misiones CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ud2_misiones;

DROP TABLE IF EXISTS mision;
CREATE TABLE mision (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(60) NOT NULL,
    dificultad VARCHAR(12) NOT NULL,
    recompensa INT NOT NULL,
    completada TINYINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO mision (titulo, dificultad, recompensa, completada) VALUES
('Derrotar al slime gigante', 'facil', 100, 0),
('Recuperar el cristal lunar', 'media', 450, 0),
('Vencer al dragon rojo', 'dificil', 1500, 0),
('Encontrar la aldea perdida', 'media', 300, 1),
('Recolectar cinco setas', 'facil', 80, 0);
