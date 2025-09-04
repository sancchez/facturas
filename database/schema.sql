-- Archivo de esquema de base de datos
-- Estructura necesaria para que funcionen las consultas:
-- SELECT * FROM empresas
-- SELECT * FROM view_facturas WHERE codigo IN ($P{codigo})

-- Crear base de datos si no existe
CREATE DATABASE IF NOT EXISTS facturas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE facturas_db;

-- Tabla de empresas
CREATE TABLE IF NOT EXISTS empresas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(255) NOT NULL,
    nit VARCHAR(50) NOT NULL,
    direccion TEXT,
    telefono VARCHAR(50),
    email VARCHAR(100),
    ciudad VARCHAR(100),
    departamento VARCHAR(100),
    pais VARCHAR(100) DEFAULT 'Colombia',
    logo_url VARCHAR(255),
    activa BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo),
    INDEX idx_nombre (nombre),
    INDEX idx_activa (activa)
) ENGINE=InnoDB;

-- Tabla de clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    documento VARCHAR(50) NOT NULL,
    tipo_documento ENUM('CC', 'NIT', 'CE', 'PP') DEFAULT 'CC',
    direccion TEXT,
    telefono VARCHAR(50),
    email VARCHAR(100),
    ciudad VARCHAR(100),
    departamento VARCHAR(100),
    barrio VARCHAR(100),
    estrato INT,
    tipo_usuario ENUM('Residencial', 'Comercial', 'Industrial') DEFAULT 'Residencial',
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo),
    INDEX idx_documento (documento),
    INDEX idx_nombre (nombre)
) ENGINE=InnoDB;

-- Tabla de facturas
CREATE TABLE IF NOT EXISTS facturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    numero_factura VARCHAR(100) NOT NULL,
    empresa_id INT NOT NULL,
    cliente_id INT NOT NULL,
    fecha_emision DATE NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    periodo_facturacion VARCHAR(20),
    año_facturacion YEAR,
    mes_facturacion VARCHAR(20),
    subtotal DECIMAL(15,2) NOT NULL DEFAULT 0,
    impuestos DECIMAL(15,2) NOT NULL DEFAULT 0,
    descuentos DECIMAL(15,2) NOT NULL DEFAULT 0,
    total DECIMAL(15,2) NOT NULL DEFAULT 0,
    estado ENUM('Pendiente', 'Pagada', 'Vencida', 'Anulada') DEFAULT 'Pendiente',
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE RESTRICT,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE RESTRICT,
    INDEX idx_codigo (codigo),
    INDEX idx_numero_factura (numero_factura),
    INDEX idx_empresa_id (empresa_id),
    INDEX idx_cliente_id (cliente_id),
    INDEX idx_fecha_emision (fecha_emision),
    INDEX idx_estado (estado)
) ENGINE=InnoDB;

-- Tabla de servicios
CREATE TABLE IF NOT EXISTS servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    tipo ENUM('Acueducto', 'Alcantarillado', 'Aseo', 'Gas', 'Energia', 'Otros') NOT NULL,
    unidad_medida VARCHAR(20) DEFAULT 'M3',
    valor_unitario DECIMAL(15,4) NOT NULL DEFAULT 0,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo),
    INDEX idx_tipo (tipo),
    INDEX idx_activo (activo)
) ENGINE=InnoDB;

-- Tabla de detalles de factura
CREATE TABLE IF NOT EXISTS factura_detalles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    factura_id INT NOT NULL,
    servicio_id INT NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL DEFAULT 0,
    valor_unitario DECIMAL(15,4) NOT NULL DEFAULT 0,
    subtotal DECIMAL(15,2) NOT NULL DEFAULT 0,
    descuento DECIMAL(15,2) NOT NULL DEFAULT 0,
    impuesto DECIMAL(15,2) NOT NULL DEFAULT 0,
    total DECIMAL(15,2) NOT NULL DEFAULT 0,
    metros_consumidos DECIMAL(10,2),
    lectura_anterior DECIMAL(10,2),
    lectura_actual DECIMAL(10,2),
    subsidio DECIMAL(15,2) DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (factura_id) REFERENCES facturas(id) ON DELETE CASCADE,
    FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE RESTRICT,
    INDEX idx_factura_id (factura_id),
    INDEX idx_servicio_id (servicio_id)
) ENGINE=InnoDB;

