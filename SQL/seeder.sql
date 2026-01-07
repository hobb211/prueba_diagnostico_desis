INSERT INTO bodegas (nombre) VALUES
('Bodega 1'),
('Bodega 2'),
('Bodega 3');

INSERT INTO sucursales (nombre, bodega_id) VALUES
('Sucursal 1', 1),
('Sucursal 2', 2),
('Sucursal 3', 3),
('Sucursal 4', 1),
('Sucursal 5', 2);

INSERT INTO monedas (codigo) VALUES
('USD'),
('EUR'),
('CLP');

INSERT INTO materiales (nombre) VALUES
('Plástico'),
('Metal'),
('Madera'),
('Vidrio'),
('Textil');

INSERT INTO productos (codigo, nombre, descripcion, precio, moneda_id, sucursal_id) VALUES
('PROD001', 'Producto 1', 'Descripción del Producto 1', 19.99, 1, 1),
('PROD002', 'Producto 2', 'Descripción del Producto 2', 29.99, 2, 2),
('PROD003', 'Producto 3', 'Descripción del Producto 3', 39.99, 3, 3);

INSERT INTO producto_material (producto_id, material_id) VALUES
(1, 1),
(1, 2),
(2, 3),
(2, 4),
(3, 5),
(3, 1);