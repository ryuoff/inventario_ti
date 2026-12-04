-- ============================================================
--  BASE DE DATOS: INVENTARIO COMPLETO — ÁREA DE TI
--  Motor:  MySQL / MariaDB
--  Versión: 2.0 — Completo
--  Fecha:  2026-03-09
-- ============================================================
--  MÓDULOS:
--    1. Catálogos base
--    2. Equipos de cómputo
--    3. Licencias de software
--    4. Infraestructura de red / IPs
--    5. Dispositivos móviles
--    6. Consumibles / Stock
--    7. Rack / Data Center
--    8. Copias de seguridad
--    9. Cuentas y accesos
--   10. Préstamos temporales
--   11. Incidentes / Tickets
--   12. Mantenimientos
--   13. Historial de asignaciones
--   14. Vistas y consultas útiles
-- ============================================================

CREATE DATABASE IF NOT EXISTS inventario_ti
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inventario_ti;

-- ============================================================
--  MÓDULO 1 — CATÁLOGOS BASE
-- ============================================================

CREATE TABLE IF NOT EXISTS tipos_equipo (
    id_tipo       INT          NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(60)  NOT NULL,
    descripcion   VARCHAR(200),
    PRIMARY KEY (id_tipo),
    UNIQUE KEY uq_tipo_nombre (nombre)
);

INSERT INTO tipos_equipo (nombre, descripcion) VALUES
    ('Laptop',        'Computadora portátil'),
    ('Desktop',       'Computadora de escritorio'),
    ('Servidor',      'Servidor físico o en torre'),
    ('Impresora',     'Impresora láser, inyección o multifuncional'),
    ('Switch',        'Switch de red administrable o no administrable'),
    ('Router',        'Router de red'),
    ('Firewall',      'Appliance de seguridad perimetral'),
    ('Access Point',  'Punto de acceso inalámbrico'),
    ('UPS',           'Sistema de alimentación ininterrumpida'),
    ('Monitor',       'Pantalla independiente'),
    ('Tablet',        'Dispositivo tablet'),
    ('Teléfono IP',   'Teléfono VOIP'),
    ('Proyector',     'Proyector / cañón'),
    ('Escáner',       'Escáner de documentos'),
    ('NAS/SAN',       'Almacenamiento en red'),
    ('KVM',           'Switch KVM'),
    ('Patch Panel',   'Panel de parcheo'),
    ('Otro',          'Equipo no categorizado');


CREATE TABLE IF NOT EXISTS estados_equipo (
    id_estado   INT          NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(50)  NOT NULL,
    descripcion VARCHAR(200),
    PRIMARY KEY (id_estado),
    UNIQUE KEY uq_estado (nombre)
);

INSERT INTO estados_equipo (nombre, descripcion) VALUES
    ('Activo',        'Equipo en uso normal'),
    ('Disponible',    'Libre, listo para asignar'),
    ('En Reparación', 'Enviado a servicio técnico'),
    ('Dado de Baja',  'Retirado del inventario'),
    ('En Préstamo',   'Prestado temporalmente'),
    ('En Almacén',    'En bodega sin asignar'),
    ('Obsoleto',      'Funcional pero fuera de soporte');


CREATE TABLE IF NOT EXISTS areas (
    id_area     INT          NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(100) NOT NULL,
    responsable VARCHAR(150),
    extension   VARCHAR(20),
    PRIMARY KEY (id_area),
    UNIQUE KEY uq_area (nombre)
);

INSERT INTO areas (nombre, responsable) VALUES
    ('Soporte TI',       'Jefe de Soporte'),
    ('Redes',            'Administrador de Red'),
    ('Infraestructura',  'Gerente de Infraestructura'),
    ('Helpdesk',         'Coordinador Helpdesk'),
    ('Desarrollo',       'Líder de Desarrollo'),
    ('Seguridad TI',     'Oficial de Seguridad'),
    ('Dirección TI',     'Director de TI'),
    ('Administración',   NULL),
    ('Ventas',           NULL),
    ('RRHH',             NULL),
    ('Finanzas',         NULL),
    ('Operaciones',      NULL);


CREATE TABLE IF NOT EXISTS proveedores (
    id_proveedor  INT          NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(150) NOT NULL,
    contacto      VARCHAR(150),
    telefono      VARCHAR(20),
    email         VARCHAR(150),
    sitio_web     VARCHAR(200),
    rfc           VARCHAR(20),
    notas         TEXT,
    PRIMARY KEY (id_proveedor)
);

INSERT INTO proveedores (nombre, contacto, telefono, email) VALUES
    ('Dell México',     'Ventas Dell',    '800-999-3355', 'ventas@dell.com.mx'),
    ('PC+',             'Asesor PC+',     '55-1234-5678', 'ventas@pcmas.mx'),
    ('Lenovo Partner',  'Dist. Lenovo',   '55-8765-4321', 'soporte@lenovomx.com'),
    ('Dell EMC',        'Ventas Server',  '800-999-3355', 'emc@dell.com.mx'),
    ('iShop',           'Apple Premium',  '55-2222-3333', 'ventas@ishop.mx'),
    ('HP Direct',       'HP México',      '800-474-6836', 'ventas@hp.com.mx'),
    ('Cisco Partner',   'Dist. Cisco',    '55-4444-5555', 'cisco@partner.mx'),
    ('APC Partner',     'APC/Schneider',  '55-6666-7777', 'apc@schneider.mx'),
    ('Microsoft',       'MSFT Licensing', '800-123-0100', 'licencias@microsoft.com'),
    ('Telcel Empresas', 'Ejecutivo B2B',  '55-9999-0000', 'empresas@telcel.com');


-- ============================================================
--  MÓDULO 2 — EQUIPOS DE CÓMPUTO
-- ============================================================

