-- ============================================================
--  MÓDULO: HISTORIALES COMPLETOS + AUDITORÍA — ÁREA DE TI
--  Complemento de: inventario_ti_completo.sql
--  Motor:  MySQL / MariaDB
--  Fecha:  2026-03-09
-- ============================================================
--  CONTENIDO:
--    1.  Historial de cambios de estado de equipos
--    2.  Historial de IPs por equipo
--    3.  Historial de licencias (asignación / liberación)
--    4.  Historial de contraseñas y accesos
--    5.  Log de auditoría general (todas las tablas)
--    6.  Historial de cambios en tickets
--    7.  Historial de cambios en dispositivos móviles
--    8.  Historial de inventario de consumibles
--    9.  Historial de configuración de red
--   10.  Historial de cambios en cuentas de acceso
--   11.  TRIGGERS automáticos
--   12.  Vistas de auditoría
-- ============================================================

USE inventario_ti;

-- ============================================================
--  1. HISTORIAL DE CAMBIOS DE ESTADO — EQUIPOS
-- ============================================================
-- Registra CADA cambio de estado de cualquier equipo:
-- quién lo cambió, cuándo, de qué estado a cuál y por qué.

CREATE TABLE IF NOT EXISTS hist_estados_equipo (
    id              INT          NOT NULL AUTO_INCREMENT,
    id_activo       VARCHAR(20)  NOT NULL,
    estado_anterior VARCHAR(50),
    estado_nuevo    VARCHAR(50)  NOT NULL,
    fecha_cambio    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    usuario_sistema VARCHAR(150),           -- usuario que hizo el cambio
    ip_origen       VARCHAR(45),
    motivo          VARCHAR(300),
    ticket_relacionado VARCHAR(20),         -- folio del ticket si aplica
    PRIMARY KEY (id),
    INDEX idx_hest_activo (id_activo),
    INDEX idx_hest_fecha  (fecha_cambio),
    CONSTRAINT fk_hest_activo FOREIGN KEY (id_activo) REFERENCES equipos(id_activo)
);


-- ============================================================
--  2. HISTORIAL DE IPs POR EQUIPO
-- ============================================================
-- Cada vez que una IP cambia de equipo o de estado queda registrado.

CREATE TABLE IF NOT EXISTS hist_ips (
    id               INT          NOT NULL AUTO_INCREMENT,
    direccion_ip     VARCHAR(45)  NOT NULL,
    id_activo_ant    VARCHAR(20),
    id_activo_nuevo  VARCHAR(20),
    id_vlan          INT,
    hostname_anterior VARCHAR(150),
    hostname_nuevo   VARCHAR(150),
    mac_anterior     VARCHAR(17),
    mac_nueva        VARCHAR(17),
    tipo_cambio      ENUM('Asignación','Liberación','Reasignación','Cambio VLAN',
                          'Cambio Hostname','Cambio MAC','Otro') NOT NULL,
    fecha_cambio     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    usuario_sistema  VARCHAR(150),
    ip_origen        VARCHAR(45),
    motivo           VARCHAR(300),
    PRIMARY KEY (id),
    INDEX idx_hip_ip     (direccion_ip),
    INDEX idx_hip_activo (id_activo_nuevo),
    INDEX idx_hip_fecha  (fecha_cambio)
);


-- ============================================================
--  3. HISTORIAL DE LICENCIAS
-- ============================================================
-- Registra a qué equipo / usuario se asignó o liberó cada licencia.

CREATE TABLE IF NOT EXISTS hist_licencias (
    id              INT          NOT NULL AUTO_INCREMENT,
    id_licencia     INT          NOT NULL,
    id_activo       VARCHAR(20),
    usuario         VARCHAR(150),
    accion          ENUM('Asignación','Liberación','Renovación','Transferencia',
                         'Vencimiento','Compra','Baja') NOT NULL,
    fecha_accion    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cantidad        INT          NOT NULL DEFAULT 1,
    costo           DECIMAL(10,2),
    usuario_sistema VARCHAR(150),
    ip_origen       VARCHAR(45),
    observaciones   VARCHAR(300),
    PRIMARY KEY (id),
    INDEX idx_hlic_licencia (id_licencia),
    INDEX idx_hlic_activo   (id_activo),
    INDEX idx_hlic_fecha    (fecha_accion),
    CONSTRAINT fk_hlic_licencia FOREIGN KEY (id_licencia) REFERENCES licencias(id_licencia)
);


