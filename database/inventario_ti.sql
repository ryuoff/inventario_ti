-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-03-2026 a las 15:54:53
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `inventario_ti`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas`
--

CREATE TABLE `areas` (
  `id_area` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `responsable` varchar(150) DEFAULT NULL,
  `extension` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `areas`
--

INSERT INTO `areas` (`id_area`, `nombre`, `responsable`, `extension`) VALUES
(1, 'Soporte TI', 'Jefe de Soporte', NULL),
(2, 'Redes', 'Administrador de Red', NULL),
(3, 'Infraestructura', 'Gerente de Infraestructura', NULL),
(4, 'Helpdesk', 'Coordinador Helpdesk', NULL),
(5, 'Desarrollo', 'Líder de Desarrollo', NULL),
(6, 'Seguridad TI', 'Oficial de Seguridad', NULL),
(7, 'Dirección TI', 'Director de TI', NULL),
(8, 'Administración', NULL, NULL),
(9, 'Ventas', NULL, NULL),
(10, 'RRHH', NULL, NULL),
(11, 'Finanzas', NULL, NULL),
(12, 'Operaciones', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria_general`
--

CREATE TABLE `auditoria_general` (
  `id` bigint(20) NOT NULL,
  `tabla` varchar(80) NOT NULL,
  `operacion` enum('INSERT','UPDATE','DELETE') NOT NULL,
  `id_registro` varchar(100) NOT NULL,
  `campo_modificado` varchar(80) DEFAULT NULL,
  `valor_anterior` text DEFAULT NULL,
  `valor_nuevo` text DEFAULT NULL,
  `usuario_sistema` varchar(150) DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `aplicacion` varchar(100) DEFAULT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Log central de auditoría — no modificar manualmente' ROW_FORMAT=COMPRESSED;

--
-- Volcado de datos para la tabla `auditoria_general`
--

INSERT INTO `auditoria_general` (`id`, `tabla`, `operacion`, `id_registro`, `campo_modificado`, `valor_anterior`, `valor_nuevo`, `usuario_sistema`, `ip_origen`, `aplicacion`, `fecha_cambio`) VALUES
(1, 'usuarios', 'INSERT', 'admin', 'sesion', NULL, 'Inicio de sesión', 'Administrador TI', '::1', 'InventarioTI', '2026-03-11 10:51:20'),
(2, 'usuarios', 'INSERT', 'admin', 'sesion', NULL, 'Inicio de sesión', 'Administrador TI', '::1', 'InventarioTI', '2026-03-11 14:10:53'),
(3, 'usuarios', 'UPDATE', 'admin', 'login_fallido', 'intento_fallido', 'Contraseña incorrecta', 'admin', '::1', 'InventarioTI', '2026-03-13 14:32:35'),
(4, 'usuarios', 'INSERT', 'admin', 'sesion', NULL, 'Inicio de sesión', 'Administrador TI', '::1', 'InventarioTI', '2026-03-13 14:32:37'),
(5, 'usuarios', 'UPDATE', 'admin', 'login_fallido', 'intento_fallido', 'Contraseña incorrecta', 'admin', '::1', 'InventarioTI', '2026-03-13 16:09:26'),
(6, 'usuarios', 'INSERT', 'admin', 'sesion', NULL, 'Inicio de sesión', 'Administrador TI', '::1', 'InventarioTI', '2026-03-13 16:09:29'),
(7, 'usuarios', 'INSERT', 'admin', 'sesion', NULL, 'Inicio de sesión', 'Administrador TI', '::1', 'InventarioTI', '2026-03-14 08:12:35'),
(8, 'tickets', 'UPDATE', '4', 'estatus', 'Resuelto', 'Estatus actualizado', 'Administrador TI', '::1', 'InventarioTI', '2026-03-14 09:20:36'),
(9, 'tickets', 'UPDATE', '4', 'estatus', 'En Proceso', 'Estatus actualizado', 'Administrador TI', '::1', 'InventarioTI', '2026-03-14 09:20:40'),
(10, 'tickets', 'UPDATE', '4', 'estatus', 'Cerrado', 'Estatus actualizado', 'Administrador TI', '::1', 'InventarioTI', '2026-03-14 09:22:39'),
(11, 'usuarios', 'INSERT', 'admin', 'sesion', NULL, 'Inicio de sesión', 'Administrador TI', '::1', 'InventarioTI', '2026-03-14 09:35:38'),
(12, 'tickets', 'INSERT', 'TKT-0005', NULL, NULL, 'Ticket creado por Administrador TI', 'Administrador TI', '::1', 'InventarioTI', '2026-03-14 09:51:15'),
(13, 'tickets', 'UPDATE', '5', 'estatus', 'Resuelto', 'Estatus actualizado', 'Administrador TI', '::1', 'InventarioTI', '2026-03-14 09:51:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_consumible`
--

CREATE TABLE `categorias_consumible` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias_consumible`
--

INSERT INTO `categorias_consumible` (`id_categoria`, `nombre`) VALUES
(1, 'Tóner / Cartucho'),
(2, 'Cable de Red'),
(3, 'Cable HDMI/VGA/DP'),
(4, 'Memoria RAM'),
(5, 'Disco Duro / SSD'),
(6, 'Batería'),
(7, 'Teclado / Mouse'),
(8, 'Adaptador / Hub'),
(9, 'Papel'),
(10, 'Cinta / Etiqueta'),
(11, 'Limpieza'),
(12, 'Otro');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_ticket`
--

CREATE TABLE `categorias_ticket` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias_ticket`
--

INSERT INTO `categorias_ticket` (`id_categoria`, `nombre`) VALUES
(1, 'Hardware'),
(2, 'Software'),
(3, 'Red / Conectividad'),
(4, 'Accesos / Permisos'),
(5, 'Impresora'),
(6, 'Correo'),
(7, 'VPN'),
(8, 'Seguridad'),
(9, 'Respaldo'),
(10, 'Solicitud de Equipo'),
(11, 'Otro');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios_ticket`
--

CREATE TABLE `comentarios_ticket` (
  `id_comentario` int(11) NOT NULL,
  `id_ticket` int(11) NOT NULL,
  `autor` varchar(150) NOT NULL,
  `comentario` text NOT NULL,
  `tipo` enum('Diagnóstico','Acción','Solución','Seguimiento','Interno') DEFAULT 'Seguimiento',
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `comentarios_ticket`
--

INSERT INTO `comentarios_ticket` (`id_comentario`, `id_ticket`, `autor`, `comentario`, `tipo`, `fecha`) VALUES
(1, 1, 'Administrador TI', 'Estatus → Resuelto. ', 'Solución', '2026-03-10 12:23:14'),
(2, 1, 'Administrador TI', 'Estatus → Cerrado. ', 'Solución', '2026-03-10 12:23:38'),
(3, 4, 'Administrador TI', 'Ticket asignado a: Carlos López', 'Seguimiento', '2026-03-10 12:28:58'),
(4, 4, 'Administrador TI', 'Ticket asignado a: Carlos López', 'Seguimiento', '2026-03-14 09:20:19'),
(5, 4, 'Administrador TI', 'hola', 'Seguimiento', '2026-03-14 09:20:28'),
(6, 4, 'Administrador TI', 'Estatus → Resuelto. ', 'Solución', '2026-03-14 09:20:36'),
(7, 4, 'Administrador TI', 'Estatus → En Proceso. ', 'Solución', '2026-03-14 09:20:40'),
(8, 4, 'Administrador TI', 'Estatus → Cerrado. ', 'Solución', '2026-03-14 09:22:39'),
(9, 5, 'Administrador TI', 'Ticket asignado a: Carlos López', 'Seguimiento', '2026-03-14 09:51:23'),
(10, 5, 'Administrador TI', 'Estatus → Resuelto. ', 'Solución', '2026-03-14 09:51:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consumibles`
--

CREATE TABLE `consumibles` (
  `id_consumible` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(300) DEFAULT NULL,
  `marca` varchar(80) DEFAULT NULL,
  `modelo_compatible` varchar(200) DEFAULT NULL,
  `numero_parte` varchar(80) DEFAULT NULL,
  `unidad` varchar(30) DEFAULT 'pieza',
  `stock_actual` int(11) NOT NULL DEFAULT 0,
  `stock_minimo` int(11) NOT NULL DEFAULT 2,
  `stock_maximo` int(11) DEFAULT 20,
  `ubicacion_almacen` varchar(100) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `costo_unitario` decimal(10,2) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `consumibles`
--

INSERT INTO `consumibles` (`id_consumible`, `id_categoria`, `nombre`, `descripcion`, `marca`, `modelo_compatible`, `numero_parte`, `unidad`, `stock_actual`, `stock_minimo`, `stock_maximo`, `ubicacion_almacen`, `id_proveedor`, `costo_unitario`, `creado_en`, `actualizado_en`) VALUES
(1, 1, 'Tóner HP 58A Negro', NULL, 'HP', 'LaserJet M404dn', 'CF258A', 'pieza', 4, 2, 10, 'Almacén TI - Estante A1', 6, 780.00, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(2, 2, 'Cable UTP Cat6 1m', NULL, 'Belden', 'Genérico', 'CAT6-1M', 'pieza', 30, 5, 50, 'Almacén TI - Estante B2', 2, 45.00, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(3, 3, 'Cable HDMI 1.8m', NULL, 'Genérico', 'Genérico', 'HDMI-1.8', 'pieza', 15, 3, 20, 'Almacén TI - Estante B3', 2, 85.00, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(4, 7, 'Mouse USB Óptico', NULL, 'Logitech', 'M90', '910-001793', 'pieza', 6, 2, 15, 'Almacén TI - Estante C1', 2, 180.00, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(5, 7, 'Teclado USB Español', NULL, 'Logitech', 'K120', '920-002567', 'pieza', 4, 2, 10, 'Almacén TI - Estante C1', 2, 220.00, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(6, 4, 'Memoria DDR4 8GB 3200', NULL, 'Kingston', 'Genérico', 'KVR32N22S8/8', 'pieza', 2, 1, 5, 'Almacén TI - Estante D1', 2, 350.00, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(7, 5, 'SSD 256GB SATA', NULL, 'Kingston', 'A400', 'SA400S37/256G', 'pieza', 3, 1, 5, 'Almacén TI - Estante D2', 2, 580.00, '2026-03-09 18:05:50', '2026-03-09 18:05:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_acceso`
--

CREATE TABLE `cuentas_acceso` (
  `id_cuenta` int(11) NOT NULL,
  `id_sistema` int(11) NOT NULL,
  `usuario` varchar(150) NOT NULL,
  `id_area` int(11) DEFAULT NULL,
  `id_activo` varchar(20) DEFAULT NULL,
  `tipo_cuenta` enum('Usuario','Administrador','Servicio','Temporal','Compartida') NOT NULL DEFAULT 'Usuario',
  `nivel_acceso` enum('Lectura','Lectura-Escritura','Administrador','Total') NOT NULL DEFAULT 'Lectura',
  `email_corporativo` varchar(150) DEFAULT NULL,
  `fecha_creacion` date NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  `mfa_habilitado` tinyint(1) DEFAULT 0,
  `ultimo_acceso` datetime DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cuentas_acceso`
--

INSERT INTO `cuentas_acceso` (`id_cuenta`, `id_sistema`, `usuario`, `id_area`, `id_activo`, `tipo_cuenta`, `nivel_acceso`, `email_corporativo`, `fecha_creacion`, `fecha_vencimiento`, `activa`, `mfa_habilitado`, `ultimo_acceso`, `notas`, `creado_en`) VALUES
(1, 1, 'ana.garcia', 1, NULL, 'Usuario', 'Lectura-Escritura', 'ana.garcia@empresa.com', '2023-03-15', NULL, 1, 1, NULL, NULL, '2026-03-09 18:05:50'),
(2, 1, 'carlos.lopez', 2, NULL, 'Administrador', 'Administrador', 'carlos.lopez@empresa.com', '2022-08-10', NULL, 1, 1, NULL, NULL, '2026-03-09 18:05:50'),
(3, 1, 'maria.torres', 4, NULL, 'Usuario', 'Lectura', 'maria.torres@empresa.com', '2021-11-20', NULL, 1, 0, NULL, NULL, '2026-03-09 18:05:50'),
(4, 3, 'vpn-ana', 1, NULL, 'Usuario', 'Lectura-Escritura', NULL, '2023-04-01', NULL, 1, 1, NULL, NULL, '2026-03-09 18:05:50'),
(5, 1, 'svc-backup', 3, NULL, 'Servicio', 'Administrador', NULL, '2020-01-01', NULL, 1, 0, NULL, NULL, '2026-03-09 18:05:50'),
(6, 1, 'juan perez', 9, 'ACT-010', 'Usuario', 'Lectura-Escritura', 'jperez@alab.com.pe', '2026-03-11', NULL, 1, 1, NULL, '', '2026-03-11 10:30:40');

--
-- Disparadores `cuentas_acceso`
--
DELIMITER $$
CREATE TRIGGER `trg_cuenta_update` AFTER UPDATE ON `cuentas_acceso` FOR EACH ROW BEGIN
    IF OLD.activa <> NEW.activa THEN
        INSERT INTO hist_cuentas
            (id_cuenta, usuario, id_sistema, campo, valor_anterior, valor_nuevo, modificado_por)
        VALUES
            (NEW.id_cuenta, NEW.usuario, NEW.id_sistema, 'activa',
             IF(OLD.activa,'Activa','Inactiva'),
             IF(NEW.activa,'Activa','Inactiva'), USER());
    END IF;
    IF OLD.nivel_acceso <> NEW.nivel_acceso THEN
        INSERT INTO hist_cuentas
            (id_cuenta, usuario, id_sistema, campo, valor_anterior, valor_nuevo, modificado_por)
        VALUES
            (NEW.id_cuenta, NEW.usuario, NEW.id_sistema,
             'nivel_acceso', OLD.nivel_acceso, NEW.nivel_acceso, USER());
    END IF;
    IF OLD.mfa_habilitado <> NEW.mfa_habilitado THEN
        INSERT INTO hist_cuentas
            (id_cuenta, usuario, id_sistema, campo, valor_anterior, valor_nuevo, modificado_por)
        VALUES
            (NEW.id_cuenta, NEW.usuario, NEW.id_sistema, 'mfa_habilitado',
             IF(OLD.mfa_habilitado,'Sí','No'),
             IF(NEW.mfa_habilitado,'Sí','No'), USER());
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones_ip`
--

CREATE TABLE `direcciones_ip` (
  `id_ip` int(11) NOT NULL,
  `direccion_ip` varchar(45) NOT NULL,
  `id_vlan` int(11) DEFAULT NULL,
  `tipo` enum('Estática','DHCP','Reservada','Gateway','Servidor DNS','Servidor DHCP','Virtual IP','Otro') NOT NULL DEFAULT 'Estática',
  `id_activo` varchar(20) DEFAULT NULL,
  `hostname` varchar(150) DEFAULT NULL,
  `mac_address` varchar(17) DEFAULT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  `en_uso` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_asignacion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `direcciones_ip`
--

INSERT INTO `direcciones_ip` (`id_ip`, `direccion_ip`, `id_vlan`, `tipo`, `id_activo`, `hostname`, `mac_address`, `descripcion`, `en_uso`, `fecha_asignacion`) VALUES
(1, '192.168.20.10', 3, 'Estática', 'ACT-004', 'srv-prod-01', 'AA:BB:CC:DD:EE:01', NULL, 1, '2020-06-01'),
(2, '192.168.10.21', 2, 'Estática', 'ACT-002', 'ws-redes-01', 'AA:BB:CC:DD:EE:02', NULL, 1, '2022-08-10'),
(3, '192.168.10.22', 2, 'DHCP', 'ACT-001', 'laptop-ana', 'AA:BB:CC:DD:EE:03', NULL, 1, '2023-03-15'),
(4, '192.168.40.5', 5, 'Estática', 'ACT-007', 'prt-ti-01', 'AA:BB:CC:DD:EE:04', NULL, 1, '2022-02-14'),
(5, '192.168.20.2', 3, 'Gateway', NULL, 'sw-core-01', 'AA:BB:CC:DD:EE:05', NULL, 1, '2019-09-30');

--
-- Disparadores `direcciones_ip`
--
DELIMITER $$
CREATE TRIGGER `trg_ip_update` AFTER UPDATE ON `direcciones_ip` FOR EACH ROW BEGIN
    IF COALESCE(OLD.id_activo,'') <> COALESCE(NEW.id_activo,'') THEN
        INSERT INTO hist_ips
            (direccion_ip, id_activo_ant, id_activo_nuevo,
             id_vlan, hostname_anterior, hostname_nuevo,
             mac_anterior, mac_nueva, tipo_cambio, usuario_sistema)
        VALUES
            (NEW.direccion_ip, OLD.id_activo, NEW.id_activo,
             NEW.id_vlan, OLD.hostname, NEW.hostname,
             OLD.mac_address, NEW.mac_address,
             CASE
                 WHEN OLD.id_activo IS NULL THEN 'Asignación'
                 WHEN NEW.id_activo IS NULL THEN 'Liberación'
                 ELSE 'Reasignación'
             END,
             USER());
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dispositivos_moviles`
--

CREATE TABLE `dispositivos_moviles` (
  `id_movil` int(11) NOT NULL,
  `id_activo` varchar(20) DEFAULT NULL,
  `tipo` enum('Smartphone','Tablet','Módem USB','Otro') NOT NULL,
  `marca` varchar(80) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `imei` varchar(20) DEFAULT NULL,
  `numero_telefono` varchar(20) DEFAULT NULL,
  `operadora` varchar(60) DEFAULT NULL,
  `plan_datos` varchar(100) DEFAULT NULL,
  `capacidad_gb` smallint(6) DEFAULT NULL,
  `sistema_operativo` varchar(60) DEFAULT NULL,
  `version_os` varchar(30) DEFAULT NULL,
  `numero_serie` varchar(100) DEFAULT NULL,
  `usuario_asignado` varchar(150) DEFAULT NULL,
  `id_area` int(11) DEFAULT NULL,
  `id_estado` int(11) NOT NULL DEFAULT 1,
  `fecha_compra` date DEFAULT NULL,
  `garantia_hasta` date DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `costo` decimal(10,2) DEFAULT NULL,
  `costo_mensual_plan` decimal(8,2) DEFAULT NULL,
  `mdm_inscrito` tinyint(1) DEFAULT 0,
  `observaciones` text DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `dispositivos_moviles`
--

INSERT INTO `dispositivos_moviles` (`id_movil`, `id_activo`, `tipo`, `marca`, `modelo`, `imei`, `numero_telefono`, `operadora`, `plan_datos`, `capacidad_gb`, `sistema_operativo`, `version_os`, `numero_serie`, `usuario_asignado`, `id_area`, `id_estado`, `fecha_compra`, `garantia_hasta`, `id_proveedor`, `costo`, `costo_mensual_plan`, `mdm_inscrito`, `observaciones`, `creado_en`, `actualizado_en`) VALUES
(1, NULL, 'Smartphone', 'Apple', 'iPhone 14', '356789012345678', '55-1000-0001', 'Telcel', 'Plan 30GB Empresarial', NULL, 'iOS 17', NULL, NULL, 'Ana García', 1, 1, '2023-01-10', '2025-01-10', 10, 22000.00, 650.00, 1, NULL, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(2, NULL, 'Smartphone', 'Samsung', 'Galaxy S23', '356789012345679', '55-1000-0002', 'Telcel', 'Plan 20GB Empresarial', NULL, 'Android 14', NULL, NULL, 'Carlos López', 2, 1, '2023-03-20', '2025-03-20', 10, 18500.00, 550.00, 1, NULL, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(3, NULL, 'Tablet', 'Apple', 'iPad Pro 11\"', '356789012345680', NULL, NULL, 'WiFi Only', NULL, 'iPadOS 17', NULL, NULL, 'Luis Hernández', 5, 1, '2022-09-15', '2024-09-15', 5, 28000.00, NULL, 1, NULL, '2026-03-09 18:05:50', '2026-03-09 18:05:50'),
(4, NULL, 'Tablet', 'zoho', 'T12', '203252525335325', '9723554545', 'clora', NULL, NULL, NULL, NULL, 'DL2020F022', 'Pedro Ramírez', 11, 1, '2026-03-11', '2027-10-12', NULL, 1300.00, NULL, 0, NULL, '2026-03-11 10:52:43', '2026-03-11 10:52:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE `equipos` (
  `id_activo` varchar(20) NOT NULL,
  `id_tipo` int(11) NOT NULL,
  `marca` varchar(80) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `numero_serie` varchar(100) NOT NULL,
  `procesador` varchar(120) DEFAULT NULL,
  `ram_gb` smallint(5) UNSIGNED DEFAULT NULL,
  `almacenamiento` varchar(120) DEFAULT NULL,
  `sistema_operativo` varchar(100) DEFAULT NULL,
  `monitor` varchar(100) DEFAULT NULL,
  `perifericos` varchar(200) DEFAULT NULL,
  `usuario_asignado` varchar(150) DEFAULT NULL,
  `id_area` int(11) DEFAULT NULL,
  `ubicacion_fisica` varchar(200) DEFAULT NULL,
  `id_rack` int(11) DEFAULT NULL,
  `unidad_rack` tinyint(4) DEFAULT NULL,
  `id_estado` int(11) NOT NULL DEFAULT 1,
  `fecha_compra` date DEFAULT NULL,
  `garantia_hasta` date DEFAULT NULL,
  `numero_orden` varchar(60) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `costo` decimal(12,2) DEFAULT NULL,
  `numero_factura` varchar(60) DEFAULT NULL,
  `etiqueta_activo` varchar(60) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `equipos`
--

INSERT INTO `equipos` (`id_activo`, `id_tipo`, `marca`, `modelo`, `numero_serie`, `procesador`, `ram_gb`, `almacenamiento`, `sistema_operativo`, `monitor`, `perifericos`, `usuario_asignado`, `id_area`, `ubicacion_fisica`, `id_rack`, `unidad_rack`, `id_estado`, `fecha_compra`, `garantia_hasta`, `numero_orden`, `id_proveedor`, `costo`, `numero_factura`, `etiqueta_activo`, `observaciones`, `creado_en`, `actualizado_en`) VALUES
('ACT-001', 1, 'Dell', 'Latitude 5520', 'DL2023A001', 'Intel Core i5-11th', 16, 'SSD 512GB', 'Windows 11 Pro', NULL, 'Mouse, Teclado', 'Ana García', 1, 'Oficina TI - Piso 2', NULL, NULL, 1, '2023-03-15', '2026-03-15', NULL, 1, 18500.00, NULL, NULL, 'Equipo principal soporte', '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
('ACT-002', 2, 'HP', 'ProDesk 400 G7', 'HP2022B042', 'Intel Core i7-10th', 32, 'SSD 256GB + HDD 1TB', 'Windows 10 Pro', NULL, 'Mouse, Teclado, Webcam', 'Carlos López', 2, 'Server Room', NULL, NULL, 1, '2022-08-10', '2025-08-10', NULL, 2, 22000.00, NULL, NULL, 'Estación administración de red', '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
('ACT-003', 1, 'Lenovo', 'ThinkPad E14', 'LN2021C031', 'AMD Ryzen 5 5500U', 8, 'SSD 256GB', 'Windows 11 Pro', NULL, 'Mouse', 'María Torres', 4, 'Oficina TI - Piso 2', NULL, NULL, 1, '2021-11-20', '2024-11-20', NULL, 3, 15800.00, NULL, NULL, NULL, '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
('ACT-004', 3, 'Dell', 'PowerEdge R740', 'SRV2020001', 'Intel Xeon Silver 4210', 64, 'SSD 4TB RAID', 'Windows Server 2022', NULL, NULL, NULL, 3, 'Data Center', 1, 10, 1, '2020-06-01', '2025-06-01', NULL, 4, 85000.00, NULL, NULL, 'Servidor principal producción', '2026-03-09 18:05:49', '2026-03-09 18:05:50'),
('ACT-005', 2, 'Apple', 'Mac mini M2', 'APL2023D010', 'Apple M2', 16, 'SSD 512GB', 'macOS Ventura', NULL, 'Magic Mouse, Magic KB', 'Luis Hernández', 5, 'Oficina Dev - Piso 3', NULL, NULL, 1, '2023-07-22', '2026-07-22', NULL, 5, 28500.00, NULL, NULL, 'Equipo desarrollo web', '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
('ACT-006', 1, 'HP', 'EliteBook 840', 'HP2021E009', 'Intel Core i5-10th', 8, 'SSD 256GB', 'Windows 10 Pro', NULL, 'Mouse', NULL, NULL, 'Almacén TI', NULL, NULL, 2, '2021-04-05', '2024-04-05', NULL, 2, 16200.00, NULL, NULL, 'Pendiente reasignación', '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
('ACT-007', 4, 'HP', 'LaserJet M404dn', 'PRNHP2022001', NULL, NULL, NULL, NULL, NULL, 'Cable USB, Cable Red', 'Compartida', 1, 'Oficina TI - Piso 2', NULL, NULL, 1, '2022-02-14', '2025-02-14', NULL, 6, 8900.00, NULL, NULL, 'Impresora B/N en red', '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
('ACT-008', 5, 'Cisco', 'Catalyst 2960X', 'SW2019001', NULL, NULL, NULL, 'IOS 15.2', NULL, NULL, NULL, 2, 'Data Center', 1, 20, 1, '2019-09-30', '2024-09-30', NULL, 7, 32000.00, NULL, NULL, 'Switch core 48 puertos', '2026-03-09 18:05:49', '2026-03-09 18:05:50'),
('ACT-009', 1, 'Dell', 'Inspiron 15', 'DL2020F022', 'Intel Core i3-10th', 4, 'HDD 500GB', 'Windows 10 Home', NULL, 'Mouse', 'Pedro Ramírez', 4, 'Oficina TI - Piso 2', NULL, NULL, 3, '2020-12-01', '2023-12-01', NULL, 1, 12400.00, NULL, NULL, 'Pantalla dañada - en servicio', '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
('ACT-010', 9, 'APC', 'Smart-UPS 1500', 'APC2021001', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 'Data Center', NULL, NULL, 1, '2021-08-18', '2025-08-18', NULL, 8, 11500.00, NULL, NULL, 'UPS principal data center', '2026-03-09 18:05:49', '2026-03-09 18:05:49');

--
-- Disparadores `equipos`
--
DELIMITER $$
CREATE TRIGGER `trg_equipo_asignacion_update` AFTER UPDATE ON `equipos` FOR EACH ROW BEGIN
    IF COALESCE(OLD.usuario_asignado,'') <> COALESCE(NEW.usuario_asignado,'')
    OR COALESCE(OLD.id_area,0)          <> COALESCE(NEW.id_area,0) THEN
        INSERT INTO historial_asignaciones
            (id_activo, usuario_anterior, usuario_nuevo,
             area_anterior, area_nueva, registrado_por)
        VALUES
            (NEW.id_activo, OLD.usuario_asignado, NEW.usuario_asignado,
             OLD.id_area, NEW.id_area, USER());
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_equipo_delete_audit` BEFORE DELETE ON `equipos` FOR EACH ROW BEGIN
    INSERT INTO auditoria_general
        (tabla, operacion, id_registro, valor_anterior, usuario_sistema)
    VALUES
        ('equipos', 'DELETE', OLD.id_activo,
         CONCAT('{"marca":"', OLD.marca, '","modelo":"', OLD.modelo,
                '","usuario":"', COALESCE(OLD.usuario_asignado,'N/A'), '"}'),
         USER());
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_equipo_estado_update` AFTER UPDATE ON `equipos` FOR EACH ROW BEGIN
    IF OLD.id_estado <> NEW.id_estado THEN
        INSERT INTO hist_estados_equipo
            (id_activo, estado_anterior, estado_nuevo, usuario_sistema)
        SELECT
            NEW.id_activo,
            eo.nombre,
            en.nombre,
            USER()
        FROM estados_equipo eo, estados_equipo en
        WHERE eo.id_estado = OLD.id_estado
          AND en.id_estado = NEW.id_estado;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_equipo_insert_audit` AFTER INSERT ON `equipos` FOR EACH ROW BEGIN
    INSERT INTO auditoria_general
        (tabla, operacion, id_registro, campo_modificado, valor_nuevo, usuario_sistema)
    VALUES
        ('equipos', 'INSERT', NEW.id_activo, NULL,
         CONCAT('{"marca":"', NEW.marca, '","modelo":"', NEW.modelo,
                '","serie":"', NEW.numero_serie, '"}'),
         USER());
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_equipo`
--

CREATE TABLE `estados_equipo` (
  `id_estado` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estados_equipo`
--

INSERT INTO `estados_equipo` (`id_estado`, `nombre`, `descripcion`) VALUES
(1, 'Activo', 'Equipo en uso normal'),
(2, 'Disponible', 'Libre, listo para asignar'),
(3, 'En Reparación', 'Enviado a servicio técnico'),
(4, 'Dado de Baja', 'Retirado del inventario'),
(5, 'En Préstamo', 'Prestado temporalmente'),
(6, 'En Almacén', 'En bodega sin asignar'),
(7, 'Obsoleto', 'Funcional pero fuera de soporte');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_asignaciones`
--

CREATE TABLE `historial_asignaciones` (
  `id_historial` int(11) NOT NULL,
  `id_activo` varchar(20) NOT NULL,
  `usuario_anterior` varchar(150) DEFAULT NULL,
  `usuario_nuevo` varchar(150) DEFAULT NULL,
  `area_anterior` int(11) DEFAULT NULL,
  `area_nueva` int(11) DEFAULT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp(),
  `motivo` varchar(300) DEFAULT NULL,
  `registrado_por` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_accesos`
--

CREATE TABLE `hist_accesos` (
  `id` int(11) NOT NULL,
  `id_cuenta` int(11) DEFAULT NULL,
  `usuario` varchar(150) NOT NULL,
  `id_sistema` int(11) DEFAULT NULL,
  `tipo_evento` enum('Creación de cuenta','Cambio de contraseña','Reinicio de contraseña','Bloqueo','Desbloqueo','Habilitación MFA','Deshabilit. MFA','Cambio de rol','Acceso fallido','Sesión iniciada','Sesión cerrada','Cuenta desactivada','Cuenta eliminada','Cambio de email','Permiso otorgado','Permiso revocado') NOT NULL,
  `resultado` enum('Exitoso','Fallido','Bloqueado') NOT NULL DEFAULT 'Exitoso',
  `ip_origen` varchar(45) DEFAULT NULL,
  `dispositivo` varchar(150) DEFAULT NULL,
  `ubicacion` varchar(100) DEFAULT NULL,
  `ejecutado_por` varchar(150) DEFAULT NULL,
  `fecha_evento` datetime NOT NULL DEFAULT current_timestamp(),
  `notas` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `hist_accesos`
--

INSERT INTO `hist_accesos` (`id`, `id_cuenta`, `usuario`, `id_sistema`, `tipo_evento`, `resultado`, `ip_origen`, `dispositivo`, `ubicacion`, `ejecutado_por`, `fecha_evento`, `notas`) VALUES
(1, NULL, 'ana.garcia', 1, 'Creación de cuenta', 'Exitoso', '192.168.10.1', NULL, NULL, 'carlos.lopez', '2023-03-15 10:00:00', NULL),
(2, NULL, 'ana.garcia', 3, 'Habilitación MFA', 'Exitoso', '192.168.10.22', NULL, NULL, 'ana.garcia', '2023-04-01 11:30:00', NULL),
(3, NULL, 'maria.torres', 1, 'Cambio de contraseña', 'Exitoso', '192.168.10.23', NULL, NULL, 'maria.torres', '2025-01-10 09:15:00', NULL),
(4, NULL, 'pedro.ramirez', 1, 'Acceso fallido', 'Fallido', '192.168.10.30', NULL, NULL, NULL, '2026-02-20 08:05:00', NULL),
(5, NULL, 'pedro.ramirez', 1, 'Acceso fallido', 'Fallido', '192.168.10.30', NULL, NULL, NULL, '2026-02-20 08:05:32', NULL),
(6, NULL, 'pedro.ramirez', 1, 'Bloqueo', 'Bloqueado', '192.168.10.30', NULL, NULL, NULL, '2026-02-20 08:05:45', NULL),
(7, NULL, 'pedro.ramirez', 1, 'Desbloqueo', 'Exitoso', '192.168.1.1', NULL, NULL, 'carlos.lopez', '2026-02-20 09:00:00', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_configuracion_red`
--

CREATE TABLE `hist_configuracion_red` (
  `id` int(11) NOT NULL,
  `dispositivo` varchar(100) NOT NULL,
  `id_activo` varchar(20) DEFAULT NULL,
  `tipo_cambio` enum('Cambio VLAN','Regla Firewall','ACL','Routing','QoS','Firmware','Interfaz','DNS','DHCP','VPN','Otro') NOT NULL,
  `descripcion` text NOT NULL,
  `config_anterior` text DEFAULT NULL,
  `config_nueva` text DEFAULT NULL,
  `tecnico` varchar(150) NOT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `ticket_relacionado` varchar(20) DEFAULT NULL,
  `aprobado_por` varchar(150) DEFAULT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp(),
  `revertido` tinyint(1) DEFAULT 0,
  `fecha_reversion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `hist_configuracion_red`
--

INSERT INTO `hist_configuracion_red` (`id`, `dispositivo`, `id_activo`, `tipo_cambio`, `descripcion`, `config_anterior`, `config_nueva`, `tecnico`, `ip_origen`, `ticket_relacionado`, `aprobado_por`, `fecha_cambio`, `revertido`, `fecha_reversion`) VALUES
(1, 'sw-core-01', 'ACT-008', 'Cambio VLAN', 'Se movió puerto Gi0/24 de VLAN 10 a VLAN 30 para nueva impresora WiFi', NULL, NULL, 'Carlos López', NULL, 'TKT-0001', 'Gerente TI', '2026-03-09 18:05:59', 0, NULL),
(2, 'fw-perimetral', NULL, 'Regla Firewall', 'Se habilitó puerto 443 saliente para nuevo servicio SaaS CRM', NULL, NULL, 'Carlos López', NULL, NULL, 'Director TI', '2026-03-09 18:05:59', 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_consumibles`
--

CREATE TABLE `hist_consumibles` (
  `id` int(11) NOT NULL,
  `id_consumible` int(11) NOT NULL,
  `nombre_consumible` varchar(150) DEFAULT NULL,
  `accion` enum('Alta','Baja','Ajuste de precio','Cambio stock mínimo','Cambio proveedor','Modificación datos') NOT NULL,
  `campo` varchar(80) DEFAULT NULL,
  `valor_anterior` varchar(200) DEFAULT NULL,
  `valor_nuevo` varchar(200) DEFAULT NULL,
  `modificado_por` varchar(150) DEFAULT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_cuentas`
--

CREATE TABLE `hist_cuentas` (
  `id` int(11) NOT NULL,
  `id_cuenta` int(11) NOT NULL,
  `usuario` varchar(150) NOT NULL,
  `id_sistema` int(11) DEFAULT NULL,
  `campo` varchar(80) NOT NULL,
  `valor_anterior` varchar(300) DEFAULT NULL,
  `valor_nuevo` varchar(300) DEFAULT NULL,
  `modificado_por` varchar(150) DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_estados_equipo`
--

CREATE TABLE `hist_estados_equipo` (
  `id` int(11) NOT NULL,
  `id_activo` varchar(20) NOT NULL,
  `estado_anterior` varchar(50) DEFAULT NULL,
  `estado_nuevo` varchar(50) NOT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp(),
  `usuario_sistema` varchar(150) DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `motivo` varchar(300) DEFAULT NULL,
  `ticket_relacionado` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_ips`
--

CREATE TABLE `hist_ips` (
  `id` int(11) NOT NULL,
  `direccion_ip` varchar(45) NOT NULL,
  `id_activo_ant` varchar(20) DEFAULT NULL,
  `id_activo_nuevo` varchar(20) DEFAULT NULL,
  `id_vlan` int(11) DEFAULT NULL,
  `hostname_anterior` varchar(150) DEFAULT NULL,
  `hostname_nuevo` varchar(150) DEFAULT NULL,
  `mac_anterior` varchar(17) DEFAULT NULL,
  `mac_nueva` varchar(17) DEFAULT NULL,
  `tipo_cambio` enum('Asignación','Liberación','Reasignación','Cambio VLAN','Cambio Hostname','Cambio MAC','Otro') NOT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp(),
  `usuario_sistema` varchar(150) DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `motivo` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_licencias`
--

CREATE TABLE `hist_licencias` (
  `id` int(11) NOT NULL,
  `id_licencia` int(11) NOT NULL,
  `id_activo` varchar(20) DEFAULT NULL,
  `usuario` varchar(150) DEFAULT NULL,
  `accion` enum('Asignación','Liberación','Renovación','Transferencia','Vencimiento','Compra','Baja') NOT NULL,
  `fecha_accion` datetime NOT NULL DEFAULT current_timestamp(),
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `costo` decimal(10,2) DEFAULT NULL,
  `usuario_sistema` varchar(150) DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `observaciones` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_moviles`
--

CREATE TABLE `hist_moviles` (
  `id` int(11) NOT NULL,
  `id_movil` int(11) NOT NULL,
  `campo` varchar(80) NOT NULL,
  `valor_anterior` varchar(300) DEFAULT NULL,
  `valor_nuevo` varchar(300) DEFAULT NULL,
  `modificado_por` varchar(150) DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hist_tickets`
--

CREATE TABLE `hist_tickets` (
  `id` int(11) NOT NULL,
  `id_ticket` int(11) NOT NULL,
  `folio` varchar(20) NOT NULL,
  `campo` varchar(80) NOT NULL,
  `valor_anterior` varchar(300) DEFAULT NULL,
  `valor_nuevo` varchar(300) DEFAULT NULL,
  `modificado_por` varchar(150) DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `fecha_cambio` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `hist_tickets`
--

INSERT INTO `hist_tickets` (`id`, `id_ticket`, `folio`, `campo`, `valor_anterior`, `valor_nuevo`, `modificado_por`, `ip_origen`, `fecha_cambio`) VALUES
(1, 1, 'TKT-0001', 'estatus', 'En Proceso', 'Resuelto', 'root@localhost', NULL, '2026-03-10 12:23:14'),
(2, 1, 'TKT-0001', 'estatus', 'Resuelto', 'Cerrado', 'root@localhost', NULL, '2026-03-10 12:23:38'),
(3, 4, 'TKT-0004', 'estatus', 'Nuevo', 'Asignado', 'root@localhost', NULL, '2026-03-10 12:28:58'),
(4, 4, 'TKT-0004', 'tecnico_asignado', NULL, 'Carlos López', 'root@localhost', NULL, '2026-03-10 12:28:58'),
(5, 4, 'TKT-0004', 'estatus', 'Asignado', 'Resuelto', 'root@localhost', NULL, '2026-03-14 09:20:36'),
(6, 4, 'TKT-0004', 'estatus', 'Resuelto', 'En Proceso', 'root@localhost', NULL, '2026-03-14 09:20:40'),
(7, 4, 'TKT-0004', 'estatus', 'En Proceso', 'Cerrado', 'root@localhost', NULL, '2026-03-14 09:22:39'),
(8, 5, 'TKT-0005', 'estatus', 'Nuevo', 'Asignado', 'root@localhost', NULL, '2026-03-14 09:51:23'),
(9, 5, 'TKT-0005', 'tecnico_asignado', NULL, 'Carlos López', 'root@localhost', NULL, '2026-03-14 09:51:23'),
(10, 5, 'TKT-0005', 'estatus', 'Asignado', 'Resuelto', 'root@localhost', NULL, '2026-03-14 09:51:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `licencias`
--

CREATE TABLE `licencias` (
  `id_licencia` int(11) NOT NULL,
  `id_software` int(11) NOT NULL,
  `tipo_licencia` enum('OEM','Volumen','Suscripción','Perpetua','Freemium','Open Source') NOT NULL,
  `clave_producto` varchar(200) DEFAULT NULL,
  `cantidad_total` int(11) NOT NULL DEFAULT 1,
  `cantidad_usada` int(11) NOT NULL DEFAULT 0,
  `fecha_compra` date DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `costo_total` decimal(12,2) DEFAULT NULL,
  `numero_contrato` varchar(80) DEFAULT NULL,
  `numero_factura` varchar(60) DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Volcado de datos para la tabla `licencias`
--

INSERT INTO `licencias` (`id_licencia`, `id_software`, `tipo_licencia`, `clave_producto`, `cantidad_total`, `cantidad_usada`, `fecha_compra`, `fecha_vencimiento`, `id_proveedor`, `costo_total`, `numero_contrato`, `numero_factura`, `notas`, `creado_en`, `actualizado_en`) VALUES
(1, 1, 'OEM', NULL, 50, 48, '2022-01-01', NULL, 9, 45000.00, 'CONT-WIN-001', NULL, NULL, '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
(2, 2, 'Volumen', NULL, 5, 3, '2020-06-01', NULL, 9, 62000.00, 'CONT-SRV-001', NULL, NULL, '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
(3, 3, 'Suscripción', NULL, 30, 28, '2024-01-01', NULL, 9, 54000.00, 'CONT-M365-001', NULL, NULL, '2026-03-09 18:05:49', '2026-03-14 08:49:08'),
(4, 4, 'Suscripción', NULL, 10, 5, '2024-02-01', '2025-02-01', 9, 120000.00, 'CONT-ADO-001', NULL, NULL, '2026-03-09 18:05:49', '2026-03-09 18:05:49'),
(5, 6, 'Suscripción', NULL, 50, 50, '2024-03-01', '2025-03-01', 2, 18000.00, 'CONT-AV-001', NULL, NULL, '2026-03-09 18:05:49', '2026-03-09 18:05:49');

--
-- Disparadores `licencias`
--
DELIMITER $$
CREATE TRIGGER `trg_licencia_limite` AFTER UPDATE ON `licencias` FOR EACH ROW BEGIN
    IF NEW.cantidad_usada >= NEW.cantidad_total
       AND OLD.cantidad_usada < OLD.cantidad_total THEN
        INSERT INTO auditoria_general
            (tabla, operacion, id_registro, campo_modificado,
             valor_anterior, valor_nuevo, usuario_sistema)
        VALUES
            ('licencias', 'UPDATE', NEW.id_licencia,
             'ALERTA_LICENCIA',
             CONCAT('Usadas: ', OLD.cantidad_usada, '/', OLD.cantidad_total),
             CONCAT('LÍMITE ALCANZADO: ', NEW.cantidad_usada, '/', NEW.cantidad_total),
             USER());
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `licencias_equipos`
--

CREATE TABLE `licencias_equipos` (
  `id` int(11) NOT NULL,
  `id_licencia` int(11) NOT NULL,
  `id_activo` varchar(20) NOT NULL,
  `usuario` varchar(150) DEFAULT NULL,
  `fecha_asignacion` date NOT NULL DEFAULT curdate(),
  `fecha_liberacion` date DEFAULT NULL,
  `notas` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `licencias_equipos`
--
DELIMITER $$
CREATE TRIGGER `trg_licencia_equipo_insert` AFTER INSERT ON `licencias_equipos` FOR EACH ROW BEGIN
    INSERT INTO hist_licencias
        (id_licencia, id_activo, usuario, accion, cantidad, usuario_sistema)
    VALUES
        (NEW.id_licencia, NEW.id_activo, NEW.usuario, 'Asignación', 1, USER());

    UPDATE licencias
    SET cantidad_usada = cantidad_usada + 1,
        actualizado_en = NOW()
    WHERE id_licencia = NEW.id_licencia;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_licencia_equipo_update` AFTER UPDATE ON `licencias_equipos` FOR EACH ROW BEGIN
    IF OLD.fecha_liberacion IS NULL AND NEW.fecha_liberacion IS NOT NULL THEN
        INSERT INTO hist_licencias
            (id_licencia, id_activo, usuario, accion, cantidad, usuario_sistema)
        VALUES
            (NEW.id_licencia, NEW.id_activo, NEW.usuario, 'Liberación', 1, USER());

        UPDATE licencias
        SET cantidad_usada = GREATEST(cantidad_usada - 1, 0),
            actualizado_en = NOW()
        WHERE id_licencia = NEW.id_licencia;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id_mantenimiento` int(11) NOT NULL,
  `folio` varchar(20) NOT NULL,
  `id_activo` varchar(20) NOT NULL,
  `tipo` enum('Preventivo','Correctivo','Actualización','Limpieza','Garantía','Predictivo') NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `tecnico` varchar(150) DEFAULT NULL,
  `proveedor_servicio` varchar(150) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `acciones_realizadas` text DEFAULT NULL,
  `refacciones_usadas` varchar(300) DEFAULT NULL,
  `costo` decimal(10,2) DEFAULT 0.00,
  `numero_orden_servicio` varchar(60) DEFAULT NULL,
  `estatus` enum('Pendiente','En Proceso','Completado','Cancelado') NOT NULL DEFAULT 'Pendiente',
  `proximo_mant` date DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mantenimientos`
--

INSERT INTO `mantenimientos` (`id_mantenimiento`, `folio`, `id_activo`, `tipo`, `fecha_inicio`, `fecha_fin`, `tecnico`, `proveedor_servicio`, `descripcion`, `acciones_realizadas`, `refacciones_usadas`, `costo`, `numero_orden_servicio`, `estatus`, `proximo_mant`, `creado_en`) VALUES
(1, 'M-001', 'ACT-009', 'Correctivo', '2024-12-10', NULL, 'Carlos López', NULL, 'Diagnóstico pantalla dañada, cotización enviada', NULL, NULL, 800.00, NULL, 'En Proceso', '2025-03-10', '2026-03-09 18:05:50'),
(2, 'M-002', 'ACT-004', 'Preventivo', '2024-11-15', '2024-11-15', 'Proveedor Dell', NULL, 'Limpieza, actualización firmware, revisión discos', NULL, NULL, 2500.00, NULL, 'Completado', '2025-05-15', '2026-03-09 18:05:50'),
(3, 'M-003', 'ACT-007', 'Preventivo', '2025-01-20', '2025-01-20', 'Ana García', NULL, 'Limpieza interna y cambio de drum kit', NULL, NULL, 450.00, NULL, 'Completado', '2025-07-20', '2026-03-09 18:05:50'),
(4, 'MNT-0004', 'ACT-005', 'Correctivo', '2026-03-14', NULL, 'JUAN', NULL, '', NULL, NULL, 0.00, NULL, 'Completado', NULL, '2026-03-14 09:50:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos_programados`
--

CREATE TABLE `mantenimientos_programados` (
  `id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `tipo` enum('Preventivo','Correctivo','Actualización','Limpieza','Predictivo') NOT NULL DEFAULT 'Preventivo',
  `frecuencia` enum('Mensual','Trimestral','Semestral','Anual') NOT NULL DEFAULT 'Anual',
  `mes_programado` tinyint(4) NOT NULL DEFAULT 1,
  `dia_programado` tinyint(4) DEFAULT NULL,
  `tecnico_responsable` varchar(150) DEFAULT NULL,
  `proveedor` varchar(150) DEFAULT NULL,
  `costo_estimado` decimal(10,2) DEFAULT 0.00,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `notas` text DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mantenimientos_programados`
--

INSERT INTO `mantenimientos_programados` (`id`, `nombre`, `descripcion`, `tipo`, `frecuencia`, `mes_programado`, `dia_programado`, `tecnico_responsable`, `proveedor`, `costo_estimado`, `activo`, `notas`, `creado_en`) VALUES
(1, 'Mantenimiento preventivo anual — Servidores', 'Limpieza, revisión de discos, actualización de firmware y SO', 'Preventivo', 'Anual', 3, NULL, 'Carlos López', NULL, 3500.00, 1, NULL, '2026-03-14 09:35:25'),
(2, 'Mantenimiento preventivo anual — Laptops', 'Limpieza interna, revisión batería, actualización drivers', 'Limpieza', 'Anual', 6, NULL, 'Ana García', NULL, 1200.00, 1, NULL, '2026-03-14 09:35:25'),
(3, 'Revisión semestral — Impresoras', 'Limpieza de rodillos, calibración y cambio de consumibles', 'Preventivo', 'Semestral', 2, NULL, 'Carlos López', NULL, 600.00, 1, NULL, '2026-03-14 09:35:25'),
(4, 'Actualización trimestral — Software y SO', 'Parches de seguridad, actualizaciones de SO y antivirus', 'Actualización', 'Trimestral', 1, NULL, 'Ana García', NULL, 0.00, 1, NULL, '2026-03-14 09:35:25'),
(5, 'MANTENIMIENTO PREVENTIVO', '', 'Preventivo', 'Anual', 1, 15, 'Carlos López', '', 0.00, 1, '', '2026-03-14 09:37:45'),
(6, 'MANTENIMIENTO PREVENTIVO ec-comer-001/ ec-fact-001/ ec-fact-002', '', 'Preventivo', 'Anual', 1, 26, 'Carlos López', '', 0.00, 1, '', '2026-03-14 09:39:25'),
(7, 'Ana García', '', 'Actualización', 'Anual', 1, NULL, 'Carlos López', '', 0.00, 1, '', '2026-03-14 09:41:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_stock`
--

CREATE TABLE `movimientos_stock` (
  `id_movimiento` int(11) NOT NULL,
  `id_consumible` int(11) NOT NULL,
  `tipo_movimiento` enum('Entrada','Salida','Ajuste','Devolución') NOT NULL,
  `cantidad` int(11) NOT NULL,
  `stock_anterior` int(11) NOT NULL,
  `stock_nuevo` int(11) NOT NULL,
  `id_activo` varchar(20) DEFAULT NULL,
  `id_area` int(11) DEFAULT NULL,
  `motivo` varchar(200) DEFAULT NULL,
  `numero_factura` varchar(60) DEFAULT NULL,
  `responsable` varchar(150) DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `movimientos_stock`
--
DELIMITER $$
CREATE TRIGGER `trg_stock_update` AFTER INSERT ON `movimientos_stock` FOR EACH ROW BEGIN
    UPDATE consumibles
    SET stock_actual   = NEW.stock_nuevo,
        actualizado_en = NOW()
    WHERE id_consumible = NEW.id_consumible;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `politicas_backup`
--

CREATE TABLE `politicas_backup` (
  `id_politica` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `frecuencia` enum('Horario','Diario','Semanal','Mensual','Manual') NOT NULL,
  `hora_ejecucion` time DEFAULT NULL,
  `retencion_dias` smallint(6) NOT NULL DEFAULT 30,
  `tipo_backup` enum('Completo','Incremental','Diferencial','Espejo') NOT NULL,
  `destino` enum('Local','NAS','Nube','Cinta','Offsite') NOT NULL,
  `ruta_destino` varchar(300) DEFAULT NULL,
  `responsable` varchar(150) DEFAULT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `politicas_backup`
--

INSERT INTO `politicas_backup` (`id_politica`, `nombre`, `descripcion`, `frecuencia`, `hora_ejecucion`, `retencion_dias`, `tipo_backup`, `destino`, `ruta_destino`, `responsable`, `activa`) VALUES
(1, 'Backup Diario Servidores', NULL, 'Diario', '23:00:00', 30, 'Incremental', 'NAS', '\\\\nas01\\backups\\servidores', 'Admin Infraestructura', 1),
(2, 'Backup Semanal Completo', NULL, 'Semanal', '01:00:00', 90, 'Completo', 'Nube', 'Azure Blob - container: bkp-ti', 'Admin Infraestructura', 1),
(3, 'Backup BD Producción', NULL, 'Diario', '22:00:00', 60, 'Completo', 'NAS', '\\\\nas01\\backups\\bases', 'DBA', 1),
(4, 'Backup Mensual Offsite', NULL, 'Mensual', '03:00:00', 365, 'Completo', 'Offsite', 'Bóveda externa proveedor', 'Gerente TI', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id_prestamo` int(11) NOT NULL,
  `folio` varchar(20) NOT NULL,
  `id_activo` varchar(20) NOT NULL,
  `solicitante` varchar(150) NOT NULL,
  `id_area` int(11) DEFAULT NULL,
  `fecha_prestamo` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_devolucion_esperada` date NOT NULL,
  `fecha_devolucion_real` date DEFAULT NULL,
  `entregado_por` varchar(150) DEFAULT NULL,
  `recibido_por` varchar(150) DEFAULT NULL,
  `condicion_salida` enum('Excelente','Buena','Regular','Dañada') DEFAULT 'Buena',
  `condicion_retorno` enum('Excelente','Buena','Regular','Dañada') DEFAULT NULL,
  `estatus` enum('Activo','Devuelto','Vencido','Cancelado') NOT NULL DEFAULT 'Activo',
  `proposito` varchar(300) DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id_prestamo`, `folio`, `id_activo`, `solicitante`, `id_area`, `fecha_prestamo`, `fecha_devolucion_esperada`, `fecha_devolucion_real`, `entregado_por`, `recibido_por`, `condicion_salida`, `condicion_retorno`, `estatus`, `proposito`, `observaciones`) VALUES
(1, 'PREST-001', 'ACT-006', 'Roberto Díaz', 9, '2026-02-20 10:00:00', '2026-03-05', NULL, 'Ana García', NULL, 'Buena', NULL, 'Vencido', 'Capacitación externa - CRM', NULL),
(2, 'PREST-002', 'ACT-003', 'Equipo Proyectos', 5, '2026-03-01 09:00:00', '2026-03-15', NULL, 'Carlos López', NULL, 'Excelente', NULL, 'Activo', 'Proyecto migración sistema', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prog_mant_ejecuciones`
--

CREATE TABLE `prog_mant_ejecuciones` (
  `id` int(11) NOT NULL,
  `id_programa` int(11) NOT NULL,
  `anio` year(4) NOT NULL,
  `mes` tinyint(4) NOT NULL,
  `estatus` enum('Pendiente','En Proceso','Completado','Omitido') NOT NULL DEFAULT 'Pendiente',
  `fecha_real` date DEFAULT NULL,
  `id_mantenimiento` int(11) DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `completado_por` varchar(150) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `prog_mant_ejecuciones`
--

INSERT INTO `prog_mant_ejecuciones` (`id`, `id_programa`, `anio`, `mes`, `estatus`, `fecha_real`, `id_mantenimiento`, `notas`, `completado_por`, `creado_en`) VALUES
(1, 5, '2026', 1, 'Pendiente', NULL, NULL, NULL, NULL, '2026-03-14 09:37:45'),
(2, 5, '2027', 1, 'Completado', '2026-03-14', NULL, '', 'Administrador TI', '2026-03-14 09:37:45'),
(3, 6, '2026', 1, 'Pendiente', NULL, NULL, NULL, NULL, '2026-03-14 09:39:25'),
(4, 6, '2027', 1, 'Pendiente', NULL, NULL, NULL, NULL, '2026-03-14 09:39:25'),
(5, 7, '2026', 1, 'Pendiente', NULL, NULL, NULL, NULL, '2026-03-14 09:41:15'),
(6, 7, '2027', 1, 'Pendiente', NULL, NULL, NULL, NULL, '2026-03-14 09:41:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prog_mant_equipos`
--

CREATE TABLE `prog_mant_equipos` (
  `id` int(11) NOT NULL,
  `id_programa` int(11) NOT NULL,
  `id_activo` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `prog_mant_equipos`
--

INSERT INTO `prog_mant_equipos` (`id`, `id_programa`, `id_activo`) VALUES
(1, 5, 'ACT-001'),
(2, 5, 'ACT-002'),
(3, 5, 'ACT-003'),
(4, 5, 'ACT-006'),
(5, 5, 'ACT-009'),
(6, 6, 'ACT-002'),
(7, 6, 'ACT-003'),
(8, 6, 'ACT-005'),
(9, 6, 'ACT-006'),
(10, 6, 'ACT-008'),
(11, 7, 'ACT-003');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `contacto` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `sitio_web` varchar(200) DEFAULT NULL,
  `rfc` varchar(20) DEFAULT NULL,
  `notas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `nombre`, `contacto`, `telefono`, `email`, `sitio_web`, `rfc`, `notas`) VALUES
(1, 'Dell México', 'Ventas Dell', '800-999-3355', 'ventas@dell.com.mx', NULL, NULL, NULL),
(2, 'PC+', 'Asesor PC+', '55-1234-5678', 'ventas@pcmas.mx', NULL, NULL, NULL),
(3, 'Lenovo Partner', 'Dist. Lenovo', '55-8765-4321', 'soporte@lenovomx.com', NULL, NULL, NULL),
(4, 'Dell EMC', 'Ventas Server', '800-999-3355', 'emc@dell.com.mx', NULL, NULL, NULL),
(5, 'iShop', 'Apple Premium', '55-2222-3333', 'ventas@ishop.mx', NULL, NULL, NULL),
(6, 'HP Direct', 'HP México', '800-474-6836', 'ventas@hp.com.mx', NULL, NULL, NULL),
(7, 'Cisco Partner', 'Dist. Cisco', '55-4444-5555', 'cisco@partner.mx', NULL, NULL, NULL),
(8, 'APC Partner', 'APC/Schneider', '55-6666-7777', 'apc@schneider.mx', NULL, NULL, NULL),
(9, 'Microsoft', 'MSFT Licensing', '800-123-0100', 'licencias@microsoft.com', NULL, NULL, NULL),
(10, 'Telcel Empresas', 'Ejecutivo B2B', '55-9999-0000', 'empresas@telcel.com', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `racks`
--

CREATE TABLE `racks` (
  `id_rack` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `id_ubicacion` int(11) NOT NULL,
  `unidades_u` tinyint(4) NOT NULL DEFAULT 42,
  `marca` varchar(80) DEFAULT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `numero_serie` varchar(100) DEFAULT NULL,
  `tipo` enum('Abierto','Cerrado','Pared') DEFAULT 'Cerrado',
  `consumo_watts` int(11) DEFAULT NULL,
  `notas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `racks`
--

INSERT INTO `racks` (`id_rack`, `nombre`, `id_ubicacion`, `unidades_u`, `marca`, `modelo`, `numero_serie`, `tipo`, `consumo_watts`, `notas`) VALUES
(1, 'RACK-01', 1, 42, 'APC', 'NetShelter SX 42U', NULL, 'Cerrado', NULL, NULL),
(2, 'RACK-02', 1, 24, 'APC', 'NetShelter SX 24U', NULL, 'Cerrado', NULL, NULL),
(3, 'RACK-03', 2, 12, 'Genérico', 'Rack Pared 12U', NULL, 'Cerrado', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registros_backup`
--

CREATE TABLE `registros_backup` (
  `id_backup` int(11) NOT NULL,
  `id_politica` int(11) NOT NULL,
  `id_activo` varchar(20) DEFAULT NULL,
  `fecha_inicio` datetime NOT NULL,
  `fecha_fin` datetime DEFAULT NULL,
  `resultado` enum('Exitoso','Fallido','Incompleto','En Proceso') NOT NULL DEFAULT 'En Proceso',
  `tamano_gb` decimal(10,3) DEFAULT NULL,
  `duracion_min` smallint(6) DEFAULT NULL,
  `mensaje_error` text DEFAULT NULL,
  `verificado` tinyint(1) DEFAULT 0,
  `fecha_verificacion` datetime DEFAULT NULL,
  `ejecutado_por` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `registros_backup`
--

INSERT INTO `registros_backup` (`id_backup`, `id_politica`, `id_activo`, `fecha_inicio`, `fecha_fin`, `resultado`, `tamano_gb`, `duracion_min`, `mensaje_error`, `verificado`, `fecha_verificacion`, `ejecutado_por`) VALUES
(1, 1, 'ACT-004', '2026-03-08 23:00:00', '2026-03-08 23:47:00', 'Exitoso', 12.450, 47, NULL, 1, NULL, NULL),
(2, 2, 'ACT-004', '2026-03-02 01:00:00', '2026-03-02 03:12:00', 'Exitoso', 85.200, 132, NULL, 1, NULL, NULL),
(3, 3, 'ACT-004', '2026-03-08 22:00:00', '2026-03-08 22:18:00', 'Exitoso', 4.800, 18, NULL, 1, NULL, NULL),
(4, 1, 'ACT-004', '2026-03-07 23:00:00', '2026-03-07 23:00:05', 'Fallido', NULL, 0, NULL, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sistemas`
--

CREATE TABLE `sistemas` (
  `id_sistema` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` enum('Active Directory','ERP','CRM','Correo','VPN','Base de Datos','Servidor Web','Nube','Otro') NOT NULL,
  `url` varchar(200) DEFAULT NULL,
  `responsable` varchar(150) DEFAULT NULL,
  `descripcion` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sistemas`
--

INSERT INTO `sistemas` (`id_sistema`, `nombre`, `tipo`, `url`, `responsable`, `descripcion`) VALUES
(1, 'Active Directory Corp', 'Active Directory', 'ldap://dc01.empresa.local', NULL, NULL),
(2, 'Microsoft 365', 'Correo', 'https://outlook.office365.com', NULL, NULL),
(3, 'VPN Corporativa', 'VPN', 'vpn.empresa.com', NULL, NULL),
(4, 'ERP SAP', 'ERP', 'https://sap.empresa.com', NULL, NULL),
(5, 'Azure Portal', 'Nube', 'https://portal.azure.com', NULL, NULL),
(6, 'GitHub Enterprise', 'Otro', 'https://github.empresa.com', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `software`
--

CREATE TABLE `software` (
  `id_software` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `fabricante` varchar(100) DEFAULT NULL,
  `version` varchar(50) DEFAULT NULL,
  `categoria` enum('Sistema Operativo','Ofimática','Seguridad','Desarrollo','Diseño','ERP/CRM','Comunicación','Base de Datos','Virtualización','Monitoreo','Otro') NOT NULL DEFAULT 'Otro',
  `descripcion` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `software`
--

INSERT INTO `software` (`id_software`, `nombre`, `fabricante`, `version`, `categoria`, `descripcion`) VALUES
(1, 'Windows 11 Pro', 'Microsoft', '23H2', 'Sistema Operativo', NULL),
(2, 'Windows Server 2022', 'Microsoft', 'Standard', 'Sistema Operativo', NULL),
(3, 'Microsoft 365 Business', 'Microsoft', '2024', 'Ofimática', NULL),
(4, 'Adobe Creative Cloud', 'Adobe', '2024', 'Diseño', NULL),
(5, 'Visual Studio Code', 'Microsoft', '1.87', 'Desarrollo', NULL),
(6, 'Norton Endpoint Security', 'NortonLifeLock', '22.x', 'Seguridad', NULL),
(7, 'VMware Workstation Pro', 'VMware', '17', 'Virtualización', NULL),
(8, 'MySQL Workbench', 'Oracle', '8.0', 'Base de Datos', NULL),
(9, 'Slack', 'Salesforce', '4.x', 'Comunicación', NULL),
(10, 'Zoom', 'Zoom', '5.x', 'Comunicación', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tickets`
--

CREATE TABLE `tickets` (
  `id_ticket` int(11) NOT NULL,
  `folio` varchar(20) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descripcion` text NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `prioridad` enum('Crítica','Alta','Media','Baja') NOT NULL DEFAULT 'Media',
  `estatus` enum('Nuevo','Asignado','En Proceso','Resuelto','Cerrado','Cancelado') NOT NULL DEFAULT 'Nuevo',
  `solicitante` varchar(150) NOT NULL,
  `id_area` int(11) DEFAULT NULL,
  `id_activo` varchar(20) DEFAULT NULL,
  `tecnico_asignado` varchar(150) DEFAULT NULL,
  `fecha_apertura` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_asignacion` datetime DEFAULT NULL,
  `fecha_resolucion` datetime DEFAULT NULL,
  `fecha_cierre` datetime DEFAULT NULL,
  `sla_horas` tinyint(4) DEFAULT NULL,
  `tiempo_resolucion_min` int(11) DEFAULT NULL,
  `solucion` text DEFAULT NULL,
  `satisfaccion` tinyint(4) DEFAULT NULL CHECK (`satisfaccion` between 1 and 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tickets`
--

INSERT INTO `tickets` (`id_ticket`, `folio`, `titulo`, `descripcion`, `id_categoria`, `prioridad`, `estatus`, `solicitante`, `id_area`, `id_activo`, `tecnico_asignado`, `fecha_apertura`, `fecha_asignacion`, `fecha_resolucion`, `fecha_cierre`, `sla_horas`, `tiempo_resolucion_min`, `solucion`, `satisfaccion`) VALUES
(1, 'TKT-0001', 'Pantalla no enciende en laptop', 'El equipo ACT-009 presentó falla en pantalla, no muestra imagen al encender', 1, 'Alta', 'Cerrado', 'Pedro Ramírez', 4, 'ACT-009', 'Carlos López', '2024-12-10 09:30:00', NULL, '2026-03-10 12:23:14', '2026-03-10 12:23:38', 8, 655373, '', NULL),
(2, 'TKT-0002', 'Sin acceso a VPN', 'No puedo conectarme a la VPN desde casa, error de autenticación', 7, 'Media', 'Resuelto', 'Ana García', 1, NULL, 'María Torres', '2026-03-01 08:00:00', NULL, NULL, NULL, 4, NULL, NULL, NULL),
(3, 'TKT-0003', 'Solicitud de nueva laptop', 'Nueva contratación requiere equipo de cómputo para el área de ventas', 10, 'Baja', 'Nuevo', 'RRHH', 10, NULL, NULL, '2026-03-08 11:00:00', NULL, NULL, NULL, 72, NULL, NULL, NULL),
(4, 'TKT-0004', 'prueba', 'prueba', 4, 'Alta', 'Cerrado', 'prueba', 1, NULL, 'Carlos López', '2026-03-10 12:24:52', '2026-03-14 08:20:19', '2026-03-14 09:20:36', '2026-03-14 09:22:39', 8, 5575, '', NULL),
(5, 'TKT-0005', 'Documentar procedimientos IT', 'HOLA', 4, 'Media', 'Resuelto', 'JUAN', 7, 'ACT-005', 'Carlos López', '2026-03-14 09:51:15', '2026-03-14 08:51:23', '2026-03-14 09:51:27', NULL, 24, 0, '', NULL);

--
-- Disparadores `tickets`
--
DELIMITER $$
CREATE TRIGGER `trg_ticket_update` AFTER UPDATE ON `tickets` FOR EACH ROW BEGIN
    IF OLD.estatus <> NEW.estatus THEN
        INSERT INTO hist_tickets
            (id_ticket, folio, campo, valor_anterior, valor_nuevo, modificado_por)
        VALUES
            (NEW.id_ticket, NEW.folio, 'estatus',
             OLD.estatus, NEW.estatus, USER());
    END IF;
    IF COALESCE(OLD.tecnico_asignado,'') <> COALESCE(NEW.tecnico_asignado,'') THEN
        INSERT INTO hist_tickets
            (id_ticket, folio, campo, valor_anterior, valor_nuevo, modificado_por)
        VALUES
            (NEW.id_ticket, NEW.folio, 'tecnico_asignado',
             OLD.tecnico_asignado, NEW.tecnico_asignado, USER());
    END IF;
    IF OLD.prioridad <> NEW.prioridad THEN
        INSERT INTO hist_tickets
            (id_ticket, folio, campo, valor_anterior, valor_nuevo, modificado_por)
        VALUES
            (NEW.id_ticket, NEW.folio, 'prioridad',
             OLD.prioridad, NEW.prioridad, USER());
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_equipo`
--

CREATE TABLE `tipos_equipo` (
  `id_tipo` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_equipo`
--

INSERT INTO `tipos_equipo` (`id_tipo`, `nombre`, `descripcion`) VALUES
(1, 'Laptop', 'Computadora portátil'),
(2, 'Desktop', 'Computadora de escritorio'),
(3, 'Servidor', 'Servidor físico o en torre'),
(4, 'Impresora', 'Impresora láser, inyección o multifuncional'),
(5, 'Switch', 'Switch de red administrable o no administrable'),
(6, 'Router', 'Router de red'),
(7, 'Firewall', 'Appliance de seguridad perimetral'),
(8, 'Access Point', 'Punto de acceso inalámbrico'),
(9, 'UPS', 'Sistema de alimentación ininterrumpida'),
(10, 'Monitor', 'Pantalla independiente'),
(11, 'Tablet', 'Dispositivo tablet'),
(12, 'Teléfono IP', 'Teléfono VOIP'),
(13, 'Proyector', 'Proyector / cañón'),
(14, 'Escáner', 'Escáner de documentos'),
(15, 'NAS/SAN', 'Almacenamiento en red'),
(16, 'KVM', 'Switch KVM'),
(17, 'Patch Panel', 'Panel de parcheo'),
(18, 'Otro', 'Equipo no categorizado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubicaciones_dc`
--

CREATE TABLE `ubicaciones_dc` (
  `id_ubicacion` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `responsable` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ubicaciones_dc`
--

INSERT INTO `ubicaciones_dc` (`id_ubicacion`, `nombre`, `direccion`, `responsable`) VALUES
(1, 'Data Center Principal', NULL, 'Gerente de Infraestructura'),
(2, 'Cuarto de Cableado - Piso 1', NULL, 'Técnico de Redes'),
(3, 'Cuarto de Cableado - Piso 2', NULL, 'Técnico de Redes');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','tecnico','consulta') NOT NULL DEFAULT 'consulta',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_acceso` datetime DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `username`, `email`, `password_hash`, `rol`, `activo`, `ultimo_acceso`, `creado_en`) VALUES
(1, 'Administrador TI', 'admin', 'admin@empresa.com', '21232f297a57a5a743894a0e4a801fc3', 'admin', 1, '2026-03-14 09:35:38', '2026-03-09 18:06:07'),
(2, 'Carlos López', 'carlos', 'carlos@empresa.com', '09a6e1765c3861d10af1a720c608c16e', 'tecnico', 1, '2026-03-10 11:08:59', '2026-03-09 18:06:07'),
(3, 'Ana García', 'ana', 'ana@empresa.com', '5223504a09ea32fb1294a9ef411125f1', 'consulta', 1, '2026-03-10 11:11:28', '2026-03-09 18:06:07'),
(4, 'prueba', '1', 'prueba@alab.com.pe', 'c893bad68927b457dbed39460e6afd62', 'consulta', 1, '2026-03-10 12:24:19', '2026-03-10 11:55:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vlans`
--

CREATE TABLE `vlans` (
  `id_vlan` int(11) NOT NULL,
  `numero_vlan` smallint(6) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  `subred` varchar(50) DEFAULT NULL,
  `gateway` varchar(45) DEFAULT NULL,
  `dns_primario` varchar(45) DEFAULT NULL,
  `dns_secundario` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vlans`
--

INSERT INTO `vlans` (`id_vlan`, `numero_vlan`, `nombre`, `descripcion`, `subred`, `gateway`, `dns_primario`, `dns_secundario`) VALUES
(1, 1, 'Management', NULL, '192.168.1.0/24', '192.168.1.1', NULL, NULL),
(2, 10, 'Usuarios TI', NULL, '192.168.10.0/24', '192.168.10.1', NULL, NULL),
(3, 20, 'Servidores', NULL, '192.168.20.0/24', '192.168.20.1', NULL, NULL),
(4, 30, 'WiFi Corp', NULL, '192.168.30.0/24', '192.168.30.1', NULL, NULL),
(5, 40, 'Impresoras', NULL, '192.168.40.0/24', '192.168.40.1', NULL, NULL),
(6, 99, 'DMZ', NULL, '10.0.99.0/24', '10.0.99.1', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_accesos_fallidos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_accesos_fallidos` (
`usuario` varchar(150)
,`id_sistema` int(11)
,`sistema` varchar(100)
,`ip_origen` varchar(45)
,`intentos_fallidos` bigint(21)
,`primer_intento` datetime
,`ultimo_intento` datetime
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_actividad_por_usuario`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_actividad_por_usuario` (
`usuario` varchar(150)
,`tabla` varchar(80)
,`operacion` enum('INSERT','UPDATE','DELETE')
,`id_registro` varchar(100)
,`campo_modificado` varchar(80)
,`valor_anterior` text
,`valor_nuevo` text
,`ip_origen` varchar(45)
,`fecha_cambio` datetime
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_backups_fallidos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_backups_fallidos` (
`politica` varchar(100)
,`id_activo` varchar(20)
,`fecha_inicio` datetime
,`resultado` enum('Exitoso','Fallido','Incompleto','En Proceso')
,`mensaje_error` text
,`ejecutado_por` varchar(100)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_cambios_seguridad_cuentas`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_cambios_seguridad_cuentas` (
`usuario` varchar(150)
,`sistema` varchar(100)
,`campo` varchar(80)
,`valor_anterior` varchar(300)
,`valor_nuevo` varchar(300)
,`modificado_por` varchar(150)
,`ip_origen` varchar(45)
,`fecha_cambio` datetime
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_consumibles_bajo_stock`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_consumibles_bajo_stock` (
`categoria` varchar(80)
,`nombre` varchar(150)
,`marca` varchar(80)
,`numero_parte` varchar(80)
,`stock_actual` int(11)
,`stock_minimo` int(11)
,`stock_maximo` int(11)
,`unidades_faltantes` bigint(12)
,`ubicacion_almacen` varchar(100)
,`proveedor` varchar(150)
,`costo_unitario` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_garantias_por_vencer`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_garantias_por_vencer` (
`id_activo` varchar(20)
,`tipo_equipo` varchar(60)
,`marca` varchar(80)
,`modelo` varchar(100)
,`usuario_asignado` varchar(150)
,`area` varchar(100)
,`garantia_hasta` date
,`dias_restantes` int(7)
,`proveedor` varchar(150)
,`telefono` varchar(20)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_hist_licencias_completo`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_hist_licencias_completo` (
`id` int(11)
,`software` varchar(150)
,`fabricante` varchar(100)
,`tipo_licencia` enum('OEM','Volumen','Suscripción','Perpetua','Freemium','Open Source')
,`id_activo` varchar(20)
,`usuario` varchar(150)
,`accion` enum('Asignación','Liberación','Renovación','Transferencia','Vencimiento','Compra','Baja')
,`cantidad` int(11)
,`costo` decimal(10,2)
,`registrado_por` varchar(150)
,`fecha_accion` datetime
,`observaciones` varchar(300)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_inventario_completo`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_inventario_completo` (
`id_activo` varchar(20)
,`tipo_equipo` varchar(60)
,`marca` varchar(80)
,`modelo` varchar(100)
,`numero_serie` varchar(100)
,`procesador` varchar(120)
,`ram_gb` smallint(5) unsigned
,`almacenamiento` varchar(120)
,`sistema_operativo` varchar(100)
,`usuario_asignado` varchar(150)
,`area` varchar(100)
,`ubicacion_fisica` varchar(200)
,`rack` varchar(80)
,`unidad_rack` tinyint(4)
,`estado` varchar(50)
,`fecha_compra` date
,`garantia_hasta` date
,`dias_garantia_restantes` int(7)
,`proveedor` varchar(150)
,`costo` decimal(12,2)
,`observaciones` text
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_licencias_alerta`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_licencias_alerta` (
`software` varchar(150)
,`fabricante` varchar(100)
,`tipo_licencia` enum('OEM','Volumen','Suscripción','Perpetua','Freemium','Open Source')
,`cantidad_total` int(11)
,`cantidad_usada` int(11)
,`disponibles` bigint(12)
,`fecha_vencimiento` date
,`dias_para_vencer` int(7)
,`costo_total` decimal(12,2)
,`proveedor` varchar(150)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_prestamos_activos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_prestamos_activos` (
`folio` varchar(20)
,`id_activo` varchar(20)
,`tipo_equipo` varchar(60)
,`marca` varchar(80)
,`modelo` varchar(100)
,`solicitante` varchar(150)
,`area` varchar(100)
,`fecha_prestamo` datetime
,`fecha_devolucion_esperada` date
,`dias_vencido` int(7)
,`estatus` enum('Activo','Devuelto','Vencido','Cancelado')
,`condicion_salida` enum('Excelente','Buena','Regular','Dañada')
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_resumen_auditoria`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_resumen_auditoria` (
`tabla` varchar(80)
,`operacion` enum('INSERT','UPDATE','DELETE')
,`total_cambios` bigint(21)
,`usuarios_distintos` bigint(21)
,`primer_cambio` datetime
,`ultimo_cambio` datetime
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_resumen_general`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_resumen_general` (
`tipo_equipo` varchar(60)
,`total` bigint(21)
,`activos` decimal(22,0)
,`en_reparacion` decimal(22,0)
,`disponibles` decimal(22,0)
,`bajas` decimal(22,0)
,`inversion_total` decimal(34,2)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_tickets_abiertos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_tickets_abiertos` (
`folio` varchar(20)
,`titulo` varchar(200)
,`categoria` varchar(80)
,`prioridad` enum('Crítica','Alta','Media','Baja')
,`estatus` enum('Nuevo','Asignado','En Proceso','Resuelto','Cerrado','Cancelado')
,`solicitante` varchar(150)
,`area` varchar(100)
,`id_activo` varchar(20)
,`tecnico_asignado` varchar(150)
,`fecha_apertura` datetime
,`horas_abierto` bigint(21)
,`sla_horas` tinyint(4)
,`cumplimiento_sla` varchar(11)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_timeline_equipo`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_timeline_equipo` (
`id_activo` varchar(20)
,`tipo_evento` varchar(13)
,`descripcion` mediumtext
,`motivo` varchar(300)
,`responsable` varchar(150)
,`fecha_cambio` datetime
);

-- --------------------------------------------------------

--
-- Estructura para la vista `v_accesos_fallidos`
--
DROP TABLE IF EXISTS `v_accesos_fallidos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_accesos_fallidos`  AS SELECT `ha`.`usuario` AS `usuario`, `ha`.`id_sistema` AS `id_sistema`, `s`.`nombre` AS `sistema`, `ha`.`ip_origen` AS `ip_origen`, count(0) AS `intentos_fallidos`, min(`ha`.`fecha_evento`) AS `primer_intento`, max(`ha`.`fecha_evento`) AS `ultimo_intento` FROM (`hist_accesos` `ha` left join `sistemas` `s` on(`ha`.`id_sistema` = `s`.`id_sistema`)) WHERE `ha`.`resultado` in ('Fallido','Bloqueado') AND `ha`.`fecha_evento` >= current_timestamp() - interval 30 day GROUP BY `ha`.`usuario`, `ha`.`id_sistema`, `s`.`nombre`, `ha`.`ip_origen` HAVING `intentos_fallidos` >= 3 ORDER BY count(0) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_actividad_por_usuario`
--
DROP TABLE IF EXISTS `v_actividad_por_usuario`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_actividad_por_usuario`  AS SELECT `auditoria_general`.`usuario_sistema` AS `usuario`, `auditoria_general`.`tabla` AS `tabla`, `auditoria_general`.`operacion` AS `operacion`, `auditoria_general`.`id_registro` AS `id_registro`, `auditoria_general`.`campo_modificado` AS `campo_modificado`, `auditoria_general`.`valor_anterior` AS `valor_anterior`, `auditoria_general`.`valor_nuevo` AS `valor_nuevo`, `auditoria_general`.`ip_origen` AS `ip_origen`, `auditoria_general`.`fecha_cambio` AS `fecha_cambio` FROM `auditoria_general` ORDER BY `auditoria_general`.`fecha_cambio` DESC LIMIT 0, 500 ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_backups_fallidos`
--
DROP TABLE IF EXISTS `v_backups_fallidos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_backups_fallidos`  AS SELECT `pb`.`nombre` AS `politica`, `rb`.`id_activo` AS `id_activo`, `rb`.`fecha_inicio` AS `fecha_inicio`, `rb`.`resultado` AS `resultado`, `rb`.`mensaje_error` AS `mensaje_error`, `rb`.`ejecutado_por` AS `ejecutado_por` FROM (`registros_backup` `rb` join `politicas_backup` `pb` on(`rb`.`id_politica` = `pb`.`id_politica`)) WHERE `rb`.`resultado` in ('Fallido','Incompleto') AND `rb`.`fecha_inicio` >= current_timestamp() - interval 30 day ORDER BY `rb`.`fecha_inicio` DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_cambios_seguridad_cuentas`
--
DROP TABLE IF EXISTS `v_cambios_seguridad_cuentas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_cambios_seguridad_cuentas`  AS SELECT `hc`.`usuario` AS `usuario`, `s`.`nombre` AS `sistema`, `hc`.`campo` AS `campo`, `hc`.`valor_anterior` AS `valor_anterior`, `hc`.`valor_nuevo` AS `valor_nuevo`, `hc`.`modificado_por` AS `modificado_por`, `hc`.`ip_origen` AS `ip_origen`, `hc`.`fecha_cambio` AS `fecha_cambio` FROM ((`hist_cuentas` `hc` left join `cuentas_acceso` `ca` on(`hc`.`id_cuenta` = `ca`.`id_cuenta`)) left join `sistemas` `s` on(`hc`.`id_sistema` = `s`.`id_sistema`)) WHERE `hc`.`campo` in ('activa','nivel_acceso','mfa_habilitado') ORDER BY `hc`.`fecha_cambio` DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_consumibles_bajo_stock`
--
DROP TABLE IF EXISTS `v_consumibles_bajo_stock`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_consumibles_bajo_stock`  AS SELECT `cc`.`nombre` AS `categoria`, `c`.`nombre` AS `nombre`, `c`.`marca` AS `marca`, `c`.`numero_parte` AS `numero_parte`, `c`.`stock_actual` AS `stock_actual`, `c`.`stock_minimo` AS `stock_minimo`, `c`.`stock_maximo` AS `stock_maximo`, `c`.`stock_minimo`- `c`.`stock_actual` AS `unidades_faltantes`, `c`.`ubicacion_almacen` AS `ubicacion_almacen`, `p`.`nombre` AS `proveedor`, `c`.`costo_unitario` AS `costo_unitario` FROM ((`consumibles` `c` join `categorias_consumible` `cc` on(`c`.`id_categoria` = `cc`.`id_categoria`)) left join `proveedores` `p` on(`c`.`id_proveedor` = `p`.`id_proveedor`)) WHERE `c`.`stock_actual` <= `c`.`stock_minimo` ORDER BY `c`.`stock_minimo`- `c`.`stock_actual` DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_garantias_por_vencer`
--
DROP TABLE IF EXISTS `v_garantias_por_vencer`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_garantias_por_vencer`  AS SELECT `e`.`id_activo` AS `id_activo`, `t`.`nombre` AS `tipo_equipo`, `e`.`marca` AS `marca`, `e`.`modelo` AS `modelo`, `e`.`usuario_asignado` AS `usuario_asignado`, `a`.`nombre` AS `area`, `e`.`garantia_hasta` AS `garantia_hasta`, to_days(`e`.`garantia_hasta`) - to_days(curdate()) AS `dias_restantes`, `p`.`nombre` AS `proveedor`, `p`.`telefono` AS `telefono` FROM (((`equipos` `e` join `tipos_equipo` `t` on(`e`.`id_tipo` = `t`.`id_tipo`)) left join `areas` `a` on(`e`.`id_area` = `a`.`id_area`)) left join `proveedores` `p` on(`e`.`id_proveedor` = `p`.`id_proveedor`)) WHERE `e`.`garantia_hasta` between curdate() and curdate() + interval 90 day ORDER BY `e`.`garantia_hasta` ASC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_hist_licencias_completo`
--
DROP TABLE IF EXISTS `v_hist_licencias_completo`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_hist_licencias_completo`  AS SELECT `hl`.`id` AS `id`, `sw`.`nombre` AS `software`, `sw`.`fabricante` AS `fabricante`, `l`.`tipo_licencia` AS `tipo_licencia`, `hl`.`id_activo` AS `id_activo`, `hl`.`usuario` AS `usuario`, `hl`.`accion` AS `accion`, `hl`.`cantidad` AS `cantidad`, `hl`.`costo` AS `costo`, `hl`.`usuario_sistema` AS `registrado_por`, `hl`.`fecha_accion` AS `fecha_accion`, `hl`.`observaciones` AS `observaciones` FROM ((`hist_licencias` `hl` join `licencias` `l` on(`hl`.`id_licencia` = `l`.`id_licencia`)) join `software` `sw` on(`l`.`id_software` = `sw`.`id_software`)) ORDER BY `hl`.`fecha_accion` DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_inventario_completo`
--
DROP TABLE IF EXISTS `v_inventario_completo`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_inventario_completo`  AS SELECT `e`.`id_activo` AS `id_activo`, `t`.`nombre` AS `tipo_equipo`, `e`.`marca` AS `marca`, `e`.`modelo` AS `modelo`, `e`.`numero_serie` AS `numero_serie`, `e`.`procesador` AS `procesador`, `e`.`ram_gb` AS `ram_gb`, `e`.`almacenamiento` AS `almacenamiento`, `e`.`sistema_operativo` AS `sistema_operativo`, `e`.`usuario_asignado` AS `usuario_asignado`, `a`.`nombre` AS `area`, `e`.`ubicacion_fisica` AS `ubicacion_fisica`, `r`.`nombre` AS `rack`, `e`.`unidad_rack` AS `unidad_rack`, `s`.`nombre` AS `estado`, `e`.`fecha_compra` AS `fecha_compra`, `e`.`garantia_hasta` AS `garantia_hasta`, to_days(`e`.`garantia_hasta`) - to_days(curdate()) AS `dias_garantia_restantes`, `p`.`nombre` AS `proveedor`, `e`.`costo` AS `costo`, `e`.`observaciones` AS `observaciones` FROM (((((`equipos` `e` join `tipos_equipo` `t` on(`e`.`id_tipo` = `t`.`id_tipo`)) join `estados_equipo` `s` on(`e`.`id_estado` = `s`.`id_estado`)) left join `areas` `a` on(`e`.`id_area` = `a`.`id_area`)) left join `proveedores` `p` on(`e`.`id_proveedor` = `p`.`id_proveedor`)) left join `racks` `r` on(`e`.`id_rack` = `r`.`id_rack`)) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_licencias_alerta`
--
DROP TABLE IF EXISTS `v_licencias_alerta`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_licencias_alerta`  AS SELECT `sw`.`nombre` AS `software`, `sw`.`fabricante` AS `fabricante`, `l`.`tipo_licencia` AS `tipo_licencia`, `l`.`cantidad_total` AS `cantidad_total`, `l`.`cantidad_usada` AS `cantidad_usada`, `l`.`cantidad_total`- `l`.`cantidad_usada` AS `disponibles`, `l`.`fecha_vencimiento` AS `fecha_vencimiento`, to_days(`l`.`fecha_vencimiento`) - to_days(curdate()) AS `dias_para_vencer`, `l`.`costo_total` AS `costo_total`, `p`.`nombre` AS `proveedor` FROM ((`licencias` `l` join `software` `sw` on(`l`.`id_software` = `sw`.`id_software`)) left join `proveedores` `p` on(`l`.`id_proveedor` = `p`.`id_proveedor`)) WHERE `l`.`fecha_vencimiento` <= curdate() + interval 90 day OR `l`.`cantidad_usada` >= `l`.`cantidad_total` ORDER BY `l`.`fecha_vencimiento` ASC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_prestamos_activos`
--
DROP TABLE IF EXISTS `v_prestamos_activos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prestamos_activos`  AS SELECT `pr`.`folio` AS `folio`, `pr`.`id_activo` AS `id_activo`, `t`.`nombre` AS `tipo_equipo`, `e`.`marca` AS `marca`, `e`.`modelo` AS `modelo`, `pr`.`solicitante` AS `solicitante`, `a`.`nombre` AS `area`, `pr`.`fecha_prestamo` AS `fecha_prestamo`, `pr`.`fecha_devolucion_esperada` AS `fecha_devolucion_esperada`, to_days(curdate()) - to_days(`pr`.`fecha_devolucion_esperada`) AS `dias_vencido`, `pr`.`estatus` AS `estatus`, `pr`.`condicion_salida` AS `condicion_salida` FROM (((`prestamos` `pr` join `equipos` `e` on(`pr`.`id_activo` = `e`.`id_activo`)) join `tipos_equipo` `t` on(`e`.`id_tipo` = `t`.`id_tipo`)) left join `areas` `a` on(`pr`.`id_area` = `a`.`id_area`)) WHERE `pr`.`estatus` in ('Activo','Vencido') ORDER BY `pr`.`fecha_devolucion_esperada` ASC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_resumen_auditoria`
--
DROP TABLE IF EXISTS `v_resumen_auditoria`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_resumen_auditoria`  AS SELECT `auditoria_general`.`tabla` AS `tabla`, `auditoria_general`.`operacion` AS `operacion`, count(0) AS `total_cambios`, count(distinct `auditoria_general`.`usuario_sistema`) AS `usuarios_distintos`, min(`auditoria_general`.`fecha_cambio`) AS `primer_cambio`, max(`auditoria_general`.`fecha_cambio`) AS `ultimo_cambio` FROM `auditoria_general` WHERE `auditoria_general`.`fecha_cambio` >= current_timestamp() - interval 30 day GROUP BY `auditoria_general`.`tabla`, `auditoria_general`.`operacion` ORDER BY count(0) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_resumen_general`
--
DROP TABLE IF EXISTS `v_resumen_general`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_resumen_general`  AS SELECT `t`.`nombre` AS `tipo_equipo`, count(0) AS `total`, sum(case when `s`.`nombre` = 'Activo' then 1 else 0 end) AS `activos`, sum(case when `s`.`nombre` = 'En Reparación' then 1 else 0 end) AS `en_reparacion`, sum(case when `s`.`nombre` = 'Disponible' then 1 else 0 end) AS `disponibles`, sum(case when `s`.`nombre` = 'Dado de Baja' then 1 else 0 end) AS `bajas`, coalesce(sum(`e`.`costo`),0) AS `inversion_total` FROM ((`equipos` `e` join `tipos_equipo` `t` on(`e`.`id_tipo` = `t`.`id_tipo`)) join `estados_equipo` `s` on(`e`.`id_estado` = `s`.`id_estado`)) GROUP BY `t`.`id_tipo`, `t`.`nombre` ORDER BY count(0) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_tickets_abiertos`
--
DROP TABLE IF EXISTS `v_tickets_abiertos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_tickets_abiertos`  AS SELECT `t`.`folio` AS `folio`, `t`.`titulo` AS `titulo`, `ct`.`nombre` AS `categoria`, `t`.`prioridad` AS `prioridad`, `t`.`estatus` AS `estatus`, `t`.`solicitante` AS `solicitante`, `a`.`nombre` AS `area`, `t`.`id_activo` AS `id_activo`, `t`.`tecnico_asignado` AS `tecnico_asignado`, `t`.`fecha_apertura` AS `fecha_apertura`, timestampdiff(HOUR,`t`.`fecha_apertura`,current_timestamp()) AS `horas_abierto`, `t`.`sla_horas` AS `sla_horas`, CASE WHEN timestampdiff(HOUR,`t`.`fecha_apertura`,current_timestamp()) > `t`.`sla_horas` THEN 'SLA VENCIDO' ELSE 'En tiempo' END AS `cumplimiento_sla` FROM ((`tickets` `t` join `categorias_ticket` `ct` on(`t`.`id_categoria` = `ct`.`id_categoria`)) left join `areas` `a` on(`t`.`id_area` = `a`.`id_area`)) WHERE `t`.`estatus` not in ('Resuelto','Cerrado','Cancelado') ORDER BY field(`t`.`prioridad`,'Crítica','Alta','Media','Baja') ASC, `t`.`fecha_apertura` ASC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_timeline_equipo`
--
DROP TABLE IF EXISTS `v_timeline_equipo`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_timeline_equipo`  AS SELECT `hist_estados_equipo`.`id_activo` AS `id_activo`, 'Estado' AS `tipo_evento`, concat('Estado: ',`hist_estados_equipo`.`estado_anterior`,' → ',`hist_estados_equipo`.`estado_nuevo`) AS `descripcion`, `hist_estados_equipo`.`motivo` AS `motivo`, `hist_estados_equipo`.`usuario_sistema` AS `responsable`, `hist_estados_equipo`.`fecha_cambio` AS `fecha_cambio` FROM `hist_estados_equipo`union all select `historial_asignaciones`.`id_activo` AS `id_activo`,'Asignación' AS `tipo_evento`,concat('Usuario: ',coalesce(`historial_asignaciones`.`usuario_anterior`,'—'),' → ',coalesce(`historial_asignaciones`.`usuario_nuevo`,'—')) AS `descripcion`,`historial_asignaciones`.`motivo` AS `motivo`,`historial_asignaciones`.`registrado_por` AS `responsable`,`historial_asignaciones`.`fecha_cambio` AS `fecha_cambio` from `historial_asignaciones` union all select `mantenimientos`.`id_activo` AS `id_activo`,'Mantenimiento' AS `tipo_evento`,concat('[',`mantenimientos`.`tipo`,'] ',coalesce(`mantenimientos`.`descripcion`,'')) AS `descripcion`,`mantenimientos`.`estatus` AS `motivo`,`mantenimientos`.`tecnico` AS `responsable`,cast(`mantenimientos`.`fecha_inicio` as datetime) AS `fecha_cambio` from `mantenimientos` union all select `tickets`.`id_activo` AS `id_activo`,'Ticket' AS `tipo_evento`,concat('[',`tickets`.`prioridad`,'] ',`tickets`.`titulo`) AS `descripcion`,`tickets`.`estatus` AS `motivo`,`tickets`.`tecnico_asignado` AS `responsable`,`tickets`.`fecha_apertura` AS `fecha_cambio` from `tickets` where `tickets`.`id_activo` is not null order by `fecha_cambio` desc  ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id_area`),
  ADD UNIQUE KEY `uq_area` (`nombre`);

--
-- Indices de la tabla `auditoria_general`
--
ALTER TABLE `auditoria_general`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_aud_tabla` (`tabla`),
  ADD KEY `idx_aud_op` (`operacion`),
  ADD KEY `idx_aud_usuario` (`usuario_sistema`),
  ADD KEY `idx_aud_fecha` (`fecha_cambio`),
  ADD KEY `idx_aud_id_reg` (`id_registro`);

--
-- Indices de la tabla `categorias_consumible`
--
ALTER TABLE `categorias_consumible`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `categorias_ticket`
--
ALTER TABLE `categorias_ticket`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `comentarios_ticket`
--
ALTER TABLE `comentarios_ticket`
  ADD PRIMARY KEY (`id_comentario`),
  ADD KEY `fk_com_ticket` (`id_ticket`);

--
-- Indices de la tabla `consumibles`
--
ALTER TABLE `consumibles`
  ADD PRIMARY KEY (`id_consumible`),
  ADD KEY `fk_con_categoria` (`id_categoria`),
  ADD KEY `fk_con_proveedor` (`id_proveedor`);

--
-- Indices de la tabla `cuentas_acceso`
--
ALTER TABLE `cuentas_acceso`
  ADD PRIMARY KEY (`id_cuenta`),
  ADD KEY `fk_acc_sistema` (`id_sistema`),
  ADD KEY `fk_acc_area` (`id_area`),
  ADD KEY `fk_acc_equipo` (`id_activo`);

--
-- Indices de la tabla `direcciones_ip`
--
ALTER TABLE `direcciones_ip`
  ADD PRIMARY KEY (`id_ip`),
  ADD UNIQUE KEY `uq_ip` (`direccion_ip`),
  ADD KEY `idx_ip_activo` (`id_activo`),
  ADD KEY `idx_ip_vlan` (`id_vlan`);

--
-- Indices de la tabla `dispositivos_moviles`
--
ALTER TABLE `dispositivos_moviles`
  ADD PRIMARY KEY (`id_movil`),
  ADD UNIQUE KEY `uq_imei` (`imei`),
  ADD KEY `fk_mov_area` (`id_area`),
  ADD KEY `fk_mov_estado` (`id_estado`),
  ADD KEY `fk_mov_proveedor` (`id_proveedor`);

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD PRIMARY KEY (`id_activo`),
  ADD KEY `fk_eq_proveedor` (`id_proveedor`),
  ADD KEY `idx_eq_tipo` (`id_tipo`),
  ADD KEY `idx_eq_estado` (`id_estado`),
  ADD KEY `idx_eq_area` (`id_area`),
  ADD KEY `idx_eq_usuario` (`usuario_asignado`),
  ADD KEY `fk_eq_rack` (`id_rack`);

--
-- Indices de la tabla `estados_equipo`
--
ALTER TABLE `estados_equipo`
  ADD PRIMARY KEY (`id_estado`),
  ADD UNIQUE KEY `uq_estado` (`nombre`);

--
-- Indices de la tabla `historial_asignaciones`
--
ALTER TABLE `historial_asignaciones`
  ADD PRIMARY KEY (`id_historial`),
  ADD KEY `fk_hist_activo` (`id_activo`),
  ADD KEY `fk_hist_area_ant` (`area_anterior`),
  ADD KEY `fk_hist_area_new` (`area_nueva`);

--
-- Indices de la tabla `hist_accesos`
--
ALTER TABLE `hist_accesos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hacc_usuario` (`usuario`),
  ADD KEY `idx_hacc_sistema` (`id_sistema`),
  ADD KEY `idx_hacc_evento` (`tipo_evento`),
  ADD KEY `idx_hacc_fecha` (`fecha_evento`),
  ADD KEY `idx_hacc_resultado` (`resultado`),
  ADD KEY `fk_hacc_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `hist_configuracion_red`
--
ALTER TABLE `hist_configuracion_red`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hred_activo` (`id_activo`),
  ADD KEY `idx_hred_fecha` (`fecha_cambio`);

--
-- Indices de la tabla `hist_consumibles`
--
ALTER TABLE `hist_consumibles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hcon_consumible` (`id_consumible`);

--
-- Indices de la tabla `hist_cuentas`
--
ALTER TABLE `hist_cuentas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hcta_cuenta` (`id_cuenta`),
  ADD KEY `idx_hcta_usuario` (`usuario`),
  ADD KEY `idx_hcta_fecha` (`fecha_cambio`);

--
-- Indices de la tabla `hist_estados_equipo`
--
ALTER TABLE `hist_estados_equipo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hest_activo` (`id_activo`),
  ADD KEY `idx_hest_fecha` (`fecha_cambio`);

--
-- Indices de la tabla `hist_ips`
--
ALTER TABLE `hist_ips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hip_ip` (`direccion_ip`),
  ADD KEY `idx_hip_activo` (`id_activo_nuevo`),
  ADD KEY `idx_hip_fecha` (`fecha_cambio`);

--
-- Indices de la tabla `hist_licencias`
--
ALTER TABLE `hist_licencias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hlic_licencia` (`id_licencia`),
  ADD KEY `idx_hlic_activo` (`id_activo`),
  ADD KEY `idx_hlic_fecha` (`fecha_accion`);

--
-- Indices de la tabla `hist_moviles`
--
ALTER TABLE `hist_moviles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hmov_movil` (`id_movil`);

--
-- Indices de la tabla `hist_tickets`
--
ALTER TABLE `hist_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_htkt_ticket` (`id_ticket`),
  ADD KEY `idx_htkt_fecha` (`fecha_cambio`);

--
-- Indices de la tabla `licencias`
--
ALTER TABLE `licencias`
  ADD PRIMARY KEY (`id_licencia`),
  ADD KEY `fk_lic_proveedor` (`id_proveedor`),
  ADD KEY `idx_lic_software` (`id_software`),
  ADD KEY `idx_lic_vencimiento` (`fecha_vencimiento`);

--
-- Indices de la tabla `licencias_equipos`
--
ALTER TABLE `licencias_equipos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_leq_licencia` (`id_licencia`),
  ADD KEY `fk_leq_equipo` (`id_activo`);

--
-- Indices de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id_mantenimiento`),
  ADD UNIQUE KEY `uq_folio_mant` (`folio`),
  ADD KEY `fk_mant_activo` (`id_activo`);

--
-- Indices de la tabla `mantenimientos_programados`
--
ALTER TABLE `mantenimientos_programados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `movimientos_stock`
--
ALTER TABLE `movimientos_stock`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `fk_mov_consumible` (`id_consumible`),
  ADD KEY `fk_mov_area2` (`id_area`),
  ADD KEY `fk_mov_equipo2` (`id_activo`);

--
-- Indices de la tabla `politicas_backup`
--
ALTER TABLE `politicas_backup`
  ADD PRIMARY KEY (`id_politica`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id_prestamo`),
  ADD UNIQUE KEY `uq_folio_prestamo` (`folio`),
  ADD KEY `fk_prest_equipo` (`id_activo`),
  ADD KEY `fk_prest_area` (`id_area`);

--
-- Indices de la tabla `prog_mant_ejecuciones`
--
ALTER TABLE `prog_mant_ejecuciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pme2_prog` (`id_programa`),
  ADD KEY `fk_pme2_mant` (`id_mantenimiento`);

--
-- Indices de la tabla `prog_mant_equipos`
--
ALTER TABLE `prog_mant_equipos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pme_prog` (`id_programa`),
  ADD KEY `fk_pme_activo` (`id_activo`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `racks`
--
ALTER TABLE `racks`
  ADD PRIMARY KEY (`id_rack`),
  ADD KEY `fk_rack_ubicacion` (`id_ubicacion`);

--
-- Indices de la tabla `registros_backup`
--
ALTER TABLE `registros_backup`
  ADD PRIMARY KEY (`id_backup`),
  ADD KEY `fk_bkp_politica` (`id_politica`),
  ADD KEY `fk_bkp_equipo` (`id_activo`);

--
-- Indices de la tabla `sistemas`
--
ALTER TABLE `sistemas`
  ADD PRIMARY KEY (`id_sistema`);

--
-- Indices de la tabla `software`
--
ALTER TABLE `software`
  ADD PRIMARY KEY (`id_software`);

--
-- Indices de la tabla `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id_ticket`),
  ADD UNIQUE KEY `uq_folio_ticket` (`folio`),
  ADD KEY `fk_tkt_categoria` (`id_categoria`),
  ADD KEY `fk_tkt_area` (`id_area`),
  ADD KEY `fk_tkt_equipo` (`id_activo`),
  ADD KEY `idx_tkt_estatus` (`estatus`),
  ADD KEY `idx_tkt_prioridad` (`prioridad`),
  ADD KEY `idx_tkt_tecnico` (`tecnico_asignado`);

--
-- Indices de la tabla `tipos_equipo`
--
ALTER TABLE `tipos_equipo`
  ADD PRIMARY KEY (`id_tipo`),
  ADD UNIQUE KEY `uq_tipo_nombre` (`nombre`);

--
-- Indices de la tabla `ubicaciones_dc`
--
ALTER TABLE `ubicaciones_dc`
  ADD PRIMARY KEY (`id_ubicacion`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_username` (`username`),
  ADD UNIQUE KEY `uq_email` (`email`);

--
-- Indices de la tabla `vlans`
--
ALTER TABLE `vlans`
  ADD PRIMARY KEY (`id_vlan`),
  ADD UNIQUE KEY `uq_vlan_num` (`numero_vlan`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `areas`
--
ALTER TABLE `areas`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `auditoria_general`
--
ALTER TABLE `auditoria_general`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `categorias_consumible`
--
ALTER TABLE `categorias_consumible`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `categorias_ticket`
--
ALTER TABLE `categorias_ticket`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `comentarios_ticket`
--
ALTER TABLE `comentarios_ticket`
  MODIFY `id_comentario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `consumibles`
--
ALTER TABLE `consumibles`
  MODIFY `id_consumible` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `cuentas_acceso`
--
ALTER TABLE `cuentas_acceso`
  MODIFY `id_cuenta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `direcciones_ip`
--
ALTER TABLE `direcciones_ip`
  MODIFY `id_ip` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `dispositivos_moviles`
--
ALTER TABLE `dispositivos_moviles`
  MODIFY `id_movil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `estados_equipo`
--
ALTER TABLE `estados_equipo`
  MODIFY `id_estado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `historial_asignaciones`
--
ALTER TABLE `historial_asignaciones`
  MODIFY `id_historial` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hist_accesos`
--
ALTER TABLE `hist_accesos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `hist_configuracion_red`
--
ALTER TABLE `hist_configuracion_red`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `hist_consumibles`
--
ALTER TABLE `hist_consumibles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hist_cuentas`
--
ALTER TABLE `hist_cuentas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hist_estados_equipo`
--
ALTER TABLE `hist_estados_equipo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hist_ips`
--
ALTER TABLE `hist_ips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hist_licencias`
--
ALTER TABLE `hist_licencias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hist_moviles`
--
ALTER TABLE `hist_moviles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `hist_tickets`
--
ALTER TABLE `hist_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `licencias`
--
ALTER TABLE `licencias`
  MODIFY `id_licencia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `licencias_equipos`
--
ALTER TABLE `licencias_equipos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id_mantenimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `mantenimientos_programados`
--
ALTER TABLE `mantenimientos_programados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `movimientos_stock`
--
ALTER TABLE `movimientos_stock`
  MODIFY `id_movimiento` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `politicas_backup`
--
ALTER TABLE `politicas_backup`
  MODIFY `id_politica` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id_prestamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `prog_mant_ejecuciones`
--
ALTER TABLE `prog_mant_ejecuciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `prog_mant_equipos`
--
ALTER TABLE `prog_mant_equipos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `racks`
--
ALTER TABLE `racks`
  MODIFY `id_rack` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `registros_backup`
--
ALTER TABLE `registros_backup`
  MODIFY `id_backup` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `sistemas`
--
ALTER TABLE `sistemas`
  MODIFY `id_sistema` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `software`
--
ALTER TABLE `software`
  MODIFY `id_software` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id_ticket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tipos_equipo`
--
ALTER TABLE `tipos_equipo`
  MODIFY `id_tipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `ubicaciones_dc`
--
ALTER TABLE `ubicaciones_dc`
  MODIFY `id_ubicacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `vlans`
--
ALTER TABLE `vlans`
  MODIFY `id_vlan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comentarios_ticket`
--
ALTER TABLE `comentarios_ticket`
  ADD CONSTRAINT `fk_com_ticket` FOREIGN KEY (`id_ticket`) REFERENCES `tickets` (`id_ticket`);

--
-- Filtros para la tabla `consumibles`
--
ALTER TABLE `consumibles`
  ADD CONSTRAINT `fk_con_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_consumible` (`id_categoria`),
  ADD CONSTRAINT `fk_con_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`);

--
-- Filtros para la tabla `cuentas_acceso`
--
ALTER TABLE `cuentas_acceso`
  ADD CONSTRAINT `fk_acc_area` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_acc_equipo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`),
  ADD CONSTRAINT `fk_acc_sistema` FOREIGN KEY (`id_sistema`) REFERENCES `sistemas` (`id_sistema`);

--
-- Filtros para la tabla `direcciones_ip`
--
ALTER TABLE `direcciones_ip`
  ADD CONSTRAINT `fk_ip_equipo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`),
  ADD CONSTRAINT `fk_ip_vlan` FOREIGN KEY (`id_vlan`) REFERENCES `vlans` (`id_vlan`);

--
-- Filtros para la tabla `dispositivos_moviles`
--
ALTER TABLE `dispositivos_moviles`
  ADD CONSTRAINT `fk_mov_area` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_mov_estado` FOREIGN KEY (`id_estado`) REFERENCES `estados_equipo` (`id_estado`),
  ADD CONSTRAINT `fk_mov_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`);

--
-- Filtros para la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD CONSTRAINT `fk_eq_area` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_eq_estado` FOREIGN KEY (`id_estado`) REFERENCES `estados_equipo` (`id_estado`),
  ADD CONSTRAINT `fk_eq_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`),
  ADD CONSTRAINT `fk_eq_rack` FOREIGN KEY (`id_rack`) REFERENCES `racks` (`id_rack`),
  ADD CONSTRAINT `fk_eq_tipo` FOREIGN KEY (`id_tipo`) REFERENCES `tipos_equipo` (`id_tipo`);

--
-- Filtros para la tabla `historial_asignaciones`
--
ALTER TABLE `historial_asignaciones`
  ADD CONSTRAINT `fk_hist_activo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`),
  ADD CONSTRAINT `fk_hist_area_ant` FOREIGN KEY (`area_anterior`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_hist_area_new` FOREIGN KEY (`area_nueva`) REFERENCES `areas` (`id_area`);

--
-- Filtros para la tabla `hist_accesos`
--
ALTER TABLE `hist_accesos`
  ADD CONSTRAINT `fk_hacc_cuenta` FOREIGN KEY (`id_cuenta`) REFERENCES `cuentas_acceso` (`id_cuenta`),
  ADD CONSTRAINT `fk_hacc_sistema` FOREIGN KEY (`id_sistema`) REFERENCES `sistemas` (`id_sistema`);

--
-- Filtros para la tabla `hist_configuracion_red`
--
ALTER TABLE `hist_configuracion_red`
  ADD CONSTRAINT `fk_hred_activo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`);

--
-- Filtros para la tabla `hist_consumibles`
--
ALTER TABLE `hist_consumibles`
  ADD CONSTRAINT `fk_hcon_consumible` FOREIGN KEY (`id_consumible`) REFERENCES `consumibles` (`id_consumible`);

--
-- Filtros para la tabla `hist_cuentas`
--
ALTER TABLE `hist_cuentas`
  ADD CONSTRAINT `fk_hcta_cuenta` FOREIGN KEY (`id_cuenta`) REFERENCES `cuentas_acceso` (`id_cuenta`);

--
-- Filtros para la tabla `hist_estados_equipo`
--
ALTER TABLE `hist_estados_equipo`
  ADD CONSTRAINT `fk_hest_activo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`);

--
-- Filtros para la tabla `hist_licencias`
--
ALTER TABLE `hist_licencias`
  ADD CONSTRAINT `fk_hlic_licencia` FOREIGN KEY (`id_licencia`) REFERENCES `licencias` (`id_licencia`);

--
-- Filtros para la tabla `hist_moviles`
--
ALTER TABLE `hist_moviles`
  ADD CONSTRAINT `fk_hmov_movil` FOREIGN KEY (`id_movil`) REFERENCES `dispositivos_moviles` (`id_movil`);

--
-- Filtros para la tabla `hist_tickets`
--
ALTER TABLE `hist_tickets`
  ADD CONSTRAINT `fk_htkt_ticket` FOREIGN KEY (`id_ticket`) REFERENCES `tickets` (`id_ticket`);

--
-- Filtros para la tabla `licencias`
--
ALTER TABLE `licencias`
  ADD CONSTRAINT `fk_lic_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`),
  ADD CONSTRAINT `fk_lic_software` FOREIGN KEY (`id_software`) REFERENCES `software` (`id_software`);

--
-- Filtros para la tabla `licencias_equipos`
--
ALTER TABLE `licencias_equipos`
  ADD CONSTRAINT `fk_leq_equipo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`),
  ADD CONSTRAINT `fk_leq_licencia` FOREIGN KEY (`id_licencia`) REFERENCES `licencias` (`id_licencia`);

--
-- Filtros para la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD CONSTRAINT `fk_mant_activo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`);

--
-- Filtros para la tabla `movimientos_stock`
--
ALTER TABLE `movimientos_stock`
  ADD CONSTRAINT `fk_mov_area2` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_mov_consumible` FOREIGN KEY (`id_consumible`) REFERENCES `consumibles` (`id_consumible`),
  ADD CONSTRAINT `fk_mov_equipo2` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`);

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `fk_prest_area` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_prest_equipo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`);

--
-- Filtros para la tabla `prog_mant_ejecuciones`
--
ALTER TABLE `prog_mant_ejecuciones`
  ADD CONSTRAINT `fk_pme2_mant` FOREIGN KEY (`id_mantenimiento`) REFERENCES `mantenimientos` (`id_mantenimiento`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pme2_prog` FOREIGN KEY (`id_programa`) REFERENCES `mantenimientos_programados` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `prog_mant_equipos`
--
ALTER TABLE `prog_mant_equipos`
  ADD CONSTRAINT `fk_pme_activo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`),
  ADD CONSTRAINT `fk_pme_prog` FOREIGN KEY (`id_programa`) REFERENCES `mantenimientos_programados` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `racks`
--
ALTER TABLE `racks`
  ADD CONSTRAINT `fk_rack_ubicacion` FOREIGN KEY (`id_ubicacion`) REFERENCES `ubicaciones_dc` (`id_ubicacion`);

--
-- Filtros para la tabla `registros_backup`
--
ALTER TABLE `registros_backup`
  ADD CONSTRAINT `fk_bkp_equipo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`),
  ADD CONSTRAINT `fk_bkp_politica` FOREIGN KEY (`id_politica`) REFERENCES `politicas_backup` (`id_politica`);

--
-- Filtros para la tabla `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `fk_tkt_area` FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`),
  ADD CONSTRAINT `fk_tkt_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_ticket` (`id_categoria`),
  ADD CONSTRAINT `fk_tkt_equipo` FOREIGN KEY (`id_activo`) REFERENCES `equipos` (`id_activo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