CREATE TABLE IF NOT EXISTS equipos (
    id_activo          VARCHAR(20)   NOT NULL,
    id_tipo            INT           NOT NULL,
    marca              VARCHAR(80)   NOT NULL,
    modelo             VARCHAR(100)  NOT NULL,
    numero_serie       VARCHAR(100)  NOT NULL,
    -- Especificaciones técnicas
    procesador         VARCHAR(120),
    ram_gb             SMALLINT UNSIGNED,
    almacenamiento     VARCHAR(120),
    sistema_operativo  VARCHAR(100),
    monitor            VARCHAR(100),
    perifericos        VARCHAR(200),
    -- Asignación
    usuario_asignado   VARCHAR(150),
    id_area            INT,
    ubicacion_fisica   VARCHAR(200),
    id_rack            INT,
    unidad_rack        TINYINT,          -- posición U en el rack
    -- Estado y fechas
    id_estado          INT           NOT NULL DEFAULT 1,
    fecha_compra       DATE,
    garantia_hasta     DATE,
    numero_orden       VARCHAR(60),
    -- Gestión
    id_proveedor       INT,
    costo              DECIMAL(12,2),
    numero_factura     VARCHAR(60),
    etiqueta_activo    VARCHAR(60),      -- etiqueta física pegada al equipo
    observaciones      TEXT,
    -- Auditoría
    creado_en          DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                                     ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_activo),
    CONSTRAINT fk_eq_tipo      FOREIGN KEY (id_tipo)      REFERENCES tipos_equipo  (id_tipo),
    CONSTRAINT fk_eq_estado    FOREIGN KEY (id_estado)    REFERENCES estados_equipo(id_estado),
    CONSTRAINT fk_eq_area      FOREIGN KEY (id_area)      REFERENCES areas         (id_area),
    CONSTRAINT fk_eq_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedores   (id_proveedor)
);

CREATE INDEX idx_eq_tipo    ON equipos (id_tipo);
CREATE INDEX idx_eq_estado  ON equipos (id_estado);
CREATE INDEX idx_eq_area    ON equipos (id_area);
CREATE INDEX idx_eq_usuario ON equipos (usuario_asignado);

INSERT INTO equipos (id_activo,id_tipo,marca,modelo,numero_serie,procesador,ram_gb,almacenamiento,sistema_operativo,perifericos,usuario_asignado,id_area,ubicacion_fisica,id_estado,fecha_compra,garantia_hasta,id_proveedor,costo,observaciones) VALUES
('ACT-001',1,'Dell','Latitude 5520','DL2023A001','Intel Core i5-11th',16,'SSD 512GB','Windows 11 Pro','Mouse, Teclado','Ana García',1,'Oficina TI - Piso 2',1,'2023-03-15','2026-03-15',1,18500.00,'Equipo principal soporte'),
('ACT-002',2,'HP','ProDesk 400 G7','HP2022B042','Intel Core i7-10th',32,'SSD 256GB + HDD 1TB','Windows 10 Pro','Mouse, Teclado, Webcam','Carlos López',2,'Server Room',1,'2022-08-10','2025-08-10',2,22000.00,'Estación administración de red'),
('ACT-003',1,'Lenovo','ThinkPad E14','LN2021C031','AMD Ryzen 5 5500U',8,'SSD 256GB','Windows 11 Pro','Mouse','María Torres',4,'Oficina TI - Piso 2',1,'2021-11-20','2024-11-20',3,15800.00,NULL),
('ACT-004',3,'Dell','PowerEdge R740','SRV2020001','Intel Xeon Silver 4210',64,'SSD 4TB RAID','Windows Server 2022',NULL,NULL,3,'Data Center',1,'2020-06-01','2025-06-01',4,85000.00,'Servidor principal producción'),
('ACT-005',2,'Apple','Mac mini M2','APL2023D010','Apple M2',16,'SSD 512GB','macOS Ventura','Magic Mouse, Magic KB','Luis Hernández',5,'Oficina Dev - Piso 3',1,'2023-07-22','2026-07-22',5,28500.00,'Equipo desarrollo web'),
('ACT-006',1,'HP','EliteBook 840','HP2021E009','Intel Core i5-10th',8,'SSD 256GB','Windows 10 Pro','Mouse',NULL,NULL,'Almacén TI',2,'2021-04-05','2024-04-05',2,16200.00,'Pendiente reasignación'),
('ACT-007',4,'HP','LaserJet M404dn','PRNHP2022001',NULL,NULL,NULL,NULL,'Cable USB, Cable Red','Compartida',1,'Oficina TI - Piso 2',1,'2022-02-14','2025-02-14',6,8900.00,'Impresora B/N en red'),
('ACT-008',5,'Cisco','Catalyst 2960X','SW2019001',NULL,NULL,NULL,'IOS 15.2',NULL,NULL,2,'Data Center',1,'2019-09-30','2024-09-30',7,32000.00,'Switch core 48 puertos'),
('ACT-009',1,'Dell','Inspiron 15','DL2020F022','Intel Core i3-10th',4,'HDD 500GB','Windows 10 Home','Mouse','Pedro Ramírez',4,'Oficina TI - Piso 2',3,'2020-12-01','2023-12-01',1,12400.00,'Pantalla dañada - en servicio'),
('ACT-010',9,'APC','Smart-UPS 1500','APC2021001',NULL,NULL,NULL,NULL,NULL,NULL,3,'Data Center',1,'2021-08-18','2025-08-18',8,11500.00,'UPS principal data center');


-- ============================================================
--  MÓDULO 3 — LICENCIAS DE SOFTWARE
-- ============================================================

CREATE TABLE IF NOT EXISTS software (
    id_software    INT          NOT NULL AUTO_INCREMENT,
    nombre         VARCHAR(150) NOT NULL,
    fabricante     VARCHAR(100),
    version        VARCHAR(50),
    categoria      ENUM('Sistema Operativo','Ofimática','Seguridad','Desarrollo',
                        'Diseño','ERP/CRM','Comunicación','Base de Datos',
                        'Virtualización','Monitoreo','Otro') NOT NULL DEFAULT 'Otro',
    descripcion    VARCHAR(300),
    PRIMARY KEY (id_software)
);

INSERT INTO software (nombre, fabricante, version, categoria) VALUES
    ('Windows 11 Pro',          'Microsoft', '23H2',     'Sistema Operativo'),
    ('Windows Server 2022',     'Microsoft', 'Standard', 'Sistema Operativo'),
    ('Microsoft 365 Business',  'Microsoft', '2024',     'Ofimática'),
    ('Adobe Creative Cloud',    'Adobe',     '2024',     'Diseño'),
    ('Visual Studio Code',      'Microsoft', '1.87',     'Desarrollo'),
    ('Norton Endpoint Security','NortonLifeLock','22.x', 'Seguridad'),
    ('VMware Workstation Pro',  'VMware',    '17',       'Virtualización'),
    ('MySQL Workbench',         'Oracle',    '8.0',      'Base de Datos'),
    ('Slack',                   'Salesforce','4.x',      'Comunicación'),
    ('Zoom',                    'Zoom',      '5.x',      'Comunicación');