-- ============================================================
--  4. HISTORIAL DE CONTRASEÑAS Y ACCESOS
-- ============================================================
-- Registra cambios de credenciales, bloqueos, reinicios y accesos fallidos.
-- NOTA: nunca almacenar contraseñas en texto claro.

CREATE TABLE IF NOT EXISTS hist_accesos (
    id              INT          NOT NULL AUTO_INCREMENT,
    id_cuenta       INT,
    usuario         VARCHAR(150) NOT NULL,
    id_sistema      INT,
    tipo_evento     ENUM('Creación de cuenta','Cambio de contraseña','Reinicio de contraseña',
                         'Bloqueo','Desbloqueo','Habilitación MFA','Deshabilit. MFA',
                         'Cambio de rol','Acceso fallido','Sesión iniciada','Sesión cerrada',
                         'Cuenta desactivada','Cuenta eliminada','Cambio de email',
                         'Permiso otorgado','Permiso revocado') NOT NULL,
    resultado       ENUM('Exitoso','Fallido','Bloqueado') NOT NULL DEFAULT 'Exitoso',
    ip_origen       VARCHAR(45),
    dispositivo     VARCHAR(150),           -- desde qué equipo se hizo el acceso
    ubicacion       VARCHAR(100),           -- ciudad/país si está disponible
    ejecutado_por   VARCHAR(150),           -- admin que realizó el cambio (si aplica)
    fecha_evento    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notas           VARCHAR(300),
    PRIMARY KEY (id),
    INDEX idx_hacc_usuario  (usuario),
    INDEX idx_hacc_sistema  (id_sistema),
    INDEX idx_hacc_evento   (tipo_evento),
    INDEX idx_hacc_fecha    (fecha_evento),
    INDEX idx_hacc_resultado(resultado),
    CONSTRAINT fk_hacc_cuenta  FOREIGN KEY (id_cuenta)  REFERENCES cuentas_acceso(id_cuenta),
    CONSTRAINT fk_hacc_sistema FOREIGN KEY (id_sistema) REFERENCES sistemas(id_sistema)
);

-- Datos de ejemplo
INSERT INTO hist_accesos (usuario, id_sistema, tipo_evento, resultado, ip_origen, ejecutado_por, fecha_evento) VALUES
    ('ana.garcia',   1, 'Creación de cuenta',    'Exitoso', '192.168.10.1',  'carlos.lopez', '2023-03-15 10:00:00'),
    ('ana.garcia',   3, 'Habilitación MFA',       'Exitoso', '192.168.10.22', 'ana.garcia',   '2023-04-01 11:30:00'),
    ('maria.torres', 1, 'Cambio de contraseña',   'Exitoso', '192.168.10.23', 'maria.torres', '2025-01-10 09:15:00'),
    ('pedro.ramirez',1, 'Acceso fallido',          'Fallido', '192.168.10.30', NULL,           '2026-02-20 08:05:00'),
    ('pedro.ramirez',1, 'Acceso fallido',          'Fallido', '192.168.10.30', NULL,           '2026-02-20 08:05:32'),
    ('pedro.ramirez',1, 'Bloqueo',                 'Bloqueado','192.168.10.30',NULL,           '2026-02-20 08:05:45'),
    ('pedro.ramirez',1, 'Desbloqueo',              'Exitoso', '192.168.1.1',  'carlos.lopez', '2026-02-20 09:00:00');


-- ============================================================
--  5. LOG DE AUDITORÍA GENERAL
-- ============================================================
-- Tabla central que registra INSERT / UPDATE / DELETE en
-- cualquier tabla crítica del sistema.

