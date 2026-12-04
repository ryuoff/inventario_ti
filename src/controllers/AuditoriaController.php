<?php
class AuditoriaController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        Auth::requireRole([ROL_ADMIN]);
        $page    = max(1,(int)($_GET['p']??1));
        $perPage = 40;
        $offset  = ($page-1)*$perPage;
        $filtro  = $_GET['modulo']??'';
        $op      = $_GET['op']??'';

        $eventos = [];
        $total   = 0;
        $modulos = [];

        try {
            // Recolectar eventos de cada tabla por separado y unirlos en PHP
            $all = [];

            // 1. hist_tickets
            if($this->tableExists('hist_tickets')) {
                $modulos[] = 'tickets';
                $rows = $this->db->query(
                    "SELECT fecha_cambio AS fecha, 'tickets' AS modulo,
                     IF(campo='tecnico_asignado','ASIGNACIÓN','UPDATE') AS operacion,
                     folio AS referencia,
                     CONCAT(campo,': ',IFNULL(valor_anterior,'—'),' → ',IFNULL(valor_nuevo,'—')) AS detalle,
                     IFNULL(modificado_por,'Sistema') AS usuario,
                     IFNULL(ip_origen,'—') AS ip
                     FROM hist_tickets"
                )->fetchAll();
                $all = array_merge($all, $rows);
            }

            // 2. hist_estados_equipo
            if($this->tableExists('hist_estados_equipo')) {
                $modulos[] = 'equipos';
                $rows = $this->db->query(
                    "SELECT fecha_cambio AS fecha, 'equipos' AS modulo, 'UPDATE' AS operacion,
                     id_activo AS referencia,
                     CONCAT('estado: ',IFNULL(estado_anterior,'—'),' → ',estado_nuevo) AS detalle,
                     IFNULL(usuario_sistema,'Sistema') AS usuario,
                     IFNULL(ip_origen,'—') AS ip
                     FROM hist_estados_equipo"
                )->fetchAll();
                $all = array_merge($all, $rows);
            }

            // 3. hist_consumibles
            if($this->tableExists('hist_consumibles')) {
                $modulos[] = 'consumibles';
                $rows = $this->db->query(
                    "SELECT fecha_cambio AS fecha, 'consumibles' AS modulo,
                     CASE accion WHEN 'Alta' THEN 'INSERT' WHEN 'Baja' THEN 'DELETE' ELSE 'UPDATE' END AS operacion,
                     IFNULL(nombre_consumible, CAST(id_consumible AS CHAR)) AS referencia,
                     CONCAT(accion, IFNULL(CONCAT(' – ',campo,': ',IFNULL(valor_anterior,'—'),' → ',IFNULL(valor_nuevo,'—')),'')) AS detalle,
                     IFNULL(modificado_por,'Sistema') AS usuario, '—' AS ip
                     FROM hist_consumibles"
                )->fetchAll();
                $all = array_merge($all, $rows);
            }

            // 4. hist_moviles
            if($this->tableExists('hist_moviles')) {
                $modulos[] = 'moviles';
                $rows = $this->db->query(
                    "SELECT fecha_cambio AS fecha, 'moviles' AS modulo, 'UPDATE' AS operacion,
                     CAST(id_movil AS CHAR) AS referencia,
                     CONCAT(campo,': ',IFNULL(valor_anterior,'—'),' → ',IFNULL(valor_nuevo,'—')) AS detalle,
                     IFNULL(modificado_por,'Sistema') AS usuario, IFNULL(ip_origen,'—') AS ip
                     FROM hist_moviles"
                )->fetchAll();
                $all = array_merge($all, $rows);
            }

            // 5. hist_cuentas
            if($this->tableExists('hist_cuentas')) {
                $modulos[] = 'cuentas';
                $rows = $this->db->query(
                    "SELECT fecha_cambio AS fecha, 'cuentas' AS modulo, 'UPDATE' AS operacion,
                     usuario AS referencia,
                     CONCAT(campo,': ',IFNULL(valor_anterior,'—'),' → ',IFNULL(valor_nuevo,'—')) AS detalle,
                     IFNULL(modificado_por,'Sistema') AS usuario, '—' AS ip
                     FROM hist_cuentas"
                )->fetchAll();
                $all = array_merge($all, $rows);
            }

            // 6. hist_licencias
            if($this->tableExists('hist_licencias')) {
                $modulos[] = 'licencias';
                $rows = $this->db->query(
                    "SELECT fecha_accion AS fecha, 'licencias' AS modulo,
                     CASE accion WHEN 'Asignación' THEN 'INSERT' WHEN 'Liberación' THEN 'DELETE' ELSE 'UPDATE' END AS operacion,
                     CAST(id_licencia AS CHAR) AS referencia,
                     CONCAT(accion, IFNULL(CONCAT(' → ',usuario),'')) AS detalle,
                     'Sistema' AS usuario, '—' AS ip
                     FROM hist_licencias"
                )->fetchAll();
                $all = array_merge($all, $rows);
            }

            // 7. auditoria_general (PHP logs)
            if($this->tableExists('auditoria_general')) {
                $rows = $this->db->query(
                    "SELECT fecha_cambio AS fecha, tabla AS modulo, operacion,
                     id_registro AS referencia,
                     CONCAT(IFNULL(campo_modificado,''), IF(valor_nuevo IS NOT NULL AND valor_nuevo != '' AND campo_modificado != 'sesion', CONCAT(': ',valor_nuevo),'')) AS detalle,
                     IFNULL(usuario_sistema,'Sistema') AS usuario,
                     IFNULL(ip_origen,'—') AS ip
                     FROM auditoria_general"
                )->fetchAll();
                // Agregar módulos únicos de auditoria_general
                foreach($rows as $r) {
                    if($r['modulo'] && !in_array($r['modulo'], $modulos)) $modulos[] = $r['modulo'];
                }
                $all = array_merge($all, $rows);
            }

            // Filtrar en PHP
            if($filtro) $all = array_filter($all, fn($r) => $r['modulo'] === $filtro);
            if($op)     $all = array_filter($all, fn($r) => $r['operacion'] === $op);
            $all = array_values($all);

            // Ordenar por fecha desc
            usort($all, fn($a,$b) => strcmp($b['fecha']??'', $a['fecha']??''));

            $total    = count($all);
            $eventos  = array_slice($all, $offset, $perPage);
            $modulos  = array_unique($modulos);
            sort($modulos);

        } catch(Exception $e){
            $error_db = $e->getMessage();
        }

        $last_page = max(1,(int)ceil(($total??0)/$perPage));
        require SRC_PATH.'/views/auditoria/index.php';
    }

    private function tableExists(string $table): bool {
        try {
            $this->db->query("SELECT 1 FROM `$table` LIMIT 1");
            return true;
        } catch(Exception $e){ return false; }
    }
}
