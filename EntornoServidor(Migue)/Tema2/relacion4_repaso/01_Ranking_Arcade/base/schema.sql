CREATE DATABASE IF NOT EXISTS ud2_arcade CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ud2_arcade;

DROP TABLE IF EXISTS partida;
CREATE TABLE partida (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alias_jugador VARCHAR(24) NOT NULL,
    juego VARCHAR(40) NOT NULL,
    puntos INT NOT NULL
) ENGINE=InnoDB;

INSERT INTO partida (alias_jugador, juego, puntos) VALUES
('PixelAna', 'Nebula Run', 9200),
('TurboMax', 'Kart Turbo', 7800),
('Runa88', 'Dungeon Bits', 8600),
('NaveAzul', 'Nebula Run', 5500),
('Ruta7', 'Kart Turbo', 9900),
('Dado20', 'Dungeon Bits', 4300);