CREATE TABLE IF NOT EXISTS auditoria_general (
    id              BIGINT       NOT NULL AUTO_INCREMENT,
    tabla           VARCHAR(80)  NOT NULL,
    operacion       ENUM('INSERT','UPDATE','DELETE') NOT NULL,
    id_registro     VARCHAR(100) NOT NULL,   -- PK del registro afectado
    campo_modificado VARCHAR(80),            -- columna que cambió (en UPDATE)
    valor_anterior  TEXT,
    valor_nuevo     TEXT,
    usuario_sistema VARCHAR(150),
    ip_origen       VARCHAR(45),
    aplicacion      VARCHAR(100),            -- app / módulo que hizo el cambio
    fecha_cambio    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_aud_tabla   (tabla),
    INDEX idx_aud_op      (operacion),
    INDEX idx_aud_usuario (usuario_sistema),
    INDEX idx_aud_fecha   (fecha_cambio),
    INDEX idx_aud_id_reg  (id_registro)
) ENGINE=InnoDB
  ROW_FORMAT=COMPRESSED    -- ahorra espacio, esta tabla crece rápido
  COMMENT='Log central de auditoría — no modificar manualmente';


-- ============================================================
--  6. HISTORIAL DE CAMBIOS EN TICKETS
-- ============================================================

CREATE TABLE IF NOT EXISTS hist_tickets (
    id              INT          NOT NULL AUTO_INCREMENT,
    id_ticket       INT          NOT NULL,
    folio           VARCHAR(20)  NOT NULL,
    campo           VARCHAR(80)  NOT NULL,   -- qué campo cambió
    valor_anterior  VARCHAR(300),
    valor_nuevo     VARCHAR(300),
    modificado_por  VARCHAR(150),
    ip_origen       VARCHAR(45),
    fecha_cambio    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_htkt_ticket (id_ticket),
    INDEX idx_htkt_fecha  (fecha_cambio),
    CONSTRAINT fk_htkt_ticket FOREIGN KEY (id_ticket) REFERENCES tickets(id_ticket)
);


-- ============================================================
--  7. HISTORIAL DE CAMBIOS EN DISPOSITIVOS MÓVILES
-- ============================================================

CREATE TABLE IF NOT EXISTS hist_moviles (
    id              INT          NOT NULL AUTO_INCREMENT,
    id_movil        INT          NOT NULL,
    campo           VARCHAR(80)  NOT NULL,
    valor_anterior  VARCHAR(300),
    valor_nuevo     VARCHAR(300),
    modificado_por  VARCHAR(150),
    ip_origen       VARCHAR(45),
    fecha_cambio    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_hmov_movil (id_movil),
    CONSTRAINT fk_hmov_movil FOREIGN KEY (id_movil) REFERENCES dispositivos_moviles(id_movil)
);


-- ============================================================
--  8. HISTORIAL DE INVENTARIO DE CONSUMIBLES
-- ============================================================
-- Complementa movimientos_stock con quién aprobó cada movimiento.

CREATE TABLE IF NOT EXISTS hist_consumibles (
    id              INT          NOT NULL AUTO_INCREMENT,
    id_consumible   INT          NOT NULL,
    nombre_consumible VARCHAR(150),
    accion          ENUM('Alta','Baja','Ajuste de precio','Cambio stock mínimo',
                         'Cambio proveedor','Modificación datos') NOT NULL,
    campo           VARCHAR(80),
    valor_anterior  VARCHAR(200),
    valor_nuevo     VARCHAR(200),
    modificado_por  VARCHAR(150),
    fecha_cambio    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_hcon_consumible (id_consumible),
    CONSTRAINT fk_hcon_consumible FOREIGN KEY (id_consumible) REFERENCES consumibles(id_consumible)
);


-- ============================================================
--  9. HISTORIAL DE CONFIGURACIÓN DE RED
-- ============================================================
-- Cambios en switches, routers, VLANs, reglas de firewall.

