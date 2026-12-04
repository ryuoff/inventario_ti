USE inventario_ti;

CREATE TABLE IF NOT EXISTS mantenimientos_programados (
    id              INT           NOT NULL AUTO_INCREMENT,
    nombre          VARCHAR(200)  NOT NULL,                          -- "Mantenimiento anual servidores"
    descripcion     TEXT,
    tipo            ENUM('Preventivo','Correctivo','Actualización','Limpieza','Predictivo') NOT NULL DEFAULT 'Preventivo',
    frecuencia      ENUM('Mensual','Trimestral','Semestral','Anual') NOT NULL DEFAULT 'Anual',
    mes_programado  TINYINT       NOT NULL DEFAULT 1,               -- 1=Ene ... 12=Dic
    dia_programado  TINYINT       DEFAULT NULL,                     -- día del mes (opcional)
    tecnico_responsable VARCHAR(150),
    proveedor       VARCHAR(150),
    costo_estimado  DECIMAL(10,2) DEFAULT 0,
    activo          TINYINT(1)    NOT NULL DEFAULT 1,
    notas           TEXT,
    creado_en       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS prog_mant_equipos (
    id              INT  NOT NULL AUTO_INCREMENT,
    id_programa     INT  NOT NULL,
    id_activo       VARCHAR(20) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_pme_prog   FOREIGN KEY (id_programa) REFERENCES mantenimientos_programados(id) ON DELETE CASCADE,
    CONSTRAINT fk_pme_activo FOREIGN KEY (id_activo)   REFERENCES equipos(id_activo)
);

CREATE TABLE IF NOT EXISTS prog_mant_ejecuciones (
    id              INT          NOT NULL AUTO_INCREMENT,
    id_programa     INT          NOT NULL,
    anio            YEAR         NOT NULL,
    mes             TINYINT      NOT NULL,
    estatus         ENUM('Pendiente','En Proceso','Completado','Omitido') NOT NULL DEFAULT 'Pendiente',
    fecha_real      DATE,
    id_mantenimiento INT,                                           -- FK al mantenimiento real ejecutado
    notas           TEXT,
    completado_por  VARCHAR(150),
    creado_en       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_pme2_prog FOREIGN KEY (id_programa)     REFERENCES mantenimientos_programados(id) ON DELETE CASCADE,
    CONSTRAINT fk_pme2_mant FOREIGN KEY (id_mantenimiento) REFERENCES mantenimientos(id_mantenimiento) ON DELETE SET NULL
);

-- Datos demo
INSERT INTO mantenimientos_programados (nombre, tipo, frecuencia, mes_programado, tecnico_responsable, costo_estimado, descripcion) VALUES
  ('Mantenimiento preventivo anual — Servidores', 'Preventivo', 'Anual',    3, 'Carlos López',   3500.00, 'Limpieza, revisión de discos, actualización de firmware y SO'),
  ('Mantenimiento preventivo anual — Laptops',   'Limpieza',   'Anual',    6, 'Ana García',     1200.00, 'Limpieza interna, revisión batería, actualización drivers'),
  ('Revisión semestral — Impresoras',            'Preventivo', 'Semestral', 2, 'Carlos López',    600.00, 'Limpieza de rodillos, calibración y cambio de consumibles'),
  ('Actualización trimestral — Software y SO',   'Actualización','Trimestral',1,'Ana García',      0.00, 'Parches de seguridad, actualizaciones de SO y antivirus');