-- Tabla de consumos históricos
CREATE TABLE IF NOT EXISTS consumos_historicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    año YEAR NOT NULL,
    mes TINYINT NOT NULL,
    consumo DECIMAL(10,2) NOT NULL DEFAULT 0,
    lectura DECIMAL(10,2) NOT NULL DEFAULT 0,
    fecha_lectura DATE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cliente_periodo (cliente_id, año, mes),
    INDEX idx_cliente_id (cliente_id),
    INDEX idx_año_mes (año, mes)
) ENGINE=InnoDB;

-- Vista principal para facturas (view_facturas)
CREATE OR REPLACE VIEW view_facturas AS
SELECT 
    f.id,
    f.codigo,
    f.numero_factura,
    f.fecha_emision,
    f.fecha_vencimiento,
    f.periodo_facturacion,
    f.año_facturacion,
    f.mes_facturacion,
    f.subtotal,
    f.impuestos,
    f.descuentos,
    f.total,
    f.estado,
    f.observaciones,
    -- Datos de la empresa
    e.codigo AS empresa_codigo,
    e.nombre AS empresa_nombre,
    e.nit AS empresa_nit,
    e.direccion AS empresa_direccion,
    e.telefono AS empresa_telefono,
    e.email AS empresa_email,
    e.ciudad AS empresa_ciudad,
    e.logo_url AS empresa_logo,
    -- Datos del cliente
    c.codigo AS cliente_codigo,
    c.nombre AS cliente_nombre,
    c.documento AS cliente_documento,
    c.tipo_documento AS cliente_tipo_documento,
    c.direccion AS cliente_direccion,
    c.telefono AS cliente_telefono,
    c.email AS cliente_email,
    c.ciudad AS cliente_ciudad,
    c.departamento AS cliente_departamento,
    c.barrio AS cliente_barrio,
    c.estrato AS cliente_estrato,
    c.tipo_usuario AS cliente_tipo_usuario,
    -- Información de consumo actual
    (
        SELECT SUM(fd.metros_consumidos) 
        FROM factura_detalles fd 
        WHERE fd.factura_id = f.id
    ) AS consumo_total,
    (
        SELECT MAX(fd.lectura_actual) 
        FROM factura_detalles fd 
        WHERE fd.factura_id = f.id
    ) AS lectura_actual,
    (
        SELECT MAX(fd.lectura_anterior) 
        FROM factura_detalles fd 
        WHERE fd.factura_id = f.id
    ) AS lectura_anterior,
    f.fecha_creacion,
    f.fecha_actualizacion
FROM facturas f
INNER JOIN empresas e ON f.empresa_id = e.id
INNER JOIN clientes c ON f.cliente_id = c.id
WHERE f.estado != 'Anulada';