CREATE TABLE IF NOT EXISTS hist_configuracion_red (
    id              INT          NOT NULL AUTO_INCREMENT,
    dispositivo     VARCHAR(100) NOT NULL,   -- hostname o ID activo
    id_activo       VARCHAR(20),
    tipo_cambio     ENUM('Cambio VLAN','Regla Firewall','ACL','Routing','QoS',
                         'Firmware','Interfaz','DNS','DHCP','VPN','Otro') NOT NULL,
    descripcion     TEXT         NOT NULL,
    config_anterior TEXT,                    -- fragmento de config antes del cambio
    config_nueva    TEXT,                    -- fragmento de config después
    tecnico         VARCHAR(150) NOT NULL,
    ip_origen       VARCHAR(45),
    ticket_relacionado VARCHAR(20),
    aprobado_por    VARCHAR(150),
    fecha_cambio    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    revertido       TINYINT(1)   DEFAULT 0,
    fecha_reversion DATETIME,
    PRIMARY KEY (id),
    INDEX idx_hred_activo (id_activo),
    INDEX idx_hred_fecha  (fecha_cambio),
    CONSTRAINT fk_hred_activo FOREIGN KEY (id_activo) REFERENCES equipos(id_activo)
);

INSERT INTO hist_configuracion_red (dispositivo, id_activo, tipo_cambio, descripcion, tecnico, ticket_relacionado, aprobado_por) VALUES
    ('sw-core-01','ACT-008','Cambio VLAN','Se movió puerto Gi0/24 de VLAN 10 a VLAN 30 para nueva impresora WiFi','Carlos López','TKT-0001','Gerente TI'),
    ('fw-perimetral',NULL,'Regla Firewall','Se habilitó puerto 443 saliente para nuevo servicio SaaS CRM','Carlos López',NULL,'Director TI');


-- ============================================================
-- 10. HISTORIAL DE CAMBIOS EN CUENTAS DE ACCESO
-- ============================================================

CREATE TABLE IF NOT EXISTS hist_cuentas (
    id              INT          NOT NULL AUTO_INCREMENT,
    id_cuenta       INT          NOT NULL,
    usuario         VARCHAR(150) NOT NULL,
    id_sistema      INT,
    campo           VARCHAR(80)  NOT NULL,
    valor_anterior  VARCHAR(300),
    valor_nuevo     VARCHAR(300),
    modificado_por  VARCHAR(150),
    ip_origen       VARCHAR(45),
    fecha_cambio    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_hcta_cuenta  (id_cuenta),
    INDEX idx_hcta_usuario (usuario),
    INDEX idx_hcta_fecha   (fecha_cambio),
    CONSTRAINT fk_hcta_cuenta FOREIGN KEY (id_cuenta) REFERENCES cuentas_acceso(id_cuenta)
);


-- ============================================================
-- 11. TRIGGERS AUTOMÁTICOS
-- ============================================================
-- Los triggers capturan cambios SIN necesitar código en la app.
-- Se activan solos al hacer INSERT / UPDATE / DELETE.

-- Eliminar triggers si ya existen (para re-ejecutar el script)
DROP TRIGGER IF EXISTS trg_equipo_estado_update;
DROP TRIGGER IF EXISTS trg_equipo_insert_audit;
DROP TRIGGER IF EXISTS trg_equipo_delete_audit;
DROP TRIGGER IF EXISTS trg_equipo_asignacion_update;
DROP TRIGGER IF EXISTS trg_ip_update;
DROP TRIGGER IF EXISTS trg_licencia_equipo_insert;
DROP TRIGGER IF EXISTS trg_licencia_equipo_update;
DROP TRIGGER IF EXISTS trg_cuenta_update;
DROP TRIGGER IF EXISTS trg_ticket_update;
DROP TRIGGER IF EXISTS trg_stock_update;
DROP TRIGGER IF EXISTS trg_licencia_limite;

DELIMITER $$

-- ── Trigger: cambio de estado en equipos ─────────────────────
CREATE TRIGGER trg_equipo_estado_update
AFTER UPDATE ON equipos
FOR EACH ROW
BEGIN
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
END$$


