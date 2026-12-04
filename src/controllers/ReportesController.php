<?php
class ReportesController {
    private PDO $db;

    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        require SRC_PATH . '/views/reportes/index.php';
    }

    public function inventario(): void {
        try { $datos = $this->db->query("SELECT * FROM v_inventario_completo")->fetchAll(); }
        catch(\Exception $e){ $datos=[]; $error_db=$e->getMessage(); }
        $titulo = 'Inventario Completo de Equipos';
        require SRC_PATH . '/views/reportes/tabla.php';
    }

    public function garantias(): void {
        try { $datos = $this->db->query("SELECT * FROM v_garantias_por_vencer")->fetchAll(); }
        catch(\Exception $e){ $datos=[]; $error_db=$e->getMessage(); }
        $titulo = 'Garantías por Vencer (próximos 90 días)';
        require SRC_PATH . '/views/reportes/tabla.php';
    }

    public function licencias(): void {
        try { $datos = $this->db->query("SELECT * FROM v_licencias_alerta")->fetchAll(); }
        catch(\Exception $e){ $datos=[]; $error_db=$e->getMessage(); }
        $titulo = 'Licencias por Vencer o Agotadas';
        require SRC_PATH . '/views/reportes/tabla.php';
    }

    public function tickets(): void {
        $desde = $_GET['desde'] ?? date('Y-m-01');
        $hasta = $_GET['hasta'] ?? date('Y-m-d');
        try {
            $stmt = $this->db->prepare(
                "SELECT t.folio, t.titulo, ct.nombre AS categoria, t.prioridad, t.estatus,
                        t.solicitante, a.nombre AS area, t.tecnico_asignado,
                        t.fecha_apertura, t.fecha_resolucion, t.tiempo_resolucion_min
                 FROM tickets t
                 JOIN categorias_ticket ct ON t.id_categoria=ct.id_categoria
                 LEFT JOIN areas a ON t.id_area=a.id_area
                 WHERE DATE(t.fecha_apertura) BETWEEN ? AND ?
                 ORDER BY t.fecha_apertura DESC"
            );
            $stmt->execute([$desde, $hasta]);
            $datos = $stmt->fetchAll();
        } catch(\Exception $e){ $datos=[]; $error_db=$e->getMessage(); }
        $titulo = "Tickets del {$desde} al {$hasta}";
        require SRC_PATH . '/views/reportes/tabla.php';
    }

    public function consumibles(): void {
        try { $datos = $this->db->query("SELECT * FROM v_consumibles_bajo_stock")->fetchAll(); }
        catch(\Exception $e){ $datos=[]; $error_db=$e->getMessage(); }
        $titulo = 'Consumibles Bajo Stock Mínimo';
        require SRC_PATH . '/views/reportes/tabla.php';
    }

    public function ejecutivo(): void {
        try {
            $kpis = $this->db->query("SELECT
                COUNT(*) AS total_equipos,
                SUM(id_estado=1) AS activos,
                SUM(id_estado=2) AS disponibles,
                SUM(id_estado=3) AS reparacion,
                SUM(id_estado=4) AS baja,
                COALESCE(SUM(costo),0) AS inversion_total
                FROM equipos")->fetch();

            $tickets_mes = $this->db->query("SELECT COUNT(*) FROM tickets
                WHERE MONTH(fecha_apertura)=MONTH(NOW()) AND YEAR(fecha_apertura)=YEAR(NOW())")->fetchColumn();

            $resueltos_mes = $this->db->query("SELECT COUNT(*) FROM tickets
                WHERE estatus='Resuelto' AND MONTH(fecha_resolucion)=MONTH(NOW()) AND YEAR(fecha_resolucion)=YEAR(NOW())")->fetchColumn();

            $tickets_abiertos = $this->db->query("SELECT COUNT(*) FROM tickets
                WHERE estatus NOT IN ('Resuelto','Cerrado','Cancelado')")->fetchColumn();

            $tickets_criticos = $this->db->query("SELECT COUNT(*) FROM tickets
                WHERE prioridad IN ('Crítica','Alta') AND estatus NOT IN ('Resuelto','Cerrado','Cancelado')")->fetchColumn();

            $garantias_vencer = $this->db->query("SELECT COUNT(*) FROM equipos
                WHERE garantia_hasta IS NOT NULL AND DATEDIFF(garantia_hasta, CURDATE()) BETWEEN 0 AND 30")->fetchColumn();

            $licencias_alerta = $this->db->query("SELECT COUNT(*) FROM licencias
                WHERE (fecha_vencimiento IS NOT NULL AND DATEDIFF(fecha_vencimiento,CURDATE())<=30)
                OR (cantidad_usada >= cantidad_total)")->fetchColumn();

            $consumibles_bajo = $this->db->query("SELECT COUNT(*) FROM consumibles
                WHERE stock_actual <= stock_minimo")->fetchColumn();

            $mantenimientos_mes = $this->db->query("SELECT COUNT(*) FROM mantenimientos
                WHERE MONTH(fecha_inicio)=MONTH(NOW()) AND YEAR(fecha_inicio)=YEAR(NOW())")->fetchColumn();

            $costo_mant_anio = $this->db->query("SELECT COALESCE(SUM(costo),0) FROM mantenimientos
                WHERE YEAR(fecha_inicio)=YEAR(NOW())")->fetchColumn();

            // Por tipo de equipo
            $por_tipo = $this->db->query("SELECT te.nombre, COUNT(*) AS total
                FROM equipos e JOIN tipos_equipo te ON e.id_tipo=te.id_tipo
                GROUP BY te.nombre ORDER BY total DESC LIMIT 6")->fetchAll();

            // Por área
            $por_area = $this->db->query("SELECT a.nombre, COUNT(*) AS total
                FROM equipos e JOIN areas a ON e.id_area=a.id_area
                GROUP BY a.nombre ORDER BY total DESC LIMIT 6")->fetchAll();

            // Tickets por prioridad
            $tkt_prioridad = $this->db->query("SELECT prioridad, COUNT(*) AS total FROM tickets
                WHERE estatus NOT IN ('Resuelto','Cerrado','Cancelado') GROUP BY prioridad")->fetchAll();

            // Últimos mantenimientos
            $ultimos_mant = $this->db->query("SELECT m.folio, CONCAT(e.marca,' ',e.modelo) AS equipo,
                m.tipo, m.fecha_inicio, m.estatus, m.costo, m.tecnico
                FROM mantenimientos m JOIN equipos e ON m.id_activo=e.id_activo
                ORDER BY m.fecha_inicio DESC LIMIT 5")->fetchAll();

            // Programas anuales
            try {
                $prog_anual = $this->db->query("SELECT p.nombre, p.frecuencia,
                    COUNT(DISTINCT pe.id_activo) AS equipos,
                    SUM(e.estatus='Completado') AS completados,
                    COUNT(e.id) AS total_ejec
                    FROM mantenimientos_programados p
                    LEFT JOIN prog_mant_equipos pe ON pe.id_programa=p.id
                    LEFT JOIN prog_mant_ejecuciones e ON e.id_programa=p.id AND e.anio=YEAR(NOW())
                    WHERE p.activo=1 GROUP BY p.id ORDER BY p.mes_programado")->fetchAll();
            } catch(\Exception $ex){ $prog_anual=[]; }

        } catch(\Exception $e){ $error_db=$e->getMessage(); }
        require SRC_PATH . '/views/reportes/ejecutivo.php';
    }

    public function exportCsv(): void {
        $tipo = $_GET['tipo'] ?? 'inventario';
        try {
            $datos = match($tipo) {
                'inventario'  => $this->db->query("SELECT * FROM v_inventario_completo")->fetchAll(),
                'garantias'   => $this->db->query("SELECT * FROM v_garantias_por_vencer")->fetchAll(),
                'licencias'   => $this->db->query("SELECT * FROM v_licencias_alerta")->fetchAll(),
                'consumibles' => $this->db->query("SELECT * FROM v_consumibles_bajo_stock")->fetchAll(),
                default       => [],
            };
        } catch(\Exception $e){ $datos=[]; }
        header('Content-Type: text/csv; charset=utf-8');
        header("Content-Disposition: attachment; filename=\"reporte_{$tipo}_".date('Ymd').".csv\"");
        $out = fopen('php://output','w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
        if(!empty($datos)){ fputcsv($out, array_keys($datos[0])); foreach($datos as $row) fputcsv($out,$row); }
        fclose($out); exit;
    }
}
