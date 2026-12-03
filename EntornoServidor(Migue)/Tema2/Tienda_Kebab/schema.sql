CREATE DATABASE IF NOT EXISTS ud2_tienda_kebab
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ud2_tienda_kebab;

DROP TABLE IF EXISTS pedido;
DROP TABLE IF EXISTS producto;

CREATE TABLE producto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    categoria VARCHAR(30) NOT NULL,
    precio DECIMAL(6,2) NOT NULL
);

CREATE TABLE pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente VARCHAR(60) NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    salsa VARCHAR(20) NOT NULL,
    FOREIGN KEY (producto_id) REFERENCES producto(id)
);

INSERT INTO producto (nombre, categoria, precio) VALUES
('Kebab de pollo', 'Kebab', 5.50),
('Kebab de ternera', 'Kebab', 6.00),
('Durum mixto', 'Durum', 6.50),
('Durum de pollo', 'Durum', 6.00),
('Menú kebab', 'Menú', 8.00),
('Menú durum', 'Menú', 8.50);

INSERT INTO pedido (cliente, producto_id, cantidad, salsa) VALUES
('Ana', 1, 2, 'Yogur'),
('Luis', 3, 1, 'Picante'),
('Marta', 5, 1, 'Sin salsa');