-- ── Trigger: registro de nuevo equipo en auditoría ───────────
CREATE TRIGGER trg_equipo_insert_audit
AFTER INSERT ON equipos
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_general
        (tabla, operacion, id_registro, campo_modificado, valor_nuevo, usuario_sistema)
    VALUES
        ('equipos', 'INSERT', NEW.id_activo, NULL,
         CONCAT('{"marca":"', NEW.marca, '","modelo":"', NEW.modelo,
                '","serie":"', NEW.numero_serie, '"}'),
         USER());
END$$


-- ── Trigger: eliminación de equipo en auditoría ──────────────
CREATE TRIGGER trg_equipo_delete_audit
BEFORE DELETE ON equipos
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_general
        (tabla, operacion, id_registro, valor_anterior, usuario_sistema)
    VALUES
        ('equipos', 'DELETE', OLD.id_activo,
         CONCAT('{"marca":"', OLD.marca, '","modelo":"', OLD.modelo,
                '","usuario":"', COALESCE(OLD.usuario_asignado,'N/A'), '"}'),
         USER());
END$$


-- ── Trigger: cambio de asignación de equipo ──────────────────
CREATE TRIGGER trg_equipo_asignacion_update
AFTER UPDATE ON equipos
FOR EACH ROW
BEGIN
    IF COALESCE(OLD.usuario_asignado,'') <> COALESCE(NEW.usuario_asignado,'')
    OR COALESCE(OLD.id_area,0)          <> COALESCE(NEW.id_area,0) THEN
        INSERT INTO historial_asignaciones
            (id_activo, usuario_anterior, usuario_nuevo,
             area_anterior, area_nueva, registrado_por)
        VALUES
            (NEW.id_activo, OLD.usuario_asignado, NEW.usuario_asignado,
             OLD.id_area, NEW.id_area, USER());
    END IF;
END$$


-- ── Trigger: cambio de IP ─────────────────────────────────────
CREATE TRIGGER trg_ip_update
AFTER UPDATE ON direcciones_ip
FOR EACH ROW
BEGIN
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
END$$


-- ── Trigger: asignación de licencia ──────────────────────────
CREATE TRIGGER trg_licencia_equipo_insert
AFTER INSERT ON licencias_equipos
FOR EACH ROW
BEGIN
    INSERT INTO hist_licencias
        (id_licencia, id_activo, usuario, accion, cantidad, usuario_sistema)
    VALUES
        (NEW.id_licencia, NEW.id_activo, NEW.usuario, 'Asignación', 1, USER());

    UPDATE licencias
    SET cantidad_usada = cantidad_usada + 1,
        actualizado_en = NOW()
    WHERE id_licencia = NEW.id_licencia;
END$$


-- ── Trigger: liberación de licencia ──────────────────────────
CREATE TRIGGER trg_licencia_equipo_update
AFTER UPDATE ON licencias_equipos
FOR EACH ROW
BEGIN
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
END$$


-- ── Trigger: cambio en cuentas de acceso ─────────────────────
CREATE TRIGGER trg_cuenta_update
AFTER UPDATE ON cuentas_acceso
FOR EACH ROW
BEGIN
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
END$$


-- ── Trigger: cambio de estatus en ticket ─────────────────────
CREATE TRIGGER trg_ticket_update
AFTER UPDATE ON tickets
FOR EACH ROW
BEGIN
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
END$$


-- ── Trigger: movimiento de stock — actualiza consumible ──────
CREATE TRIGGER trg_stock_update
AFTER INSERT ON movimientos_stock
FOR EACH ROW
BEGIN
    UPDATE consumibles
    SET stock_actual   = NEW.stock_nuevo,
        actualizado_en = NOW()
    WHERE id_consumible = NEW.id_consumible;
END$$


-- ── Trigger: alerta cuando licencia llega al límite ──────────
CREATE TRIGGER trg_licencia_limite
AFTER UPDATE ON licencias
FOR EACH ROW
BEGIN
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
END$$

DELIMITER ;


-- ============================================================
-- 12. VISTAS DE AUDITORÍA
-- ============================================================

