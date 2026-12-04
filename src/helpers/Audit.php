<?php
class Audit {
    // operacion SOLO acepta: 'INSERT', 'UPDATE', 'DELETE' (ENUM de la tabla)
    public static function log(
        string $tabla,
        string $operacion,     // INSERT | UPDATE | DELETE
        string $id_registro,
        string $campo = '',
        string $valor_anterior = '',
        string $valor_nuevo = ''
    ): void {
        // Forzar valores válidos del ENUM
        if (!in_array($operacion, ['INSERT','UPDATE','DELETE'])) {
            $operacion = 'UPDATE';
        }
        try {
            $db = Database::connect();
            $db->prepare(
                "INSERT INTO auditoria_general
                 (tabla, operacion, id_registro, campo_modificado, valor_anterior, valor_nuevo, usuario_sistema, ip_origen, aplicacion)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'InventarioTI')"
            )->execute([
                $tabla,
                $operacion,
                $id_registro,
                $campo ?: null,
                $valor_anterior ?: null,
                $valor_nuevo ?: null,
                Auth::user()['nombre'] ?? 'Sistema',
                $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch(\Exception $e) {
            // Silencioso — auditoría nunca debe romper el flujo principal
            error_log('[Audit] Error: ' . $e->getMessage());
        }
    }
}