-- Insertar datos de ejemplo para empresas
INSERT INTO empresas (codigo, nombre, nit, direccion, telefono, email, ciudad, departamento) VALUES
('EMP001', 'Empresa de Servicios Públicos del Norte S.A.S', '900123456-1', 'Calle 123 #45-67', '(1) 234-5678', 'info@espnorte.com', 'Bogotá', 'Cundinamarca'),
('EMP002', 'Acueducto y Alcantarillado del Sur LTDA', '800987654-2', 'Carrera 89 #12-34', '(2) 345-6789', 'contacto@aasur.com', 'Medellín', 'Antioquia'),
('EMP003', 'Servicios Integrales del Oriente S.A', '700456789-3', 'Avenida 56 #78-90', '(3) 456-7890', 'servicios@sioriente.com', 'Bucaramanga', 'Santander')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Insertar datos de ejemplo para clientes
INSERT INTO clientes (codigo, nombre, documento, tipo_documento, direccion, telefono, ciudad, departamento, barrio, estrato, tipo_usuario) VALUES
('CLI001', 'JUAN CARLOS RODRIGUEZ MARTINEZ', '12345678', 'CC', 'Calle 45 #23-67', '300-123-4567', 'Bogotá', 'Cundinamarca', 'Centro', 3, 'Residencial'),
('CLI002', 'ING IMPORTAIN S.A.S', '900456789-1', 'NIT', 'CARRERA CAFETERIA UNICA MARCA', '301-234-5678', 'ENVIADO', 'ANTIOQUIA', 'RURAL', 1, 'Comercial'),
('CLI003', 'MARIA FERNANDA LOPEZ GARCIA', '87654321', 'CC', 'Carrera 12 #34-56', '302-345-6789', 'Medellín', 'Antioquia', 'El Poblado', 5, 'Residencial'),
('CLI004', 'COMERCIALIZADORA DEL VALLE LTDA', '800123456-2', 'NIT', 'Avenida 6 #78-90', '303-456-7890', 'Cali', 'Valle del Cauca', 'San Fernando', 4, 'Comercial'),
('CLI005', 'CARLOS ALBERTO MENDEZ TORRES', '23456789', 'CC', 'Calle 78 #45-12', '304-567-8901', 'Bogotá', 'Cundinamarca', 'Chapinero', 4, 'Residencial'),
('CLI006', 'SUPERMERCADOS LA ECONOMIA S.A.S', '900789123-4', 'NIT', 'Carrera 15 #89-23', '305-678-9012', 'Medellín', 'Antioquia', 'Laureles', 3, 'Comercial'),
('CLI007', 'ANA LUCIA VARGAS SILVA', '34567890', 'CC', 'Avenida 30 #67-45', '306-789-0123', 'Bucaramanga', 'Santander', 'Cabecera', 3, 'Residencial'),
('CLI008', 'TEXTILES DEL NORTE LTDA', '800654321-7', 'NIT', 'Zona Industrial Lote 15', '307-890-1234', 'Barranquilla', 'Atlántico', 'Industrial', 1, 'Industrial'),
('CLI009', 'PEDRO JOSE RAMIREZ GUTIERREZ', '45678901', 'CC', 'Calle 25 #34-78', '308-901-2345', 'Cali', 'Valle del Cauca', 'Granada', 2, 'Residencial'),
('CLI010', 'RESTAURANTE EL BUEN SABOR', '900321654-8', 'NIT', 'Carrera 7 #12-89', '309-012-3456', 'Bogotá', 'Cundinamarca', 'La Candelaria', 2, 'Comercial')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Insertar datos de ejemplo para servicios
INSERT INTO servicios (codigo, nombre, descripcion, tipo, unidad_medida, valor_unitario) VALUES
('SRV001', 'Cargo Fijo Acueducto', 'Cargo fijo mensual por servicio de acueducto', 'Acueducto', 'UNIDAD', 18574.25),
('SRV002', 'Consumo Acueducto Básico', 'Consumo básico de agua potable', 'Acueducto', 'M3', 3703.04),
('SRV003', 'Consumo Acueducto Complementario', 'Consumo complementario de agua potable', 'Acueducto', 'M3', 4500.00),
('SRV004', 'Cargo Fijo Alcantarillado', 'Cargo fijo mensual por servicio de alcantarillado', 'Alcantarillado', 'UNIDAD', 12000.00),
('SRV005', 'Consumo Alcantarillado', 'Consumo de alcantarillado', 'Alcantarillado', 'M3', 2800.00)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Insertar datos de ejemplo para facturas
INSERT INTO facturas (codigo, numero_factura, empresa_id, cliente_id, fecha_emision, fecha_vencimiento, periodo_facturacion, año_facturacion, mes_facturacion, subtotal, impuestos, descuentos, total, estado) VALUES
('001', '250730538B', 1, 2, '2025-07-28', '2025-08-15', '2025-07', 2025, 'JULIO', 220000.00, 38200.00, 0.00, 258200.00, 'Pendiente'),
('002', '250730539A', 1, 1, '2025-07-28', '2025-08-15', '2025-07', 2025, 'JULIO', 150000.00, 28500.00, 0.00, 178500.00, 'Pendiente'),
('003', '250730540C', 2, 3, '2025-07-25', '2025-08-12', '2025-07', 2025, 'JULIO', 180000.00, 34200.00, 0.00, 214200.00, 'Pagada'),
('004', '250730541D', 2, 4, '2025-07-25', '2025-08-12', '2025-07', 2025, 'JULIO', 320000.00, 60800.00, 0.00, 380800.00, 'Pendiente'),
('005', '250630542E', 3, 1, '2025-06-28', '2025-07-15', '2025-06', 2025, 'JUNIO', 145000.00, 27550.00, 0.00, 172550.00, 'Pagada'),
('006', '250830543F', 1, 5, '2025-08-28', '2025-09-15', '2025-08', 2025, 'AGOSTO', 195000.00, 37050.00, 0.00, 232050.00, 'Pendiente'),
('007', '250830544G', 2, 6, '2025-08-25', '2025-09-12', '2025-08', 2025, 'AGOSTO', 285000.00, 54150.00, 0.00, 339150.00, 'Pagada'),
('008', '250830545H', 3, 7, '2025-08-28', '2025-09-15', '2025-08', 2025, 'AGOSTO', 165000.00, 31350.00, 0.00, 196350.00, 'Pendiente'),
('009', '250830546I', 1, 8, '2025-08-28', '2025-09-15', '2025-08', 2025, 'AGOSTO', 450000.00, 85500.00, 0.00, 535500.00, 'Vencida'),
('010', '250830547J', 2, 9, '2025-08-25', '2025-09-12', '2025-08', 2025, 'AGOSTO', 125000.00, 23750.00, 0.00, 148750.00, 'Pendiente'),
('011', '250830548K', 3, 10, '2025-08-28', '2025-09-15', '2025-08', 2025, 'AGOSTO', 275000.00, 52250.00, 0.00, 327250.00, 'Pagada'),
('012', '250930549L', 1, 3, '2025-09-28', '2025-10-15', '2025-09', 2025, 'SEPTIEMBRE', 210000.00, 39900.00, 0.00, 249900.00, 'Pendiente')
ON DUPLICATE KEY UPDATE numero_factura = VALUES(numero_factura);