-- Timeline completo de un equipo (todo lo que le ha pasado)
CREATE OR REPLACE VIEW v_timeline_equipo AS
SELECT
    id_activo,
    'Estado'       AS tipo_evento,
    CONCAT('Estado: ', estado_anterior, ' → ', estado_nuevo) AS descripcion,
    motivo,
    usuario_sistema AS responsable,
    fecha_cambio
FROM hist_estados_equipo
UNION ALL
SELECT
    id_activo,
    'Asignación'   AS tipo_evento,
    CONCAT('Usuario: ', COALESCE(usuario_anterior,'—'), ' → ', COALESCE(usuario_nuevo,'—')) AS descripcion,
    motivo,
    registrado_por AS responsable,
    fecha_cambio
FROM historial_asignaciones
UNION ALL
SELECT
    id_activo,
    'Mantenimiento' AS tipo_evento,
    CONCAT('[', tipo, '] ', COALESCE(descripcion,'')) AS descripcion,
    estatus        AS motivo,
    tecnico        AS responsable,
    CAST(fecha_inicio AS DATETIME) AS fecha_cambio
FROM mantenimientos
UNION ALL
SELECT
    id_activo,
    'Ticket'       AS tipo_evento,
    CONCAT('[', prioridad, '] ', titulo) AS descripcion,
    estatus        AS motivo,
    tecnico_asignado AS responsable,
    fecha_apertura AS fecha_cambio
FROM tickets
WHERE id_activo IS NOT NULL
ORDER BY fecha_cambio DESC;


-- Accesos fallidos agrupados (posibles intentos de intrusión)
CREATE OR REPLACE VIEW v_accesos_fallidos AS
SELECT
    ha.usuario,
    ha.id_sistema,
    s.nombre       AS sistema,
    ha.ip_origen,
    COUNT(*)       AS intentos_fallidos,
    MIN(ha.fecha_evento) AS primer_intento,
    MAX(ha.fecha_evento) AS ultimo_intento
FROM hist_accesos ha
LEFT JOIN sistemas s ON ha.id_sistema = s.id_sistema
WHERE ha.resultado IN ('Fallido','Bloqueado')
  AND ha.fecha_evento >= DATE_SUB(NOW(), INTERVAL 30 DAY)
GROUP BY ha.usuario, ha.id_sistema, s.nombre, ha.ip_origen
HAVING intentos_fallidos >= 3
ORDER BY intentos_fallidos DESC;


-- Últimos cambios realizados por usuario (quién tocó qué)
CREATE OR REPLACE VIEW v_actividad_por_usuario AS
SELECT
    usuario_sistema AS usuario,
    tabla,
    operacion,
    id_registro,
    campo_modificado,
    valor_anterior,
    valor_nuevo,
    ip_origen,
    fecha_cambio
FROM auditoria_general
ORDER BY fecha_cambio DESC
LIMIT 500;


-- Resumen de cambios por tabla en los últimos 30 días
CREATE OR REPLACE VIEW v_resumen_auditoria AS
SELECT
    tabla,
    operacion,
    COUNT(*)              AS total_cambios,
    COUNT(DISTINCT usuario_sistema) AS usuarios_distintos,
    MIN(fecha_cambio)     AS primer_cambio,
    MAX(fecha_cambio)     AS ultimo_cambio
FROM auditoria_general
WHERE fecha_cambio >= DATE_SUB(NOW(), INTERVAL 30 DAY)
GROUP BY tabla, operacion
ORDER BY total_cambios DESC;


-- Historial completo de licencias con nombre de software
CREATE OR REPLACE VIEW v_hist_licencias_completo AS
SELECT
    hl.id,
    sw.nombre     AS software,
    sw.fabricante,
    l.tipo_licencia,
    hl.id_activo,
    hl.usuario,
    hl.accion,
    hl.cantidad,
    hl.costo,
    hl.usuario_sistema AS registrado_por,
    hl.fecha_accion,
    hl.observaciones
FROM hist_licencias hl
JOIN licencias l  ON hl.id_licencia = l.id_licencia
JOIN software  sw ON l.id_software  = sw.id_software
ORDER BY hl.fecha_accion DESC;