CREATE TABLE IF NOT EXISTS licencias (
    id_licencia       INT           NOT NULL AUTO_INCREMENT,
    id_software       INT           NOT NULL,
    tipo_licencia     ENUM('OEM','Volumen','Suscripción','Perpetua','Freemium','Open Source') NOT NULL,
    clave_producto    VARCHAR(200),
    cantidad_total    INT           NOT NULL DEFAULT 1,
    cantidad_usada    INT           NOT NULL DEFAULT 0,
    fecha_compra      DATE,
    fecha_vencimiento DATE,
    id_proveedor      INT,
    costo_total       DECIMAL(12,2),
    numero_contrato   VARCHAR(80),
    numero_factura    VARCHAR(60),
    notas             TEXT,
    creado_en         DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_licencia),
    CONSTRAINT fk_lic_software   FOREIGN KEY (id_software)   REFERENCES software    (id_software),
    CONSTRAINT fk_lic_proveedor  FOREIGN KEY (id_proveedor)  REFERENCES proveedores (id_proveedor),
    CONSTRAINT chk_lic_usada     CHECK (cantidad_usada <= cantidad_total)
);

CREATE INDEX idx_lic_software    ON licencias (id_software);
CREATE INDEX idx_lic_vencimiento ON licencias (fecha_vencimiento);

INSERT INTO licencias (id_software,tipo_licencia,cantidad_total,cantidad_usada,fecha_compra,fecha_vencimiento,id_proveedor,costo_total,numero_contrato) VALUES
    (1, 'OEM',         50, 48, '2022-01-01', NULL,         9,  45000.00, 'CONT-WIN-001'),
    (2, 'Volumen',      5,  3, '2020-06-01', NULL,         9,  62000.00, 'CONT-SRV-001'),
    (3, 'Suscripción', 30, 28, '2024-01-01', '2025-01-01', 9,  54000.00, 'CONT-M365-001'),
    (4, 'Suscripción', 10,  5, '2024-02-01', '2025-02-01', 9, 120000.00, 'CONT-ADO-001'),
    (6, 'Suscripción', 50, 50, '2024-03-01', '2025-03-01', 2,  18000.00, 'CONT-AV-001');


-- Asignación de licencias a equipos
CREATE TABLE IF NOT EXISTS licencias_equipos (
    id              INT         NOT NULL AUTO_INCREMENT,
    id_licencia     INT         NOT NULL,
    id_activo       VARCHAR(20) NOT NULL,
    usuario         VARCHAR(150),
    fecha_asignacion DATE       NOT NULL DEFAULT (CURDATE()),
    fecha_liberacion DATE,
    notas           VARCHAR(300),
    PRIMARY KEY (id),
    CONSTRAINT fk_leq_licencia FOREIGN KEY (id_licencia) REFERENCES licencias (id_licencia),
    CONSTRAINT fk_leq_equipo   FOREIGN KEY (id_activo)   REFERENCES equipos   (id_activo)
);


-- ============================================================
--  MÓDULO 4 — INFRAESTRUCTURA DE RED / IPs
-- ============================================================

CREATE TABLE IF NOT EXISTS vlans (
    id_vlan      INT          NOT NULL AUTO_INCREMENT,
    numero_vlan  SMALLINT     NOT NULL,
    nombre       VARCHAR(80)  NOT NULL,
    descripcion  VARCHAR(200),
    subred       VARCHAR(50),        -- Ej: 192.168.10.0/24
    gateway      VARCHAR(45),
    dns_primario VARCHAR(45),
    dns_secundario VARCHAR(45),
    PRIMARY KEY (id_vlan),
    UNIQUE KEY uq_vlan_num (numero_vlan)
);

INSERT INTO vlans (numero_vlan, nombre, subred, gateway) VALUES
    (1,   'Management',   '192.168.1.0/24',   '192.168.1.1'),
    (10,  'Usuarios TI',  '192.168.10.0/24',  '192.168.10.1'),
    (20,  'Servidores',   '192.168.20.0/24',  '192.168.20.1'),
    (30,  'WiFi Corp',    '192.168.30.0/24',  '192.168.30.1'),
    (40,  'Impresoras',   '192.168.40.0/24',  '192.168.40.1'),
    (99,  'DMZ',          '10.0.99.0/24',     '10.0.99.1');


CREATE TABLE IF NOT EXISTS direcciones_ip (
    id_ip           INT          NOT NULL AUTO_INCREMENT,
    direccion_ip    VARCHAR(45)  NOT NULL,
    id_vlan         INT,
    tipo            ENUM('Estática','DHCP','Reservada','Gateway','Servidor DNS',
                         'Servidor DHCP','Virtual IP','Otro') NOT NULL DEFAULT 'Estática',
    id_activo       VARCHAR(20),          -- equipo asignado (puede ser NULL)
    hostname        VARCHAR(150),
    mac_address     VARCHAR(17),
    descripcion     VARCHAR(200),
    en_uso          TINYINT(1)   NOT NULL DEFAULT 1,
    fecha_asignacion DATE,
    PRIMARY KEY (id_ip),
    UNIQUE KEY uq_ip (direccion_ip),
    CONSTRAINT fk_ip_vlan   FOREIGN KEY (id_vlan)   REFERENCES vlans   (id_vlan),
    CONSTRAINT fk_ip_equipo FOREIGN KEY (id_activo) REFERENCES equipos (id_activo)
);

CREATE INDEX idx_ip_activo ON direcciones_ip (id_activo);
CREATE INDEX idx_ip_vlan   ON direcciones_ip (id_vlan);

INSERT INTO direcciones_ip (direccion_ip,id_vlan,tipo,id_activo,hostname,mac_address,en_uso,fecha_asignacion) VALUES
    ('192.168.20.10', 3, 'Estática', 'ACT-004', 'srv-prod-01',  'AA:BB:CC:DD:EE:01', 1, '2020-06-01'),
    ('192.168.10.21', 2, 'Estática', 'ACT-002', 'ws-redes-01',  'AA:BB:CC:DD:EE:02', 1, '2022-08-10'),
    ('192.168.10.22', 2, 'DHCP',     'ACT-001', 'laptop-ana',   'AA:BB:CC:DD:EE:03', 1, '2023-03-15'),
    ('192.168.40.5',  5, 'Estática', 'ACT-007', 'prt-ti-01',    'AA:BB:CC:DD:EE:04', 1, '2022-02-14'),
    ('192.168.20.2',  3, 'Gateway',  NULL,       'sw-core-01',   'AA:BB:CC:DD:EE:05', 1, '2019-09-30');


-- ============================================================
--  MÓDULO 5 — DISPOSITIVOS MÓVILES
-- ============================================================

