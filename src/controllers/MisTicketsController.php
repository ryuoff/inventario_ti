<?php
class MisTicketsController {
    private PDO $db;
    private bool $tieneColumnaUsuario = false;

    public function __construct() {
        Auth::requireRole([ROL_CONSULTA]);
        $this->db = Database::connect();
        // Detectar si ya existe la columna id_usuario
        try {
            $this->db->query("SELECT id_usuario FROM tickets LIMIT 1");
            $this->tieneColumnaUsuario = true;
        } catch(Exception $e){
            $this->tieneColumnaUsuario = false;
        }
    }

    private function whereClause(): array {
        if($this->tieneColumnaUsuario) {
            return ['t.id_usuario = ?', [Auth::id()]];
        } else {
            // Fallback: buscar por nombre del usuario logueado
            return ['t.solicitante = ?', [Auth::user()['nombre']]];
        }
    }

    public function index(): void {
        $estatus = $_GET['estatus'] ?? '';
        try {
            [$cond, $params] = $this->whereClause();
            $where = [$cond];
            if($estatus){ $where[] = "t.estatus=?"; $params[] = $estatus; }
            $w = implode(' AND ', $where);
            $stmt = $this->db->prepare(
                "SELECT t.*, ct.nombre AS categoria,
                 TIMESTAMPDIFF(HOUR, t.fecha_apertura, NOW()) AS horas_abierto
                 FROM tickets t
                 JOIN categorias_ticket ct ON t.id_categoria = ct.id_categoria
                 WHERE $w ORDER BY t.fecha_apertura DESC"
            );
            $stmt->execute($params);
            $tickets = $stmt->fetchAll();
        } catch(Exception $e){ $tickets=[]; $error_db=$e->getMessage(); }
        require SRC_PATH.'/views/mis_tickets/index.php';
    }

    public function create(): void {
        try {
            $categorias = $this->db->query("SELECT * FROM categorias_ticket ORDER BY nombre")->fetchAll();
            $areas      = $this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();
        } catch(Exception $e){ $categorias=[]; $areas=[]; }
        require SRC_PATH.'/views/mis_tickets/form.php';
    }

    public function store(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=mis_tickets'); exit; }
        $titulo      = trim($_POST['titulo']??'');
        $descripcion = trim($_POST['descripcion']??'');
        $id_categoria= (int)($_POST['id_categoria']??0);
        $prioridad   = $_POST['prioridad']??'Media';
        $id_area     = $_POST['id_area']?:null;

        if(!$titulo || !$descripcion || !$id_categoria){
            Auth::flash('error','Por favor completa todos los campos requeridos.');
            header('Location: index.php?page=mis_tickets&action=create'); exit;
        }
        try {
            $sla = ['Crítica'=>4,'Alta'=>12,'Media'=>48,'Baja'=>120];
            $num = (int)$this->db->query("SELECT COUNT(*)+1 FROM tickets")->fetchColumn();
            $folio = 'TKT-'.str_pad($num,4,'0',STR_PAD_LEFT);

            if($this->tieneColumnaUsuario) {
                $this->db->prepare(
                    "INSERT INTO tickets (folio,titulo,descripcion,id_categoria,prioridad,solicitante,id_usuario,id_area,sla_horas)
                     VALUES (?,?,?,?,?,?,?,?,?)"
                )->execute([$folio,$titulo,$descripcion,$id_categoria,$prioridad,Auth::user()['nombre'],Auth::id(),$id_area,$sla[$prioridad]??24]);
            } else {
                $this->db->prepare(
                    "INSERT INTO tickets (folio,titulo,descripcion,id_categoria,prioridad,solicitante,id_area,sla_horas)
                     VALUES (?,?,?,?,?,?,?,?)"
                )->execute([$folio,$titulo,$descripcion,$id_categoria,$prioridad,Auth::user()['nombre'],$id_area,$sla[$prioridad]??24]);
            }
            Auth::flash('success', "✅ Ticket $folio enviado. El equipo de TI lo atenderá pronto.");
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=mis_tickets'); exit;
    }

    public function ver(): void {
        $id = (int)($_GET['id']??0);
        try {
            [$cond, $params] = $this->whereClause();
            $params[] = $id;
            $stmt = $this->db->prepare(
                "SELECT t.*, ct.nombre AS categoria, a.nombre AS area
                 FROM tickets t
                 JOIN categorias_ticket ct ON t.id_categoria = ct.id_categoria
                 LEFT JOIN areas a ON t.id_area = a.id_area
                 WHERE $cond AND t.id_ticket = ?"
            );
            $stmt->execute($params);
            $ticket = $stmt->fetch();
            if(!$ticket){ Auth::flash('error','Ticket no encontrado.'); header('Location: index.php?page=mis_tickets'); exit; }
            $stmt2 = $this->db->prepare("SELECT * FROM comentarios_ticket WHERE id_ticket=? ORDER BY fecha");
            $stmt2->execute([$id]);
            $comentarios = $stmt2->fetchAll();
        } catch(Exception $e){ Auth::flash('error',$e->getMessage()); header('Location: index.php?page=mis_tickets'); exit; }
        require SRC_PATH.'/views/mis_tickets/ver.php';
    }

    public function comentar(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=mis_tickets'); exit; }
        $id = (int)($_POST['id_ticket']??0);
        // Verificar que el ticket pertenece al usuario
        [$cond, $params] = $this->whereClause();
        $params[] = $id;
        $stmt = $this->db->prepare("SELECT id_ticket FROM tickets WHERE $cond AND id_ticket=?");
        $stmt->execute($params);
        if(!$stmt->fetch()){ Auth::flash('error','Sin permisos.'); header('Location: index.php?page=mis_tickets'); exit; }
        try {
            $this->db->prepare("INSERT INTO comentarios_ticket (id_ticket,autor,comentario,tipo) VALUES (?,?,?,'Seguimiento')")
                ->execute([$id, Auth::user()['nombre'], trim($_POST['comentario']??'')]);
            Auth::flash('success','Comentario enviado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header("Location: index.php?page=mis_tickets&action=ver&id=$id"); exit;
    }
}