-- Cuentas con cambios recientes de seguridad
CREATE OR REPLACE VIEW v_cambios_seguridad_cuentas AS
SELECT
    hc.usuario,
    s.nombre      AS sistema,
    hc.campo,
    hc.valor_anterior,
    hc.valor_nuevo,
    hc.modificado_por,
    hc.ip_origen,
    hc.fecha_cambio
FROM hist_cuentas hc
LEFT JOIN cuentas_acceso ca ON hc.id_cuenta = ca.id_cuenta
LEFT JOIN sistemas        s  ON hc.id_sistema = s.id_sistema
WHERE hc.campo IN ('activa','nivel_acceso','mfa_habilitado')
ORDER BY hc.fecha_cambio DESC;


-- ============================================================
--  RESUMEN DE OBJETOS CREADOS EN ESTE SCRIPT
-- ============================================================
--
--  TABLAS DE HISTORIAL (10):
--    hist_estados_equipo       — cambios de estado por equipo
--    hist_ips                  — reasignaciones de IP
--    hist_licencias            — asignaciones y liberaciones
--    hist_accesos              — eventos de autenticación y seguridad
--    auditoria_general         — log central INSERT/UPDATE/DELETE
--    hist_tickets              — cambios en tickets (estatus, técnico, prioridad)
--    hist_moviles              — cambios en dispositivos móviles
--    hist_consumibles          — cambios en datos de consumibles
--    hist_configuracion_red    — cambios de configuración de red
--    hist_cuentas              — cambios en cuentas de acceso
--
--  TRIGGERS AUTOMÁTICOS (12):
--    trg_equipo_estado_update      — detecta cambio de estado
--    trg_equipo_insert_audit       — registra alta de equipo
--    trg_equipo_delete_audit       — registra baja de equipo
--    trg_equipo_asignacion_update  — detecta reasignación
--    trg_ip_update                 — detecta cambio de IP
--    trg_licencia_equipo_insert    — asignación de licencia
--    trg_licencia_equipo_update    — liberación de licencia
--    trg_cuenta_update             — cambios en cuenta (MFA, rol, estado)
--    trg_ticket_update             — cambios en ticket
--    trg_stock_update              — actualiza stock en consumibles
--    trg_licencia_limite           — alerta cuando licencia se agota
--
--  VISTAS DE AUDITORÍA (6):
--    v_timeline_equipo             — todo lo que le ha pasado a un equipo
--    v_accesos_fallidos            — posibles intentos de intrusión
--    v_actividad_por_usuario       — quién tocó qué (últimos 500 cambios)
--    v_resumen_auditoria           — resumen de cambios por tabla / 30 días
--    v_hist_licencias_completo     — historial de licencias con nombre
--    v_cambios_seguridad_cuentas   — cambios críticos en cuentas
--
-- ============================================================
--  CONSULTAS ÚTILES
-- ============================================================

-- Ver el timeline completo de un equipo específico:
-- SELECT * FROM v_timeline_equipo WHERE id_activo = 'ACT-009';

-- Ver accesos fallidos sospechosos:
-- SELECT * FROM v_accesos_fallidos;

-- Ver todo lo que hizo un usuario administrador hoy:
-- SELECT * FROM v_actividad_por_usuario WHERE usuario = 'carlos.lopez'
-- AND DATE(fecha_cambio) = CURDATE();

-- Ver cambios en configuración de red:
-- SELECT * FROM hist_configuracion_red ORDER BY fecha_cambio DESC;

-- Ver historial completo de licencias de un software:
-- SELECT * FROM v_hist_licencias_completo WHERE software = 'Microsoft 365 Business';

-- Ver cuentas que tuvieron cambios de seguridad este mes:
-- SELECT * FROM v_cambios_seguridad_cuentas
-- WHERE fecha_cambio >= DATE_FORMAT(NOW(),'%Y-%m-01');

-- ============================================================
--  FIN DEL SCRIPT — historiales_auditoria_ti.sql
-- ============================================================