CREATE TABLE IF NOT EXISTS dispositivos_moviles (
    id_movil          INT          NOT NULL AUTO_INCREMENT,
    id_activo         VARCHAR(20),              -- vinculado al inventario general
    tipo              ENUM('Smartphone','Tablet','Módem USB','Otro') NOT NULL,
    marca             VARCHAR(80)  NOT NULL,
    modelo            VARCHAR(100) NOT NULL,
    imei              VARCHAR(20),
    numero_telefono   VARCHAR(20),
    operadora         VARCHAR(60),
    plan_datos        VARCHAR(100),
    capacidad_gb      SMALLINT,
    sistema_operativo VARCHAR(60),
    version_os        VARCHAR(30),
    numero_serie      VARCHAR(100),
    usuario_asignado  VARCHAR(150),
    id_area           INT,
    id_estado         INT          NOT NULL DEFAULT 1,
    fecha_compra      DATE,
    garantia_hasta    DATE,
    id_proveedor      INT,
    costo             DECIMAL(10,2),
    costo_mensual_plan DECIMAL(8,2),
    mdm_inscrito      TINYINT(1)  DEFAULT 0,    -- ¿está en MDM?
    observaciones     TEXT,
    creado_en         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
                                   ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_movil),
    UNIQUE KEY uq_imei (imei),
    CONSTRAINT fk_mov_area      FOREIGN KEY (id_area)      REFERENCES areas         (id_area),
    CONSTRAINT fk_mov_estado    FOREIGN KEY (id_estado)    REFERENCES estados_equipo(id_estado),
    CONSTRAINT fk_mov_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedores   (id_proveedor)
);

INSERT INTO dispositivos_moviles (tipo,marca,modelo,imei,numero_telefono,operadora,plan_datos,sistema_operativo,usuario_asignado,id_area,id_estado,fecha_compra,garantia_hasta,id_proveedor,costo,costo_mensual_plan,mdm_inscrito) VALUES
    ('Smartphone','Apple','iPhone 14','356789012345678','55-1000-0001','Telcel','Plan 30GB Empresarial','iOS 17','Ana García',1,1,'2023-01-10','2025-01-10',10,22000.00,650.00,1),
    ('Smartphone','Samsung','Galaxy S23','356789012345679','55-1000-0002','Telcel','Plan 20GB Empresarial','Android 14','Carlos López',2,1,'2023-03-20','2025-03-20',10,18500.00,550.00,1),
    ('Tablet','Apple','iPad Pro 11"','356789012345680',NULL,NULL,'WiFi Only','iPadOS 17','Luis Hernández',5,1,'2022-09-15','2024-09-15',5,28000.00,NULL,1);


-- ============================================================
--  MÓDULO 6 — CONSUMIBLES Y STOCK
-- ============================================================

CREATE TABLE IF NOT EXISTS categorias_consumible (
    id_categoria  INT         NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(80) NOT NULL,
    PRIMARY KEY (id_categoria)
);

INSERT INTO categorias_consumible (nombre) VALUES
    ('Tóner / Cartucho'),('Cable de Red'),('Cable HDMI/VGA/DP'),
    ('Memoria RAM'),('Disco Duro / SSD'),('Batería'),
    ('Teclado / Mouse'),('Adaptador / Hub'),('Papel'),
    ('Cinta / Etiqueta'),('Limpieza'),('Otro');


CREATE TABLE IF NOT EXISTS consumibles (
    id_consumible    INT           NOT NULL AUTO_INCREMENT,
    id_categoria     INT           NOT NULL,
    nombre           VARCHAR(150)  NOT NULL,
    descripcion      VARCHAR(300),
    marca            VARCHAR(80),
    modelo_compatible VARCHAR(200),
    numero_parte     VARCHAR(80),
    unidad           VARCHAR(30)   DEFAULT 'pieza',
    stock_actual     INT           NOT NULL DEFAULT 0,
    stock_minimo     INT           NOT NULL DEFAULT 2,   -- nivel de alerta
    stock_maximo     INT           DEFAULT 20,
    ubicacion_almacen VARCHAR(100),
    id_proveedor     INT,
    costo_unitario   DECIMAL(10,2),
    creado_en        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                                   ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_consumible),
    CONSTRAINT fk_con_categoria FOREIGN KEY (id_categoria) REFERENCES categorias_consumible(id_categoria),
    CONSTRAINT fk_con_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor)
);

INSERT INTO consumibles (id_categoria,nombre,marca,modelo_compatible,numero_parte,stock_actual,stock_minimo,stock_maximo,ubicacion_almacen,id_proveedor,costo_unitario) VALUES
    (1,'Tóner HP 58A Negro',     'HP','LaserJet M404dn','CF258A',        4, 2, 10,'Almacén TI - Estante A1',6,  780.00),
    (2,'Cable UTP Cat6 1m',      'Belden','Genérico',   'CAT6-1M',       30, 5, 50,'Almacén TI - Estante B2',2, 45.00),
    (3,'Cable HDMI 1.8m',        'Genérico','Genérico', 'HDMI-1.8',      15, 3, 20,'Almacén TI - Estante B3',2, 85.00),
    (7,'Mouse USB Óptico',       'Logitech','M90',      '910-001793',     6, 2, 15,'Almacén TI - Estante C1',2,180.00),
    (7,'Teclado USB Español',    'Logitech','K120',     '920-002567',     4, 2, 10,'Almacén TI - Estante C1',2,220.00),
    (4,'Memoria DDR4 8GB 3200',  'Kingston','Genérico', 'KVR32N22S8/8',  2, 1,  5,'Almacén TI - Estante D1',2,350.00),
    (5,'SSD 256GB SATA',         'Kingston','A400',     'SA400S37/256G',  3, 1,  5,'Almacén TI - Estante D2',2,580.00);


CREATE TABLE IF NOT EXISTS movimientos_stock (
    id_movimiento   INT          NOT NULL AUTO_INCREMENT,
    id_consumible   INT          NOT NULL,
    tipo_movimiento ENUM('Entrada','Salida','Ajuste','Devolución') NOT NULL,
    cantidad        INT          NOT NULL,
    stock_anterior  INT          NOT NULL,
    stock_nuevo     INT          NOT NULL,
    id_activo       VARCHAR(20),             -- equipo para el que se usó (si aplica)
    id_area         INT,
    motivo          VARCHAR(200),
    numero_factura  VARCHAR(60),
    responsable     VARCHAR(150),
    fecha           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_movimiento),
    CONSTRAINT fk_mov_consumible FOREIGN KEY (id_consumible) REFERENCES consumibles (id_consumible),
    CONSTRAINT fk_mov_area2      FOREIGN KEY (id_area)       REFERENCES areas       (id_area),
    CONSTRAINT fk_mov_equipo2    FOREIGN KEY (id_activo)     REFERENCES equipos     (id_activo)
);


-- ============================================================
--  MÓDULO 7 — RACK / DATA CENTER
-- ============================================================

