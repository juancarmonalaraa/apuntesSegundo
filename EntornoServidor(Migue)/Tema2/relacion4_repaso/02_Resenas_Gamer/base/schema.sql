CREATE DATABASE IF NOT EXISTS ud2_resenas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ud2_resenas;

DROP TABLE IF EXISTS resena;
DROP TABLE IF EXISTS videojuego;
CREATE TABLE videojuego (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(80) NOT NULL,
    plataforma VARCHAR(20) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE resena (
    id INT AUTO_INCREMENT PRIMARY KEY,
    videojuego_id INT NOT NULL,
    autor VARCHAR(24) NOT NULL,
    nota INT NOT NULL,
    comentario VARCHAR(180) NOT NULL,
    FOREIGN KEY (videojuego_id) REFERENCES videojuego(id)
) ENGINE=InnoDB;

INSERT INTO videojuego (titulo, plataforma) VALUES
('Cavernas de Cristal', 'PC'),
('Turbo Arena', 'Consola'),
('Mini Nebulosa', 'Movil'),
('Dragones del Bosque', 'PC'),
('Zona Arcade', 'Consola');
INSERT INTO resena (videojuego_id, autor, nota, comentario) VALUES
(1, 'PixelAna', 9, 'Las cuevas son un reto divertido.'),
(2, 'TurboMax', 7, 'Carreras cortas pero intensas.'),
(3, 'Nova9', 8, 'Perfecto para partidas rapidas.');
