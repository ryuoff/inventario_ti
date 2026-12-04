USE inventario_ti;

DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id            INT          NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(150) NOT NULL,
    username      VARCHAR(80)  NOT NULL,
    email         VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol           ENUM('admin','tecnico','consulta') NOT NULL DEFAULT 'consulta',
    activo        TINYINT(1)   NOT NULL DEFAULT 1,
    ultimo_acceso DATETIME,
    creado_en     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_username (username),
    UNIQUE KEY uq_email    (email)
);

-- Contraseña guardada como MD5('admin') = 21232f297a57a5a743894a0e4a801fc3
INSERT INTO usuarios (nombre, username, email, password_hash, rol) VALUES
    ('Administrador TI', 'admin',  'admin@empresa.com',  MD5('admin'), 'admin'),
    ('Carlos López',     'carlos', 'carlos@empresa.com', MD5('admin'), 'tecnico'),
    ('Ana García',       'ana',    'ana@empresa.com',    MD5('admin'), 'consulta');

-- Verificar:
-- SELECT username, password_hash FROM usuarios;
-- El hash de 'admin' debe ser: 21232f297a57a5a743894a0e4a801fc3
