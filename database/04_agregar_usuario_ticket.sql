USE inventario_ti;

-- Agregar columna para rastrear qué usuario del sistema creó el ticket
ALTER TABLE tickets 
ADD COLUMN id_usuario INT NULL AFTER solicitante,
ADD CONSTRAINT fk_tkt_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id);