CREATE TABLE IF NOT EXISTS ubicaciones_dc (
    id_ubicacion   INT          NOT NULL AUTO_INCREMENT,
    nombre         VARCHAR(100) NOT NULL,   -- "Data Center Piso 1", "Cuarto de Servidores"
    direccion      VARCHAR(200),
    responsable    VARCHAR(150),
    PRIMARY KEY (id_ubicacion)
);

INSERT INTO ubicaciones_dc (nombre, responsable) VALUES
    ('Data Center Principal', 'Gerente de Infraestructura'),
    ('Cuarto de Cableado - Piso 1', 'Técnico de Redes'),
    ('Cuarto de Cableado - Piso 2', 'Técnico de Redes');


CREATE TABLE IF NOT EXISTS racks (
    id_rack       INT          NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(80)  NOT NULL,
    id_ubicacion  INT          NOT NULL,
    unidades_u    TINYINT      NOT NULL DEFAULT 42,   -- capacidad del rack en U
    marca         VARCHAR(80),
    modelo        VARCHAR(100),
    numero_serie  VARCHAR(100),
    tipo          ENUM('Abierto','Cerrado','Pared') DEFAULT 'Cerrado',
    consumo_watts INT,
    notas         TEXT,
    PRIMARY KEY (id_rack),
    CONSTRAINT fk_rack_ubicacion FOREIGN KEY (id_ubicacion) REFERENCES ubicaciones_dc(id_ubicacion)
);

INSERT INTO racks (nombre, id_ubicacion, unidades_u, marca, modelo) VALUES
    ('RACK-01', 1, 42, 'APC', 'NetShelter SX 42U'),
    ('RACK-02', 1, 24, 'APC', 'NetShelter SX 24U'),
    ('RACK-03', 2, 12, 'Genérico', 'Rack Pared 12U');


-- Relacionar equipo con posición en rack (FK en tabla equipos apunta aquí)
ALTER TABLE equipos ADD CONSTRAINT fk_eq_rack FOREIGN KEY (id_rack) REFERENCES racks(id_rack);

-- Actualizar equipos en rack
UPDATE equipos SET id_rack=1, unidad_rack=10 WHERE id_activo='ACT-004';
UPDATE equipos SET id_rack=1, unidad_rack=20 WHERE id_activo='ACT-008';


-- ============================================================
--  MÓDULO 8 — COPIAS DE SEGURIDAD
-- ============================================================

CREATE TABLE IF NOT EXISTS politicas_backup (
    id_politica   INT          NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(100) NOT NULL,
    descripcion   TEXT,
    frecuencia    ENUM('Horario','Diario','Semanal','Mensual','Manual') NOT NULL,
    hora_ejecucion TIME,
    retencion_dias SMALLINT    NOT NULL DEFAULT 30,
    tipo_backup   ENUM('Completo','Incremental','Diferencial','Espejo') NOT NULL,
    destino       ENUM('Local','NAS','Nube','Cinta','Offsite') NOT NULL,
    ruta_destino  VARCHAR(300),
    responsable   VARCHAR(150),
    activa        TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id_politica)
);

INSERT INTO politicas_backup (nombre,frecuencia,hora_ejecucion,retencion_dias,tipo_backup,destino,ruta_destino,responsable) VALUES
    ('Backup Diario Servidores',  'Diario',   '23:00:00', 30,  'Incremental', 'NAS',   '\\\\nas01\\backups\\servidores', 'Admin Infraestructura'),
    ('Backup Semanal Completo',   'Semanal',  '01:00:00', 90,  'Completo',    'Nube',  'Azure Blob - container: bkp-ti', 'Admin Infraestructura'),
    ('Backup BD Producción',      'Diario',   '22:00:00', 60,  'Completo',    'NAS',   '\\\\nas01\\backups\\bases',      'DBA'),
    ('Backup Mensual Offsite',    'Mensual',  '03:00:00', 365, 'Completo',    'Offsite','Bóveda externa proveedor',      'Gerente TI');


CREATE TABLE IF NOT EXISTS registros_backup (
    id_backup       INT           NOT NULL AUTO_INCREMENT,
    id_politica     INT           NOT NULL,
    id_activo       VARCHAR(20),
    fecha_inicio    DATETIME      NOT NULL,
    fecha_fin       DATETIME,
    resultado       ENUM('Exitoso','Fallido','Incompleto','En Proceso') NOT NULL DEFAULT 'En Proceso',
    tamano_gb       DECIMAL(10,3),
    duracion_min    SMALLINT,
    mensaje_error   TEXT,
    verificado      TINYINT(1)    DEFAULT 0,
    fecha_verificacion DATETIME,
    ejecutado_por   VARCHAR(100),
    PRIMARY KEY (id_backup),
    CONSTRAINT fk_bkp_politica FOREIGN KEY (id_politica) REFERENCES politicas_backup(id_politica),
    CONSTRAINT fk_bkp_equipo   FOREIGN KEY (id_activo)   REFERENCES equipos(id_activo)
);

INSERT INTO registros_backup (id_politica,id_activo,fecha_inicio,fecha_fin,resultado,tamano_gb,duracion_min,verificado) VALUES
    (1,'ACT-004','2026-03-08 23:00:00','2026-03-08 23:47:00','Exitoso', 12.450, 47, 1),
    (2,'ACT-004','2026-03-02 01:00:00','2026-03-02 03:12:00','Exitoso', 85.200,132, 1),
    (3,'ACT-004','2026-03-08 22:00:00','2026-03-08 22:18:00','Exitoso',  4.800, 18, 1),
    (1,'ACT-004','2026-03-07 23:00:00','2026-03-07 23:00:05','Fallido',  NULL,   0, 0);


-- ============================================================
--  MÓDULO 9 — CUENTAS Y ACCESOS
-- ============================================================

CREATE TABLE IF NOT EXISTS sistemas (
    id_sistema   INT          NOT NULL AUTO_INCREMENT,
    nombre       VARCHAR(100) NOT NULL,
    tipo         ENUM('Active Directory','ERP','CRM','Correo','VPN','Base de Datos',
                      'Servidor Web','Nube','Otro') NOT NULL,
    url          VARCHAR(200),
    responsable  VARCHAR(150),
    descripcion  VARCHAR(300),
    PRIMARY KEY (id_sistema)
);

INSERT INTO sistemas (nombre, tipo, url) VALUES
    ('Active Directory Corp',    'Active Directory', 'ldap://dc01.empresa.local'),
    ('Microsoft 365',            'Correo',           'https://outlook.office365.com'),
    ('VPN Corporativa',          'VPN',              'vpn.empresa.com'),
    ('ERP SAP',                  'ERP',              'https://sap.empresa.com'),
    ('Azure Portal',             'Nube',             'https://portal.azure.com'),
    ('GitHub Enterprise',        'Otro',             'https://github.empresa.com');


