<?php
class DashboardController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        if(Auth::hasRole([ROL_CONSULTA])) {
            $this->portalConsulta();
            return;
        }
        try {
            $kpis = $this->db->query("SELECT COUNT(*) AS total, SUM(id_estado=1) AS activos, SUM(id_estado=3) AS reparacion, SUM(id_estado=2) AS disponibles, SUM(COALESCE(costo,0)) AS inversion FROM equipos")->fetch();
            $tickets_criticos = $this->db->query("SELECT COUNT(*) FROM tickets WHERE prioridad IN ('Crítica','Alta') AND estatus NOT IN ('Resuelto','Cerrado','Cancelado')")->fetchColumn();
            $tickets_alerta   = $this->db->query("SELECT t.*,ct.nombre AS categoria FROM tickets t JOIN categorias_ticket ct ON t.id_categoria=ct.id_categoria WHERE t.prioridad IN ('Crítica','Alta') AND t.estatus NOT IN ('Resuelto','Cerrado','Cancelado') ORDER BY FIELD(t.prioridad,'Crítica','Alta'),t.fecha_apertura DESC LIMIT 5")->fetchAll();
            $garantias        = $this->db->query("SELECT e.id_activo,CONCAT(e.marca,' ',e.modelo) AS equipo,e.garantia_hasta,DATEDIFF(e.garantia_hasta,CURDATE()) AS dias FROM equipos e WHERE e.garantia_hasta IS NOT NULL AND DATEDIFF(e.garantia_hasta,CURDATE()) BETWEEN 0 AND 30 ORDER BY dias")->fetchAll();
            $licencias_alerta = $this->db->query("SELECT l.*,s.nombre AS software FROM licencias l JOIN software s ON l.id_software=s.id_software WHERE (l.fecha_vencimiento IS NOT NULL AND DATEDIFF(l.fecha_vencimiento,CURDATE())<=30) OR (l.cantidad_usada >= l.cantidad_total) ORDER BY l.fecha_vencimiento LIMIT 5")->fetchAll();
            $consumibles_bajo = $this->db->query("SELECT * FROM consumibles WHERE stock_actual <= stock_minimo LIMIT 5")->fetchAll();
        } catch(Exception $e){ $kpis=null; $error_db=$e->getMessage(); }
        require SRC_PATH.'/views/dashboard/index.php';
    }

    private function portalConsulta(): void {
        $nombre = Auth::user()['nombre'];
        try {
            // Detectar si existe columna id_usuario
            $tieneCol = false;
            try { $this->db->query("SELECT id_usuario FROM tickets LIMIT 1"); $tieneCol=true; } catch(Exception $e){}

            $cond  = $tieneCol ? 't.id_usuario=?' : 't.solicitante=?';
            $param = $tieneCol ? Auth::id() : $nombre;

            $stmt = $this->db->prepare(
                "SELECT t.*, ct.nombre AS categoria,
                 TIMESTAMPDIFF(HOUR,t.fecha_apertura,NOW()) AS horas_abierto
                 FROM tickets t JOIN categorias_ticket ct ON t.id_categoria=ct.id_categoria
                 WHERE $cond ORDER BY t.fecha_apertura DESC LIMIT 20"
            );
            $stmt->execute([$param]);
            $mis_tickets = $stmt->fetchAll();

            $stats = [
                'total'     => count($mis_tickets),
                'abiertos'  => count(array_filter($mis_tickets, fn($t)=>!in_array($t['estatus'],['Resuelto','Cerrado','Cancelado']))),
                'resueltos' => count(array_filter($mis_tickets, fn($t)=>in_array($t['estatus'],['Resuelto','Cerrado']))),
            ];
        } catch(Exception $e){ $mis_tickets=[]; $stats=['total'=>0,'abiertos'=>0,'resueltos'=>0]; }
        require SRC_PATH.'/views/dashboard/portal_consulta.php';
    }
}
