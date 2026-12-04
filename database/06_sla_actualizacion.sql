USE inventario_ti;

-- Agregar columna para SLA de respuesta (tiempo hasta primera atención)
ALTER TABLE tickets 
ADD COLUMN sla_respuesta_horas TINYINT DEFAULT NULL AFTER sla_horas,
ADD COLUMN fecha_primera_atencion DATETIME DEFAULT NULL AFTER sla_respuesta_horas,
ADD COLUMN sla_respuesta_cumplido TINYINT(1) DEFAULT NULL AFTER fecha_primera_atencion;

-- Actualizar tickets existentes con los nuevos valores SLA
UPDATE tickets SET
  sla_respuesta_horas = CASE prioridad
    WHEN 'Crítica' THEN 0   -- < 30 min (usamos 0 para indicar minutos, ver PHP)
    WHEN 'Alta'    THEN 1
    WHEN 'Media'   THEN 4
    WHEN 'Baja'    THEN 8
  END,
  sla_horas = CASE prioridad
    WHEN 'Crítica' THEN 4
    WHEN 'Alta'    THEN 12
    WHEN 'Media'   THEN 48
    WHEN 'Baja'    THEN 120   -- 5 días = 120h
  END;
