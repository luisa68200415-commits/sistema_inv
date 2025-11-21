
-- Tablas de catálogo
CREATE TABLE Roles (
    id_rol SERIAL PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL
);

CREATE TABLE Colores (
    id_color SERIAL PRIMARY KEY,
    nombre_color VARCHAR(50) NOT NULL
);

CREATE TABLE Tallas (
    id_talla SERIAL PRIMARY KEY,
    nombre_talla VARCHAR(20) NOT NULL
);

CREATE TABLE Generos (
    id_genero SERIAL PRIMARY KEY,
    nombre_genero VARCHAR(20) NOT NULL
);

CREATE TABLE Modelos_Playera (
    id_modelo_playera SERIAL PRIMARY KEY,
    nombre_modelo VARCHAR(50) NOT NULL
);

CREATE TABLE Unidades_Medida (
    id_unidad SERIAL PRIMARY KEY,
    nombre_unidad VARCHAR(20) NOT NULL
);

CREATE TABLE Proveedores (
    id_proveedor SERIAL PRIMARY KEY,
    nombre_proveedor VARCHAR(100) NOT NULL,
    contacto VARCHAR(100),
    activo BOOLEAN DEFAULT TRUE
);

CREATE TABLE Categorias_Activos (
    id_categoria SERIAL PRIMARY KEY,
    nombre_categoria VARCHAR(50) NOT NULL
);

CREATE TABLE Estados_Activos (
    id_estado_activo SERIAL PRIMARY KEY,
    nombre_estado VARCHAR(50) NOT NULL
);

CREATE TABLE Tipos_Movimiento (
    id_tipo_movimiento SERIAL PRIMARY KEY,
    nombre_movimiento VARCHAR(50) NOT NULL
);