-- Insertar detalles de factura para múltiples facturas
-- Factura 001 (ING IMPORTAIN S.A.S)
INSERT INTO factura_detalles (factura_id, servicio_id, descripcion, cantidad, valor_unitario, subtotal, descuento, impuesto, total, metros_consumidos, lectura_anterior, lectura_actual, subsidio) VALUES
(1, 1, 'Cargo Fijo Acueducto', 1, 18574.25, 18574.25, 0.00, 0.00, 24963.19, 0, 0, 0, 6207.13),
(1, 2, 'Consumo Acueducto Básico', 13, 3703.04, 48139.52, 0.00, 0.00, 72209.28, 42, 1375, 1417, 24069.76),
(1, 4, 'Cargo Fijo Alcantarillado', 1, 12000.00, 12000.00, 0.00, 0.00, 12000.00, 0, 0, 0, 0.00),
(1, 5, 'Consumo Alcantarillado', 42, 2800.00, 117600.00, 0.00, 0.00, 117600.00, 42, 1375, 1417, 0.00),
-- Factura 002 (JUAN CARLOS RODRIGUEZ)
(2, 1, 'Cargo Fijo Acueducto', 1, 18574.25, 18574.25, 0.00, 0.00, 15601.50, 0, 0, 0, 2972.75),
(2, 2, 'Consumo Acueducto Básico', 20, 3703.04, 74060.80, 0.00, 0.00, 59248.64, 20, 856, 876, 14812.16),
(2, 4, 'Cargo Fijo Alcantarillado', 1, 12000.00, 12000.00, 0.00, 0.00, 10800.00, 0, 0, 0, 1200.00),
(2, 5, 'Consumo Alcantarillado', 20, 2800.00, 56000.00, 0.00, 0.00, 50400.00, 20, 856, 876, 5600.00),
-- Factura 003 (MARIA FERNANDA LOPEZ)
(3, 1, 'Cargo Fijo Acueducto', 1, 18574.25, 18574.25, 0.00, 0.00, 18574.25, 0, 0, 0, 0.00),
(3, 2, 'Consumo Acueducto Básico', 15, 3703.04, 55545.60, 0.00, 0.00, 55545.60, 15, 245, 260, 0.00),
(3, 3, 'Consumo Acueducto Complementario', 10, 4500.00, 45000.00, 0.00, 0.00, 45000.00, 10, 245, 260, 0.00),
(3, 4, 'Cargo Fijo Alcantarillado', 1, 12000.00, 12000.00, 0.00, 0.00, 12000.00, 0, 0, 0, 0.00),
(3, 5, 'Consumo Alcantarillado', 25, 2800.00, 70000.00, 0.00, 0.00, 70000.00, 25, 245, 260, 0.00)
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

