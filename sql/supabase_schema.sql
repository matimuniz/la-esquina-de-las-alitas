-- Esquema compatible con PostgreSQL / Supabase
-- Ejecuta este archivo en el SQL Editor de Supabase.

CREATE TYPE user_role AS ENUM ('Administrador', 'Cliente');
CREATE TYPE user_status AS ENUM ('Activo', 'Inactivo');
CREATE TYPE product_status AS ENUM ('Activo', 'Inactivo');
CREATE TYPE category_status AS ENUM ('Activo', 'Inactivo');
CREATE TYPE pedido_status AS ENUM (
  'Pendiente',
  'Preparando',
  'En camino',
  'Entregado',
  'Cancelado'
);
CREATE TYPE payment_status AS ENUM ('Pendiente', 'Pagado', 'Rechazado');
CREATE TYPE contact_status AS ENUM ('Nuevo', 'Leido');

CREATE TABLE IF NOT EXISTS usuarios (
  id BIGSERIAL PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol user_role NOT NULL DEFAULT 'Cliente',
  estado user_status NOT NULL DEFAULT 'Activo',
  telefono VARCHAR(20),
  direccion TEXT,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS clientes (
  id BIGSERIAL PRIMARY KEY,
  usuario_id BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  telefono VARCHAR(20),
  direccion TEXT,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS empleados (
  id BIGSERIAL PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  cargo VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  telefono VARCHAR(20),
  salario NUMERIC(10,2) DEFAULT 0.00,
  estado user_status NOT NULL DEFAULT 'Activo'
);

CREATE TABLE IF NOT EXISTS categorias (
  id BIGSERIAL PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion TEXT,
  estado category_status NOT NULL DEFAULT 'Activo'
);

CREATE TABLE IF NOT EXISTS productos (
  id BIGSERIAL PRIMARY KEY,
  categoria_id BIGINT NOT NULL REFERENCES categorias(id) ON DELETE CASCADE,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT,
  precio NUMERIC(10,2) NOT NULL,
  imagen VARCHAR(255) DEFAULT 'img/productos/default.jpg',
  stock INT NOT NULL DEFAULT 0,
  destacado BOOLEAN NOT NULL DEFAULT FALSE,
  estado product_status NOT NULL DEFAULT 'Activo'
);

CREATE TABLE IF NOT EXISTS pedidos (
  id BIGSERIAL PRIMARY KEY,
  usuario_id BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  cliente_id BIGINT REFERENCES clientes(id) ON DELETE SET NULL,
  fecha TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  subtotal NUMERIC(10,2) NOT NULL,
  iva NUMERIC(10,2) NOT NULL,
  total NUMERIC(10,2) NOT NULL,
  metodo_pago VARCHAR(50) DEFAULT 'Efectivo',
  estado pedido_status NOT NULL DEFAULT 'Pendiente',
  direccion_entrega TEXT
);

CREATE TABLE IF NOT EXISTS detalle_pedidos (
  id BIGSERIAL PRIMARY KEY,
  pedido_id BIGINT NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
  producto_id BIGINT NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
  cantidad INT NOT NULL,
  precio_unitario NUMERIC(10,2) NOT NULL,
  subtotal NUMERIC(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS ventas (
  id BIGSERIAL PRIMARY KEY,
  pedido_id BIGINT NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
  total NUMERIC(10,2) NOT NULL,
  fecha TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS facturas (
  id BIGSERIAL PRIMARY KEY,
  pedido_id BIGINT NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
  numero_factura VARCHAR(50) NOT NULL UNIQUE,
  fecha TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  subtotal NUMERIC(10,2) NOT NULL,
  iva NUMERIC(10,2) NOT NULL,
  total NUMERIC(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS pagos (
  id BIGSERIAL PRIMARY KEY,
  pedido_id BIGINT NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
  factura_id BIGINT REFERENCES facturas(id) ON DELETE SET NULL,
  monto NUMERIC(10,2) NOT NULL,
  metodo VARCHAR(50) NOT NULL,
  estado payment_status NOT NULL DEFAULT 'Pendiente',
  fecha TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS contactos (
  id BIGSERIAL PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telefono VARCHAR(20),
  mensaje TEXT NOT NULL,
  fecha TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  estado contact_status NOT NULL DEFAULT 'Nuevo'
);

-- Seed data
INSERT INTO categorias (nombre, descripcion)
VALUES
  ('Alitas', 'Variedad de alitas BBQ y especiales'),
  ('Acompañamientos', 'Papas, nuggets y entradas'),
  ('Hamburguesas', 'Hamburguesas gourmet y clásicas'),
  ('Bebidas', 'Bebidas frías y refrescos'),
  ('Postres', 'Postres dulces para terminar')
ON CONFLICT DO NOTHING;

INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, stock, destacado, estado)
VALUES
  (1, '6 Alitas BBQ', '6 alitas con salsa BBQ clásica.', 7.50, 'img/productos/alitas6.jpg', 50, TRUE, 'Activo'),
  (1, '12 Alitas BBQ', '12 alitas con salsa BBQ artesanal.', 14.00, 'img/productos/alitas12.jpg', 40, TRUE, 'Activo'),
  (1, '18 Alitas BBQ', '18 alitas con salsa BBQ y toque ahumado.', 20.00, 'img/productos/alitas18.jpg', 30, TRUE, 'Activo'),
  (1, '24 Alitas BBQ', '24 alitas para compartir en familia.', 26.00, 'img/productos/alitas24.jpg', 25, TRUE, 'Activo'),
  (2, 'Papas Fritas', 'Papas fritas clásicas con sal.', 4.50, 'img/productos/papas.jpg', 30, FALSE, 'Activo'),
  (2, 'Papas con Queso', 'Papas con queso derretido.', 6.50, 'img/productos/papas_queso.jpg', 25, FALSE, 'Activo'),
  (3, 'Hamburguesa Clásica', 'Carne, queso y tomate.', 8.00, 'img/productos/hamburguesa.jpg', 20, FALSE, 'Activo'),
  (4, 'Coca-Cola', 'Refresco de 500 ml.', 2.50, 'img/productos/coca.jpg', 50, FALSE, 'Activo'),
  (5, 'Brownie', 'Brownie de chocolate caliente.', 4.00, 'img/productos/brownie.jpg', 15, FALSE, 'Activo')
ON CONFLICT DO NOTHING;

INSERT INTO usuarios (nombre, apellido, email, password, rol, estado, telefono, direccion)
VALUES
  ('Admin', 'General', 'admin@laesquinadelasalitas.com', 'admin123', 'Administrador', 'Activo', '0999999999', 'Guayaquil'),
  ('Carlos', 'Mendoza', 'cliente@laesquinadelasalitas.com', 'cliente123', 'Cliente', 'Activo', '0988888888', 'Guayaquil')
ON CONFLICT (email) DO NOTHING;

INSERT INTO clientes (usuario_id, nombre, apellido, email, telefono, direccion)
VALUES
  (2, 'Carlos', 'Mendoza', 'cliente@laesquinadelasalitas.com', '0988888888', 'Guayaquil')
ON CONFLICT (email) DO NOTHING;

INSERT INTO empleados (nombre, apellido, cargo, email, telefono, salario, estado)
VALUES
  ('María', 'López', 'Cajera', 'maria@laesquinadelasalitas.com', '0977777777', 550.00, 'Activo'),
  ('José', 'Ramírez', 'Chef', 'jose@laesquinadelasalitas.com', '0966666666', 700.00, 'Activo')
ON CONFLICT (email) DO NOTHING;