-- Tabla de usuarios
CREATE TABLE Usuarios (
    id_usuario SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    id_rol INTEGER REFERENCES Roles(id_rol),
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de productos base
CREATE TABLE Productos (
    id_producto SERIAL PRIMARY KEY,
    nombre_producto VARCHAR(100) NOT NULL,
    tipo_producto VARCHAR(50) NOT NULL
);

-- Variantes de playeras
CREATE TABLE Playeras_Variantes (
    id_variante SERIAL PRIMARY KEY,
    id_producto INTEGER REFERENCES Productos(id_producto),
    id_color INTEGER REFERENCES Colores(id_color),
    id_talla INTEGER REFERENCES Tallas(id_talla),
    id_genero INTEGER REFERENCES Generos(id_genero),
    id_modelo_playera INTEGER REFERENCES Modelos_Playera(id_modelo_playera),
    stock_actual INTEGER DEFAULT 0,
    stock_minimo INTEGER DEFAULT 0,
    costo_unitario NUMERIC(10,2),
    precio_venta NUMERIC(10,2)
);

-- Movimientos de inventario
CREATE TABLE Movimientos_Inventario (
    id_movimiento SERIAL PRIMARY KEY,
    id_tipo_movimiento INTEGER REFERENCES Tipos_Movimiento(id_tipo_movimiento),
    id_usuario INTEGER REFERENCES Usuarios(id_usuario),
    id_proveedor INTEGER REFERENCES Proveedores(id_proveedor),
    id_variante INTEGER REFERENCES Playeras_Variantes(id_variante),
    cantidad INTEGER NOT NULL,
    fecha_movimiento TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de activos
CREATE TABLE Activos (
    id_activo SERIAL PRIMARY KEY,
    nombre_activo VARCHAR(100) NOT NULL,
    id_categoria INTEGER REFERENCES Categorias_Activos(id_categoria),
    id_estado_activo INTEGER REFERENCES Estados_Activos(id_estado_activo),
    ubicacion VARCHAR(100),
    fecha_adquisicion DATE,
    fecha_fuera_servicio DATE
);

SELECT id_usuario, nombre, apellidos, correo, password_hash, id_rol, activo
	FROM public.usuarios;

SELECT * FROM Productos LIMIT 1;	

INSERT INTO Roles (nombre_rol) VALUES
('Administrador'), -- id_rol = 1
('Usuario');       -- id_rol = 2

INSERT INTO Tipos_Movimiento (nombre_movimiento) VALUES ('Ajuste Inicial');

ALTER TABLE Playeras_Variantes ADD COLUMN activo BOOLEAN DEFAULT TRUE;

INSERT INTO Productos (nombre_producto, tipo_producto) VALUES ('Playera Básica', 'Ropa');
INSERT INTO Colores (nombre_color) VALUES ('Rojo');
INSERT INTO Tallas (nombre_talla) VALUES ('M');
INSERT INTO Generos (nombre_genero) VALUES ('Unisex');
INSERT INTO Modelos_Playera (nombre_modelo) VALUES ('Clásico');

CREATE TABLE Vinilos_Variantes (
    id_variante SERIAL PRIMARY KEY,
    id_producto INTEGER REFERENCES Productos(id_producto),
    tipo_adhesivo VARCHAR(50),
    acabado VARCHAR(50),
    dimensiones VARCHAR(50),
    stock_actual INTEGER,
    precio_venta NUMERIC(10,2),
    activo BOOLEAN DEFAULT TRUE
);

INSERT INTO Productos (nombre_producto, tipo_producto)
VALUES ('Vinilo Adhesivo Mate', 'Vinilo');

INSERT INTO Vinilos_Variantes (
    id_producto, tipo_adhesivo, acabado, dimensiones, stock_actual, precio_venta, activo
) VALUES
(1, 'Removible', 'Mate', '60x100 cm', 50, 120.00, TRUE),
(1, 'Permanente', 'Brillante', '100x150 cm', 30, 180.00, TRUE),
(1, 'Removible', 'Brillante', '50x50 cm', 100, 90.00, TRUE);

CREATE TABLE Lonas_Variantes (
    id_variante SERIAL PRIMARY KEY,
    id_producto INTEGER REFERENCES Productos(id_producto),
    tipo_lona VARCHAR(50) NOT NULL,
    dimensiones VARCHAR(50) NOT NULL,
    id_color INTEGER REFERENCES Colores(id_color),
    acabado VARCHAR(50),
    stock_actual INTEGER DEFAULT 0,
    stock_minimo INTEGER DEFAULT 0,
    costo_unitario NUMERIC(10,2),
    precio_venta NUMERIC(10,2),
    activo BOOLEAN DEFAULT TRUE
);

INSERT INTO Productos (nombre_producto, tipo_producto)
VALUES ('Lona Front 13oz', 'Lona');

INSERT INTO Colores (nombre_color) VALUES
('Blanco'),
('Negro'),
('Rojo'),
('Azul'),
('Verde'),
('Amarillo'),
('Gris'),
('Transparente');

ALTER TABLE Usuarios
ADD COLUMN apellido_paterno VARCHAR(100),
ADD COLUMN apellido_materno VARCHAR(100);

UPDATE Usuarios
SET apellido_paterno = split_part(apellidos, ' ', 1),
    apellido_materno = split_part(apellidos, ' ', 2);

ALTER TABLE Usuarios
DROP COLUMN apellidos;	

ALTER TABLE Usuarios
ADD COLUMN telefono VARCHAR(20);

CREATE TABLE Usuario_Contactos (
    id_contacto SERIAL PRIMARY KEY,
    id_usuario INT NOT NULL,
    tipo_contacto VARCHAR(50) NOT NULL, -- Ej: 'Teléfono', 'Email', 'WhatsApp'
    valor_contacto VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE CASCADE
);

INSERT INTO Categorias_Activos (nombre_categoria)
VALUES
('Máquina'),
('Herramienta');

INSERT INTO Estados_Activos (nombre_estado)
VALUES
('Funcionando'),
('Mantenimiento'),
('Fuera de servicio'),
('Sin funcionamiento');

ALTER TABLE Activos ADD COLUMN activo BOOLEAN DEFAULT TRUE;

ALTER TABLE Usuarios
    ALTER COLUMN nombre TYPE VARCHAR(50),
    ALTER COLUMN apellido_paterno TYPE VARCHAR(50),
    ALTER COLUMN apellido_materno TYPE VARCHAR(50),
    ALTER COLUMN correo TYPE VARCHAR(100),
    ALTER COLUMN telefono TYPE VARCHAR(10),
    ADD CONSTRAINT correo_unico UNIQUE (correo),
    ADD CONSTRAINT telefono_check CHECK (char_length(telefono) = 10 AND telefono ~ '^[0-9]+$');

INSERT INTO Colores (nombre_color) VALUES
('Negro'), ('Blanco'), ('Gris Haspe'), ('Gris Oxford'), ('Roja'),
('Azul Marino'), ('Azul Rey'), ('Morado'), ('Jade'), ('Turquesa'),
('Naranja'), ('Rosa Pastel'), ('Rosa Neon'), ('Lima'),
('Verde Neon'), ('Azul Pastel'), ('Ladrillo'), ('Amarillo'),
('Avellana'), ('Beige'), ('Azul Cielo'), ('Azul Celeste'),
('Azul Plumbago'), ('Café');	

INSERT INTO Tallas (nombre_talla) VALUES
('CH'), ('M'), ('G'), ('XL'), ('XX'), ('Talla 8'), ('38');

INSERT INTO Productos (nombre_producto, tipo_producto) VALUES
('Playera Dama', 'Playera'),
('Playera Caballero', 'Playera'),
('Playera Polo Dama', 'Playera'),
('Playera Polo Caballero', 'Playera'),
('Playera Cuello V Mujer', 'Playera'),
('Playera Cuello V Hombre', 'Playera'),
('Playera Deportiva Hombre', 'Playera'),
('Playera Juvenil', 'Playera'),
('Playera Campaña', 'Playera'),
('Playera Tirantes Mujer', 'Playera'),
('Playera Manga Larga Mujer', 'Playera'),
('Camisa Gabardina Caballero', 'Camisa'),
('Sudadera Caballero', 'Sudadera'),
('Sudadera Niño', 'Sudadera'),
('Delantal', 'Accesorio'),
('Gorra', 'Accesorio');

INSERT INTO Activos (nombre_activo, id_categoria, id_estado_activo, ubicacion, activo)
VALUES
('Plotter de Impresión (Lona)', 1, 1, 'Producción', TRUE),
('Plotter de Corte de Vinil', 1, 1, 'Producción', TRUE),
('Plancha Para Estampado de Playeras', 1, 1, 'Producción', TRUE),
('CPU Diseñador', 2, 1, 'Oficina', TRUE),
('CPU Impresión', 2, 1, 'Oficina', TRUE),
('Monitor Diseñador', 2, 1, 'Oficina', TRUE),
('Monitor Impresión', 2, 1, 'Oficina', TRUE),
('Impresora Epson Negra', 2, 1, 'Oficina', TRUE),
('Impresora Epson Blanca', 2, 1, 'Oficina', TRUE),
('Plancha Para Gorras', 1, 1, 'Producción', TRUE),
('Ojilladora', 1, 1, 'Producción', TRUE),
('Pistola de Sellado', 1, 1, 'Producción', TRUE),
('Foliadora', 1, 1, 'Producción', TRUE),
('Mesa de Trabajo', 3, 1, 'Producción', TRUE),
('Tapete de Corte', 3, 1, 'Producción', TRUE);

INSERT INTO categorias_activos (id_categoria, nombre_categoria) VALUES
(1, 'Producción'),
(2, 'Equipo de Cómputo'),
(3, 'Herramienta'),
(4, 'Equipos de Oficina');

INSERT INTO Productos (nombre_producto, tipo_producto) VALUES
('Lona Blanca 13oz', 'Lona'),
('Lona Mesh 13oz', 'Lona'),
('Vinil Blanco', 'Vinilo'),
('Vinil Mate', 'Vinilo'),
('Vinil Transparente', 'Vinilo'),
('Vinil Microperforado', 'Vinilo'),
('Vinil Electrostatico Transparente', 'Vinilo'),
('Viniles Colores Básicos', 'Vinilo'),
('Viniles Metálicos', 'Vinilo'),
('Viniles Fotoluminicentes', 'Vinilo'),
('Viniles Reflejantes', 'Vinilo'),
('Viniles Neon', 'Vinilo'),
('Vinil Textil', 'Vinilo');

INSERT INTO Vinilos_Variantes (id_producto, tipo_adhesivo, acabado, dimensiones, stock_actual, precio_venta)
VALUES
( (SELECT id_producto FROM Productos WHERE nombre_producto = 'Vinil Blanco'), 'Adhesivo Permanente', 'Brillante', '1.22m x 50m', 10, 150.00),
( (SELECT id_producto FROM Productos WHERE nombre_producto = 'Vinil Mate'), 'Adhesivo Permanente', 'Mate', '1.22m x 50m', 10, 150.00),
( (SELECT id_producto FROM Productos WHERE nombre_producto = 'Vinil Transparente'), 'Adhesivo Permanente', 'Brillante', '1.22m x 50m', 10, 150.00);

ALTER TABLE Lonas_Variantes ADD COLUMN nombre_lona VARCHAR(100);

ALTER TABLE vinilos_variantes ADD COLUMN id_color integer;
ALTER TABLE vinilos_variantes ADD CONSTRAINT vinilos_variantes_id_color_fkey FOREIGN KEY (id_color) REFERENCES colores(id_color);

-- Tipos de movimiento
CREATE TABLE tipos_movimiento (
    id_tipo_movimiento SERIAL PRIMARY KEY,
    nombre_movimiento VARCHAR(50) NOT NULL
);

-- Encabezado de ventas
CREATE TABLE ventas (
    id_venta SERIAL PRIMARY KEY,
    id_usuario INTEGER NOT NULL,
    fecha_venta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_venta NUMERIC(10,2) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- Detalle de ventas
CREATE TABLE detalle_ventas (
    id_detalle SERIAL PRIMARY KEY,
    id_venta INTEGER NOT NULL,
    id_variante INTEGER NOT NULL,
    tipo_producto VARCHAR(20) NOT NULL, -- playera, vinilo, lona
    cantidad INTEGER NOT NULL,
    precio_unitario NUMERIC(10,2) NOT NULL,
    subtotal NUMERIC(10,2) NOT NULL,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta)
);

-- Encabezado de compras
CREATE TABLE compras (
    id_compra SERIAL PRIMARY KEY,
    id_usuario INTEGER NOT NULL,
    id_proveedor INTEGER NOT NULL,
    fecha_compra TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_compra NUMERIC(10,2) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor)
);

-- Detalle de compras
CREATE TABLE detalle_compras (
    id_detalle SERIAL PRIMARY KEY,
    id_compra INTEGER NOT NULL,
    id_variante INTEGER NOT NULL,
    tipo_producto VARCHAR(20) NOT NULL,
    cantidad INTEGER NOT NULL,
    costo_unitario NUMERIC(10,2) NOT NULL,
    subtotal NUMERIC(10,2) NOT NULL,
    FOREIGN KEY (id_compra) REFERENCES compras(id_compra)
);

-- Movimientos de inventario (ya existe, pero se usa aquí también)
-- Asegúrate de que tenga:
-- id_tipo_movimiento, id_usuario, id_proveedor (nullable), id_variante, cantidad, fecha_movimiento

-- Ejemplo de tipos_movimiento:
INSERT INTO tipos_movimiento (nombre_movimiento) VALUES
('Entrada por compra'),
('Salida por venta'),
('Ajuste manual');

ALTER TABLE usuarios ADD COLUMN imagen VARCHAR(255) NULL;
