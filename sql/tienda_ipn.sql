-- Base de datos de la Tienda IPN (Sistema de Control de Inventario)
-- Importar desde phpMyAdmin (pestaña "Importar") o con:  mysql -u root < sql/tienda_ipn.sql
-- Se puede importar varias veces sin duplicar datos.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS tienda_ipn CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_ipn;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(20) NOT NULL UNIQUE,
    correo VARCHAR(80) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    escuela VARCHAR(60) NOT NULL,
    origen ENUM('IPN','Externa') NOT NULL,
    rol ENUM('admin','almacen','cliente') NOT NULL DEFAULT 'cliente',
    fecha_alta TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS productos (
    codigo VARCHAR(7) PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    categoria VARCHAR(20) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    existencias INT UNSIGNED NOT NULL,
    descripcion VARCHAR(200) NOT NULL,
    imagen VARCHAR(100) NOT NULL
);

-- Usuarios de ejemplo (las contraseñas están cifradas con password_hash)
--   admin@escom.ipn.mx    contraseña: Admin123    (administrador)
--   almacen@escom.ipn.mx  contraseña: Almacen123  (encargado de almacén)
INSERT IGNORE INTO usuarios (usuario, correo, contrasena, escuela, origen, rol) VALUES
('administrador', 'admin@escom.ipn.mx', '$2y$10$wxwlKLx94Ei.hle7IpKIp.n.1ocWIFrEtzLvdaadOwlWn3drNsVxa', 'ESCOM', 'IPN', 'admin'),
('encargado', 'almacen@escom.ipn.mx', '$2y$10$bZZW9XtLv9OvGuzKfdxG/OHN4RAIB6V9xPXmVv086vSWKhM5g8ECm', 'ESCOM', 'IPN', 'almacen');

-- Los 16 productos del catálogo
INSERT IGNORE INTO productos (codigo, nombre, categoria, precio, existencias, descripcion, imagen) VALUES
('ESC-001', 'Chamarra ESCOM Azul', 'Ropa', 599.00, 18, 'Chamarra institucional de poliéster con forro interior y logotipo bordado. Tallas CH a XG.', 'ESC-001.WEBP'),
('ESC-002', 'Chamarra IPN Guinda', 'Ropa', 549.00, 12, 'Chamarra guinda con escudo del Politécnico en el pecho y cierre completo.', 'ESC-002.JPG'),
('ESC-003', 'Playera ESCOM Clásica', 'Ropa', 149.00, 45, 'Playera de algodón con el logotipo de la Escuela Superior de Cómputo.', 'ESC-003.JPG'),
('ESC-004', 'Playera IPN Huélum', 'Ropa', 139.00, 38, 'Playera guinda con la porra politécnica impresa al frente.', 'ESC-004.jpg'),
('ESC-005', 'Sudadera con Gorro ESCOM', 'Ropa', 399.00, 22, 'Sudadera afelpada con gorro ajustable y bolsa canguro.', 'ESC-005.JPG'),
('ESC-006', 'Gorra IPN Bordada', 'Accesorios', 129.00, 30, 'Gorra ajustable con el escudo del IPN bordado al frente.', 'ESC-006.PNG'),
('ESC-007', 'Termo ESCOM 600 ml', 'Accesorios', 179.00, 25, 'Termo de acero inoxidable de doble pared que conserva la temperatura hasta 12 horas.', 'ESC-007.PNG'),
('ESC-008', 'Taza Politécnica', 'Accesorios', 79.00, 60, 'Taza de cerámica de 350 ml con el escudo del Politécnico.', 'ESC-008.JPG'),
('ESC-009', 'Mochila IPN Antirrobo', 'Accesorios', 499.00, 9, 'Mochila con compartimento acolchado para laptop de 15 pulgadas y puerto USB.', 'ESC-009.WEBP'),
('ESC-016', 'Paraguas IPN Negro', 'Accesorios', 179.00, 8, 'Paraguas automático de ocho varillas con las siglas.', 'ESC-016.PNG'),
('ESC-010', 'Peluche Burrita Blanca', 'Coleccionables', 169.00, 7, 'Peluche de 30 cm de la mascota del Politécnico, relleno hipoalergénico.', 'ESC-010.JPG'),
('ESC-011', 'Pin Metálico Escudo IPN', 'Coleccionables', 25.00, 120, 'Pin esmaltado de 2.5 cm con broche trasero de mariposa.', 'ESC-011.JPG'),
('ESC-012', 'Llavero ESCOM', 'Coleccionables', 39.00, 54, 'Llavero de acrílico con la figura, símbolo de la escuela.', 'ESC-012.JPG'),
('ESC-013', 'Cuaderno Profesional ESCOM', 'Papelería', 49.00, 80, 'Cuaderno de 100 hojas cuadriculadas con pasta dura institucional.', 'ESC-013.JPG'),
('ESC-014', 'Pluma Metálica IPN', 'Papelería', 25.00, 5, 'Pluma de cuerpo metálico con grabado láser del nombre del Instituto.', 'ESC-014.JPG'),
('ESC-015', 'Calcomanías ESCOM', 'Papelería', 25.00, 95, 'Paquete de 6 calcomanías resistentes al agua para laptop o cuaderno.', 'ESC-015.JPG');
