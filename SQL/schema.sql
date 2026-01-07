CREATE TABLE IF NOT EXISTS bodegas (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
);
CREATE TABLE IF NOT EXISTS sucursales (
    id SERIAL PRIMARY KEY,
    bodega_id INT NOT NULL REFERENCES bodegas(id),
    nombre VARCHAR(50) NOT NULL UNIQUE
);
CREATE TABLE IF NOT EXISTS monedas (
    id SERIAL PRIMARY KEY,
    codigo VARCHAR(3) NOT NULL UNIQUE
);
CREATE TABLE IF NOT EXISTS materiales (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
);
CREATE TABLE IF NOT EXISTS productos (
    id SERIAL PRIMARY KEY,
    codigo VARCHAR(15) NOT NULL UNIQUE,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT NOT NULL,
    precio NUMERIC(10, 2) NOT NULL,
    moneda_id INT NOT NULL REFERENCES monedas(id),
    sucursal_id INT NOT NULL REFERENCES sucursales(id)
);
CREATE TABLE IF NOT EXISTS producto_material (
    producto_id INT NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
    material_id INT NOT NULL REFERENCES materiales(id) ON DELETE CASCADE,
    PRIMARY KEY (producto_id, material_id)
);