CREATE TABLE IF NOT EXISTS cuentas_acceso (
    id_cuenta       INT          NOT NULL AUTO_INCREMENT,
    id_sistema      INT          NOT NULL,
    usuario         VARCHAR(150) NOT NULL,
    id_area         INT,
    id_activo       VARCHAR(20),
    tipo_cuenta     ENUM('Usuario','Administrador','Servicio','Temporal','Compartida') NOT NULL DEFAULT 'Usuario',
    nivel_acceso    ENUM('Lectura','Lectura-Escritura','Administrador','Total') NOT NULL DEFAULT 'Lectura',
    email_corporativo VARCHAR(150),
    fecha_creacion  DATE         NOT NULL,
    fecha_vencimiento DATE,
    activa          TINYINT(1)   NOT NULL DEFAULT 1,
    mfa_habilitado  TINYINT(1)   DEFAULT 0,
    ultimo_acceso   DATETIME,
    notas           TEXT,
    creado_en       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_cuenta),
    CONSTRAINT fk_acc_sistema FOREIGN KEY (id_sistema) REFERENCES sistemas (id_sistema),
    CONSTRAINT fk_acc_area    FOREIGN KEY (id_area)    REFERENCES areas    (id_area),
    CONSTRAINT fk_acc_equipo  FOREIGN KEY (id_activo)  REFERENCES equipos  (id_activo)
);

INSERT INTO cuentas_acceso (id_sistema,usuario,id_area,tipo_cuenta,nivel_acceso,email_corporativo,fecha_creacion,activa,mfa_habilitado) VALUES
    (1,'ana.garcia',    1,'Usuario',       'Lectura-Escritura','ana.garcia@empresa.com',   '2023-03-15',1,1),
    (1,'carlos.lopez',  2,'Administrador', 'Administrador',    'carlos.lopez@empresa.com',  '2022-08-10',1,1),
    (1,'maria.torres',  4,'Usuario',       'Lectura',          'maria.torres@empresa.com',  '2021-11-20',1,0),
    (3,'vpn-ana',       1,'Usuario',       'Lectura-Escritura', NULL,                       '2023-04-01',1,1),
    (1,'svc-backup',    3,'Servicio',      'Administrador',     NULL,                       '2020-01-01',1,0);


-- ============================================================
--  MÓDULO 10 — PRÉSTAMOS TEMPORALES
-- ============================================================

CREATE TABLE IF NOT EXISTS prestamos (
    id_prestamo     INT          NOT NULL AUTO_INCREMENT,
    folio           VARCHAR(20)  NOT NULL,
    id_activo       VARCHAR(20)  NOT NULL,
    solicitante     VARCHAR(150) NOT NULL,
    id_area         INT,
    fecha_prestamo  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_devolucion_esperada DATE NOT NULL,
    fecha_devolucion_real DATE,
    entregado_por   VARCHAR(150),
    recibido_por    VARCHAR(150),
    condicion_salida   ENUM('Excelente','Buena','Regular','Dañada') DEFAULT 'Buena',
    condicion_retorno  ENUM('Excelente','Buena','Regular','Dañada'),
    estatus         ENUM('Activo','Devuelto','Vencido','Cancelado') NOT NULL DEFAULT 'Activo',
    proposito       VARCHAR(300),
    observaciones   TEXT,
    PRIMARY KEY (id_prestamo),
    UNIQUE KEY uq_folio_prestamo (folio),
    CONSTRAINT fk_prest_equipo FOREIGN KEY (id_activo) REFERENCES equipos(id_activo),
    CONSTRAINT fk_prest_area   FOREIGN KEY (id_area)   REFERENCES areas  (id_area)
);

INSERT INTO prestamos (folio,id_activo,solicitante,id_area,fecha_prestamo,fecha_devolucion_esperada,entregado_por,condicion_salida,estatus,proposito) VALUES
    ('PREST-001','ACT-006','Roberto Díaz',9,'2026-02-20 10:00:00','2026-03-05','Ana García','Buena','Vencido','Capacitación externa - CRM'),
    ('PREST-002','ACT-003','Equipo Proyectos',5,'2026-03-01 09:00:00','2026-03-15','Carlos López','Excelente','Activo','Proyecto migración sistema');


-- ============================================================
--  MÓDULO 11 — INCIDENTES / TICKETS
-- ============================================================

CREATE TABLE IF NOT EXISTS categorias_ticket (
    id_categoria  INT         NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(80) NOT NULL,
    PRIMARY KEY (id_categoria)
);

INSERT INTO categorias_ticket (nombre) VALUES
    ('Hardware'),('Software'),('Red / Conectividad'),('Accesos / Permisos'),
    ('Impresora'),('Correo'),('VPN'),('Seguridad'),('Respaldo'),('Solicitud de Equipo'),('Otro');


CREATE TABLE IF NOT EXISTS tickets (
    id_ticket       INT          NOT NULL AUTO_INCREMENT,
    folio           VARCHAR(20)  NOT NULL,
    titulo          VARCHAR(200) NOT NULL,
    descripcion     TEXT         NOT NULL,
    id_categoria    INT          NOT NULL,
    prioridad       ENUM('Crítica','Alta','Media','Baja') NOT NULL DEFAULT 'Media',
    estatus         ENUM('Nuevo','Asignado','En Proceso','Resuelto','Cerrado','Cancelado') NOT NULL DEFAULT 'Nuevo',
    solicitante     VARCHAR(150) NOT NULL,
    id_area         INT,
    id_activo       VARCHAR(20),             -- equipo relacionado (si aplica)
    tecnico_asignado VARCHAR(150),
    fecha_apertura  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_asignacion DATETIME,
    fecha_resolucion DATETIME,
    fecha_cierre    DATETIME,
    sla_horas       TINYINT,                 -- horas de SLA según prioridad
    tiempo_resolucion_min INT,               -- minutos reales de resolución
    solucion        TEXT,
    satisfaccion    TINYINT      CHECK (satisfaccion BETWEEN 1 AND 5),
    PRIMARY KEY (id_ticket),
    UNIQUE KEY uq_folio_ticket (folio),
    CONSTRAINT fk_tkt_categoria FOREIGN KEY (id_categoria) REFERENCES categorias_ticket(id_categoria),
    CONSTRAINT fk_tkt_area      FOREIGN KEY (id_area)      REFERENCES areas            (id_area),
    CONSTRAINT fk_tkt_equipo    FOREIGN KEY (id_activo)    REFERENCES equipos          (id_activo)
);