-- Insertar consumos históricos para múltiples clientes
-- Cliente 1: JUAN CARLOS RODRIGUEZ MARTINEZ (Residencial)
INSERT INTO consumos_historicos (cliente_id, año, mes, consumo, lectura, fecha_lectura) VALUES
(1, 2025, 1, 18, 820, '2025-01-28'),
(1, 2025, 2, 22, 842, '2025-02-28'),
(1, 2025, 3, 16, 858, '2025-03-28'),
(1, 2025, 4, 20, 878, '2025-04-28'),
(1, 2025, 5, 19, 897, '2025-05-28'),
(1, 2025, 6, 17, 914, '2025-06-28'),
(1, 2025, 7, 20, 934, '2025-07-28'),
-- Cliente 2: ING IMPORTAIN S.A.S (Comercial)
(2, 2025, 1, 30, 1205, '2025-01-28'),
(2, 2025, 2, 35, 1240, '2025-02-28'),
(2, 2025, 3, 25, 1265, '2025-03-28'),
(2, 2025, 4, 40, 1305, '2025-04-28'),
(2, 2025, 5, 32, 1337, '2025-05-28'),
(2, 2025, 6, 38, 1375, '2025-06-28'),
(2, 2025, 7, 42, 1417, '2025-07-28'),
-- Cliente 3: MARIA FERNANDA LOPEZ GARCIA (Residencial Estrato 5)
(3, 2025, 1, 22, 200, '2025-01-25'),
(3, 2025, 2, 28, 228, '2025-02-25'),
(3, 2025, 3, 15, 243, '2025-03-25'),
(3, 2025, 4, 25, 268, '2025-04-25'),
(3, 2025, 5, 18, 286, '2025-05-25'),
(3, 2025, 6, 24, 310, '2025-06-25'),
(3, 2025, 7, 25, 335, '2025-07-25'),
-- Cliente 4: COMERCIALIZADORA DEL VALLE LTDA (Comercial)
(4, 2025, 1, 85, 1500, '2025-01-25'),
(4, 2025, 2, 92, 1592, '2025-02-25'),
(4, 2025, 3, 78, 1670, '2025-03-25'),
(4, 2025, 4, 95, 1765, '2025-04-25'),
(4, 2025, 5, 88, 1853, '2025-05-25'),
(4, 2025, 6, 102, 1955, '2025-06-25'),
(4, 2025, 7, 96, 2051, '2025-07-25'),
-- Cliente 5: CARLOS ALBERTO MENDEZ TORRES (Residencial Estrato 4)
(5, 2025, 1, 24, 450, '2025-01-28'),
(5, 2025, 2, 28, 478, '2025-02-28'),
(5, 2025, 3, 21, 499, '2025-03-28'),
(5, 2025, 4, 26, 525, '2025-04-28'),
(5, 2025, 5, 23, 548, '2025-05-28'),
(5, 2025, 6, 29, 577, '2025-06-28'),
(5, 2025, 7, 27, 604, '2025-07-28'),
(5, 2025, 8, 31, 635, '2025-08-28')
ON DUPLICATE KEY UPDATE consumo = VALUES(consumo);

-- Crear índices adicionales para optimizar las consultas
CREATE INDEX idx_view_facturas_codigo ON facturas(codigo);
CREATE INDEX idx_view_facturas_empresa_cliente ON facturas(empresa_id, cliente_id);
CREATE INDEX idx_view_facturas_fecha_estado ON facturas(fecha_emision, estado);

-- Crear procedimiento almacenado para obtener facturas por códigos
DELIMITER //
CREATE PROCEDURE GetFacturasByCodigos(IN codigos_param TEXT)
BEGIN
    SET @sql = CONCAT('SELECT * FROM view_facturas WHERE codigo IN (', codigos_param, ')');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //
DELIMITER ;

-- Crear función para validar códigos
DELIMITER //
CREATE FUNCTION ValidarCodigo(codigo_param VARCHAR(50)) 
RETURNS BOOLEAN
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE existe INT DEFAULT 0;
    SELECT COUNT(*) INTO existe FROM facturas WHERE codigo = codigo_param;
    RETURN existe > 0;
END //
DELIMITER ;

-- Comentarios sobre el uso de las consultas
/*
ESTRUCTURA CREADA PARA SOPORTAR LAS SIGUIENTES CONSULTAS:

1. SELECT * FROM empresas
   - Obtiene todas las empresas registradas en el sistema
   - Incluye información completa de cada empresa

2. SELECT * FROM view_facturas WHERE codigo IN ($P{codigo})
   - Obtiene facturas filtradas por códigos específicos
   - La vista view_facturas incluye información completa de:
     * Datos de la factura
     * Información de la empresa emisora
     * Datos del cliente
     * Información de consumo
   - El parámetro $P{codigo} debe ser reemplazado por los códigos específicos
   - Ejemplo: SELECT * FROM view_facturas WHERE codigo IN ('001', '002', '003')

EJEMPLOS DE USO:

-- Obtener todas las empresas
SELECT * FROM empresas;

-- Obtener facturas específicas por código
SELECT * FROM view_facturas WHERE codigo IN ('001', '002');

-- Obtener facturas de una empresa específica
SELECT * FROM view_facturas WHERE empresa_codigo = 'EMP001';

-- Obtener facturas pendientes
SELECT * FROM view_facturas WHERE estado = 'Pendiente';

-- Obtener facturas de un período específico
SELECT * FROM view_facturas WHERE año_facturacion = 2025 AND mes_facturacion = 'JULIO';
*/