CREATE INDEX idx_tkt_estatus  ON tickets (estatus);
CREATE INDEX idx_tkt_prioridad ON tickets (prioridad);
CREATE INDEX idx_tkt_tecnico  ON tickets (tecnico_asignado);

INSERT INTO tickets (folio,titulo,descripcion,id_categoria,prioridad,estatus,solicitante,id_area,id_activo,tecnico_asignado,fecha_apertura,sla_horas) VALUES
    ('TKT-0001','Pantalla no enciende en laptop','El equipo ACT-009 presentó falla en pantalla, no muestra imagen al encender',1,'Alta','En Proceso','Pedro Ramírez',4,'ACT-009','Carlos López','2024-12-10 09:30:00',8),
    ('TKT-0002','Sin acceso a VPN','No puedo conectarme a la VPN desde casa, error de autenticación',7,'Media','Resuelto','Ana García',1,NULL,'María Torres','2026-03-01 08:00:00',4),
    ('TKT-0003','Solicitud de nueva laptop','Nueva contratación requiere equipo de cómputo para el área de ventas',10,'Baja','Nuevo','RRHH',10,NULL,NULL,'2026-03-08 11:00:00',72);


CREATE TABLE IF NOT EXISTS comentarios_ticket (
    id_comentario  INT          NOT NULL AUTO_INCREMENT,
    id_ticket      INT          NOT NULL,
    autor          VARCHAR(150) NOT NULL,
    comentario     TEXT         NOT NULL,
    tipo           ENUM('Diagnóstico','Acción','Solución','Seguimiento','Interno') DEFAULT 'Seguimiento',
    fecha          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_comentario),
    CONSTRAINT fk_com_ticket FOREIGN KEY (id_ticket) REFERENCES tickets(id_ticket)
);


-- ============================================================
--  MÓDULO 12 — MANTENIMIENTOS
-- ============================================================

CREATE TABLE IF NOT EXISTS mantenimientos (
    id_mantenimiento INT           NOT NULL AUTO_INCREMENT,
    folio            VARCHAR(20)   NOT NULL,
    id_activo        VARCHAR(20)   NOT NULL,
    tipo             ENUM('Preventivo','Correctivo','Actualización','Limpieza','Garantía','Predictivo') NOT NULL,
    fecha_inicio     DATE          NOT NULL,
    fecha_fin        DATE,
    tecnico          VARCHAR(150),
    proveedor_servicio VARCHAR(150),
    descripcion      TEXT,
    acciones_realizadas TEXT,
    refacciones_usadas VARCHAR(300),
    costo            DECIMAL(10,2) DEFAULT 0,
    numero_orden_servicio VARCHAR(60),
    estatus          ENUM('Pendiente','En Proceso','Completado','Cancelado') NOT NULL DEFAULT 'Pendiente',
    proximo_mant     DATE,
    creado_en        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_mantenimiento),
    UNIQUE KEY uq_folio_mant (folio),
    CONSTRAINT fk_mant_activo FOREIGN KEY (id_activo) REFERENCES equipos(id_activo)
);

INSERT INTO mantenimientos (folio,id_activo,tipo,fecha_inicio,fecha_fin,tecnico,descripcion,costo,estatus,proximo_mant) VALUES
    ('M-001','ACT-009','Correctivo','2024-12-10',NULL,'Carlos López','Diagnóstico pantalla dañada, cotización enviada',800.00,'En Proceso','2025-03-10'),
    ('M-002','ACT-004','Preventivo','2024-11-15','2024-11-15','Proveedor Dell','Limpieza, actualización firmware, revisión discos',2500.00,'Completado','2025-05-15'),
    ('M-003','ACT-007','Preventivo','2025-01-20','2025-01-20','Ana García','Limpieza interna y cambio de drum kit',450.00,'Completado','2025-07-20');


-- ============================================================
--  MÓDULO 13 — HISTORIAL DE ASIGNACIONES
-- ============================================================

CREATE TABLE IF NOT EXISTS historial_asignaciones (
    id_historial     INT          NOT NULL AUTO_INCREMENT,
    id_activo        VARCHAR(20)  NOT NULL,
    usuario_anterior VARCHAR(150),
    usuario_nuevo    VARCHAR(150),
    area_anterior    INT,
    area_nueva       INT,
    fecha_cambio     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    motivo           VARCHAR(300),
    registrado_por   VARCHAR(150),
    PRIMARY KEY (id_historial),
    CONSTRAINT fk_hist_activo   FOREIGN KEY (id_activo)     REFERENCES equipos(id_activo),
    CONSTRAINT fk_hist_area_ant FOREIGN KEY (area_anterior) REFERENCES areas  (id_area),
    CONSTRAINT fk_hist_area_new FOREIGN KEY (area_nueva)    REFERENCES areas  (id_area)
);


-- ============================================================
--  MÓDULO 14 — VISTAS ÚTILES
-- ============================================================

-- Inventario completo con todos los joins
CREATE OR REPLACE VIEW v_inventario_completo AS
SELECT
    e.id_activo, t.nombre AS tipo_equipo, e.marca, e.modelo, e.numero_serie,
    e.procesador, e.ram_gb, e.almacenamiento, e.sistema_operativo,
    e.usuario_asignado, a.nombre AS area, e.ubicacion_fisica,
    r.nombre AS rack, e.unidad_rack,
    s.nombre AS estado, e.fecha_compra, e.garantia_hasta,
    DATEDIFF(e.garantia_hasta, CURDATE()) AS dias_garantia_restantes,
    p.nombre AS proveedor, e.costo, e.observaciones
FROM equipos e
JOIN tipos_equipo   t ON e.id_tipo       = t.id_tipo
JOIN estados_equipo s ON e.id_estado     = s.id_estado
LEFT JOIN areas       a ON e.id_area     = a.id_area
LEFT JOIN proveedores p ON e.id_proveedor = p.id_proveedor
LEFT JOIN racks       r ON e.id_rack     = r.id_rack;


-- Equipos con garantía por vencer (próximos 90 días)
CREATE OR REPLACE VIEW v_garantias_por_vencer AS
SELECT
    e.id_activo, t.nombre AS tipo_equipo, e.marca, e.modelo,
    e.usuario_asignado, a.nombre AS area, e.garantia_hasta,
    DATEDIFF(e.garantia_hasta, CURDATE()) AS dias_restantes,
    p.nombre AS proveedor, p.telefono
FROM equipos e
JOIN tipos_equipo   t ON e.id_tipo       = t.id_tipo
LEFT JOIN areas     a ON e.id_area       = a.id_area
LEFT JOIN proveedores p ON e.id_proveedor = p.id_proveedor
WHERE e.garantia_hasta BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY)
ORDER BY e.garantia_hasta;


-- Licencias próximas a vencer o agotadas
CREATE OR REPLACE VIEW v_licencias_alerta AS
SELECT
    sw.nombre AS software, sw.fabricante, l.tipo_licencia,
    l.cantidad_total, l.cantidad_usada,
    (l.cantidad_total - l.cantidad_usada) AS disponibles,
    l.fecha_vencimiento,
    DATEDIFF(l.fecha_vencimiento, CURDATE()) AS dias_para_vencer,
    l.costo_total, p.nombre AS proveedor
FROM licencias l
JOIN software     sw ON l.id_software   = sw.id_software
LEFT JOIN proveedores p ON l.id_proveedor = p.id_proveedor
WHERE l.fecha_vencimiento <= DATE_ADD(CURDATE(), INTERVAL 90 DAY)
   OR l.cantidad_usada >= l.cantidad_total
ORDER BY l.fecha_vencimiento;


-- Consumibles bajo stock mínimo
CREATE OR REPLACE VIEW v_consumibles_bajo_stock AS
SELECT
    cc.nombre AS categoria, c.nombre, c.marca, c.numero_parte,
    c.stock_actual, c.stock_minimo, c.stock_maximo,
    (c.stock_minimo - c.stock_actual) AS unidades_faltantes,
    c.ubicacion_almacen, p.nombre AS proveedor, c.costo_unitario
FROM consumibles c
JOIN categorias_consumible cc ON c.id_categoria = cc.id_categoria
LEFT JOIN proveedores       p ON c.id_proveedor = p.id_proveedor
WHERE c.stock_actual <= c.stock_minimo
ORDER BY unidades_faltantes DESC;


-- Tickets abiertos por técnico y prioridad
CREATE OR REPLACE VIEW v_tickets_abiertos AS
SELECT
    t.folio, t.titulo, ct.nombre AS categoria,
    t.prioridad, t.estatus, t.solicitante,
    a.nombre AS area, t.id_activo,
    t.tecnico_asignado, t.fecha_apertura,
    TIMESTAMPDIFF(HOUR, t.fecha_apertura, NOW()) AS horas_abierto,
    t.sla_horas,
    CASE WHEN TIMESTAMPDIFF(HOUR, t.fecha_apertura, NOW()) > t.sla_horas
         THEN 'SLA VENCIDO' ELSE 'En tiempo' END AS cumplimiento_sla
FROM tickets t
JOIN categorias_ticket ct ON t.id_categoria = ct.id_categoria
LEFT JOIN areas         a  ON t.id_area      = a.id_area
WHERE t.estatus NOT IN ('Resuelto','Cerrado','Cancelado')
ORDER BY FIELD(t.prioridad,'Crítica','Alta','Media','Baja'), t.fecha_apertura;


-- Resumen ejecutivo de inventario
CREATE OR REPLACE VIEW v_resumen_general AS
SELECT
    t.nombre AS tipo_equipo,
    COUNT(*) AS total,
    SUM(CASE WHEN s.nombre='Activo'        THEN 1 ELSE 0 END) AS activos,
    SUM(CASE WHEN s.nombre='En Reparación' THEN 1 ELSE 0 END) AS en_reparacion,
    SUM(CASE WHEN s.nombre='Disponible'    THEN 1 ELSE 0 END) AS disponibles,
    SUM(CASE WHEN s.nombre='Dado de Baja'  THEN 1 ELSE 0 END) AS bajas,
    COALESCE(SUM(e.costo), 0) AS inversion_total
FROM equipos e
JOIN tipos_equipo   t ON e.id_tipo   = t.id_tipo
JOIN estados_equipo s ON e.id_estado = s.id_estado
GROUP BY t.id_tipo, t.nombre ORDER BY total DESC;


-- Préstamos activos o vencidos
CREATE OR REPLACE VIEW v_prestamos_activos AS
SELECT
    pr.folio, pr.id_activo, t.nombre AS tipo_equipo,
    e.marca, e.modelo, pr.solicitante, a.nombre AS area,
    pr.fecha_prestamo, pr.fecha_devolucion_esperada,
    DATEDIFF(CURDATE(), pr.fecha_devolucion_esperada) AS dias_vencido,
    pr.estatus, pr.condicion_salida
FROM prestamos pr
JOIN equipos      e ON pr.id_activo = e.id_activo
JOIN tipos_equipo t ON e.id_tipo    = t.id_tipo
LEFT JOIN areas   a ON pr.id_area   = a.id_area
WHERE pr.estatus IN ('Activo','Vencido')
ORDER BY pr.fecha_devolucion_esperada;


-- Historial de backups fallidos recientes
CREATE OR REPLACE VIEW v_backups_fallidos AS
SELECT
    pb.nombre AS politica, rb.id_activo, rb.fecha_inicio,
    rb.resultado, rb.mensaje_error, rb.ejecutado_por
FROM registros_backup rb
JOIN politicas_backup pb ON rb.id_politica = pb.id_politica
WHERE rb.resultado IN ('Fallido','Incompleto')
  AND rb.fecha_inicio >= DATE_SUB(NOW(), INTERVAL 30 DAY)
ORDER BY rb.fecha_inicio DESC;


-- ============================================================
--  CONSULTAS DE REFERENCIA RÁPIDA
-- ============================================================

-- Ver todo el inventario:
-- SELECT * FROM v_inventario_completo;

-- Equipos activos por área:
-- SELECT * FROM v_inventario_completo WHERE estado = 'Activo' ORDER BY area;

-- Garantías por vencer:
-- SELECT * FROM v_garantias_por_vencer;

-- Licencias en alerta:
-- SELECT * FROM v_licencias_alerta;

-- Consumibles con bajo stock:
-- SELECT * FROM v_consumibles_bajo_stock;

-- Tickets abiertos (con SLA):
-- SELECT * FROM v_tickets_abiertos;

-- Préstamos activos o vencidos:
-- SELECT * FROM v_prestamos_activos;

-- Backups fallidos este mes:
-- SELECT * FROM v_backups_fallidos;

-- Inversión total por tipo de equipo:
-- SELECT * FROM v_resumen_general;

-- Cuentas sin MFA habilitado:
-- SELECT usuario, email_corporativo, s.nombre AS sistema
-- FROM cuentas_acceso ca JOIN sistemas s ON ca.id_sistema = s.id_sistema
-- WHERE mfa_habilitado = 0 AND activa = 1;

-- IPs disponibles en una VLAN:
-- SELECT direccion_ip FROM direcciones_ip WHERE id_vlan = 2 AND en_uso = 0;

-- ============================================================
--  FIN DEL SCRIPT — inventario_ti_completo.sql
-- ============================================================
