<?php
class TicketsController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        $filters=['estatus'=>$_GET['estatus']??'','prioridad'=>$_GET['prioridad']??'','buscar'=>$_GET['buscar']??'','sla_filter'=>$_GET['sla_filter']??''];
        $page=max(1,(int)($_GET['p']??1)); $perPage=20;
        try {
            $where=['1=1'];$params=[];
            if($filters['estatus']){$where[]="t.estatus=?";$params[]=$filters['estatus'];}
            if($filters['prioridad']){$where[]="t.prioridad=?";$params[]=$filters['prioridad'];}
            if($filters['buscar']){$where[]="(t.folio LIKE ? OR t.titulo LIKE ? OR t.solicitante LIKE ?)";$b="%{$filters['buscar']}%";$params[]=$b;$params[]=$b;$params[]=$b;}
            if($filters['sla_filter']==='vencido'){$where[]="t.estatus NOT IN ('Resuelto','Cerrado','Cancelado') AND TIMESTAMPDIFF(HOUR,t.fecha_apertura,NOW()) > t.sla_horas";}
            elseif($filters['sla_filter']==='riesgo'){$where[]="t.estatus NOT IN ('Resuelto','Cerrado','Cancelado') AND TIMESTAMPDIFF(HOUR,t.fecha_apertura,NOW()) > t.sla_horas*0.75 AND TIMESTAMPDIFF(HOUR,t.fecha_apertura,NOW()) <= t.sla_horas";}
            elseif($filters['sla_filter']==='ok'){$where[]="t.estatus NOT IN ('Resuelto','Cerrado','Cancelado') AND TIMESTAMPDIFF(HOUR,t.fecha_apertura,NOW()) <= t.sla_horas*0.75";}
            $w=implode(' AND ',$where);
            $stmtC=$this->db->prepare("SELECT COUNT(*) FROM tickets t WHERE $w");$stmtC->execute($params);$total=(int)$stmtC->fetchColumn();
            $offset=($page-1)*$perPage;
            $stmt=$this->db->prepare("SELECT t.*,ct.nombre AS categoria,a.nombre AS area,TIMESTAMPDIFF(MINUTE,t.fecha_apertura,CASE WHEN t.estatus IN ('Resuelto','Cerrado','Cancelado')      THEN COALESCE(t.fecha_cierre, t.fecha_resolucion, NOW())      ELSE NOW() END) AS horas_abierto_min,TIMESTAMPDIFF(HOUR,t.fecha_apertura,CASE WHEN t.estatus IN ('Resuelto','Cerrado','Cancelado')      THEN COALESCE(t.fecha_cierre, t.fecha_resolucion, NOW())      ELSE NOW() END) AS horas_abierto FROM tickets t JOIN categorias_ticket ct ON t.id_categoria=ct.id_categoria LEFT JOIN areas a ON t.id_area=a.id_area WHERE $w ORDER BY FIELD(t.prioridad,'Crítica','Alta','Media','Baja'),t.fecha_apertura DESC LIMIT $perPage OFFSET $offset");
            $stmt->execute($params);$tickets=$stmt->fetchAll();
        } catch(Exception $e){ $tickets=[];$total=0;$error_db=$e->getMessage(); }
        $last_page=max(1,(int)ceil(($total??0)/$perPage));
        try { $categorias=$this->db->query("SELECT * FROM categorias_ticket ORDER BY nombre")->fetchAll(); } catch(Exception $e){ $categorias=[]; }
        require SRC_PATH.'/views/tickets/index.php';
    }

    public function show(): void {
        try {
            $id=(int)($_GET['id']??0);
            $stmt=$this->db->prepare("SELECT t.*,ct.nombre AS categoria,a.nombre AS area FROM tickets t JOIN categorias_ticket ct ON t.id_categoria=ct.id_categoria LEFT JOIN areas a ON t.id_area=a.id_area WHERE t.id_ticket=?");
            $stmt->execute([$id]);$ticket=$stmt->fetch();
            if(!$ticket){Auth::flash('error','Ticket no encontrado.');header('Location: index.php?page=tickets');exit;}
            $stmt2=$this->db->prepare("SELECT * FROM comentarios_ticket WHERE id_ticket=? ORDER BY fecha");$stmt2->execute([$id]);$comentarios=$stmt2->fetchAll();
            // Lista de técnicos y admins para asignar
            $tecnicos=$this->db->query("SELECT nombre FROM usuarios WHERE rol IN ('admin','tecnico') AND activo=1 ORDER BY nombre")->fetchAll(PDO::FETCH_COLUMN);
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage());header('Location: index.php?page=tickets');exit; }
        require SRC_PATH.'/views/tickets/show.php';
    }

    public function create(): void {
        try {
            $categorias=$this->db->query("SELECT * FROM categorias_ticket ORDER BY nombre")->fetchAll();
            $areas=$this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();
            $equipos=$this->db->query("SELECT id_activo,CONCAT(marca,' ',modelo) AS nombre FROM equipos ORDER BY id_activo")->fetchAll();
            $tecnicos=$this->db->query("SELECT nombre FROM usuarios WHERE rol IN ('admin','tecnico') AND activo=1 ORDER BY nombre")->fetchAll(PDO::FETCH_COLUMN);
        } catch(Exception $e){ $categorias=[];$areas=[];$equipos=[];$tecnicos=[]; }
        $ticket=[];
        require SRC_PATH.'/views/tickets/form.php';
    }

    public function store(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=tickets');exit;}
        try {
            // SLA resolución: P1=4h, P2=12h, P3=48h, P4=120h(5días)
            $sla          = ['Crítica'=>4,   'Alta'=>12,  'Media'=>48,  'Baja'=>120];
            // SLA respuesta: P1=0.5h(30min), P2=1h, P3=4h, P4=8h
            $sla_respuesta = ['Crítica'=>0.5, 'Alta'=>1,   'Media'=>4,   'Baja'=>8];
            $prioridad=$_POST['prioridad']??'Media';
            $num=(int)$this->db->query("SELECT COUNT(*)+1 FROM tickets")->fetchColumn();
            $folio='TKT-'.str_pad($num,4,'0',STR_PAD_LEFT);
            $tecnico=trim($_POST['tecnico']??'');
            $estatus=$tecnico ? 'Asignado' : 'Nuevo';
            $this->db->prepare("INSERT INTO tickets (folio,titulo,descripcion,id_categoria,prioridad,estatus,solicitante,id_area,id_activo,tecnico_asignado,fecha_asignacion,sla_horas) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([$folio,trim($_POST['titulo']),trim($_POST['descripcion']),(int)$_POST['id_categoria'],$prioridad,$estatus,trim($_POST['solicitante']),$_POST['id_area']?:null,$_POST['id_activo']?:null,$tecnico?:null,$tecnico?date('Y-m-d H:i:s'):null,$sla[$prioridad]??48]);
            // Actualizar sla_respuesta_horas si la columna existe
            try { $lastId=$this->db->lastInsertId(); $this->db->prepare("UPDATE tickets SET sla_respuesta_horas=? WHERE id_ticket=?")->execute([$sla_respuesta[$prioridad]??4,$lastId]); } catch(\Exception $e){}
            Auth::flash('success',"Ticket $folio creado.");
            Audit::log('tickets','INSERT',$folio,'','','Ticket creado por '.Auth::user()['nombre']);
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=tickets');exit;
    }

    public function asignarTecnico(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=tickets');exit;}
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        try {
            $id=(int)$_POST['id_ticket'];
            $tecnico=trim($_POST['tecnico']??'');
            $estatus=$tecnico ? 'Asignado' : 'Nuevo';
            $this->db->prepare("UPDATE tickets SET tecnico_asignado=?, estatus=?, fecha_asignacion=? WHERE id_ticket=?")
                ->execute([$tecnico?:null, $estatus, $tecnico?date('Y-m-d H:i:s'):null, $id]);
            if($tecnico) {
                $this->db->prepare("INSERT INTO comentarios_ticket (id_ticket,autor,comentario,tipo) VALUES (?,?,?,'Seguimiento')")
                    ->execute([$id, Auth::user()['nombre'], "Ticket asignado a: $tecnico"]);
            }
            Auth::flash('success', $tecnico ? "Ticket asignado a $tecnico." : 'Técnico removido del ticket.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header("Location: index.php?page=tickets&action=show&id=".(int)($_POST['id_ticket']??0));exit;
    }

    public function cambiarEstatus(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=tickets');exit;}
        try {
            $id=(int)$_POST['id_ticket'];$estatus=$_POST['estatus'];$solucion=trim($_POST['solucion']??'');
            $sql="UPDATE tickets SET estatus=?";$params=[$estatus];
            if($estatus==='Resuelto'){$sql.=",fecha_resolucion=NOW(),solucion=?,tiempo_resolucion_min=TIMESTAMPDIFF(MINUTE,fecha_apertura,NOW())";$params[]=$solucion;}
            if($estatus==='Cerrado'){$sql.=",fecha_cierre=NOW()";}
            $sql.=" WHERE id_ticket=?";$params[]=$id;
            $this->db->prepare($sql)->execute($params);
            if($solucion||$estatus){
                $this->db->prepare("INSERT INTO comentarios_ticket (id_ticket,autor,comentario,tipo) VALUES (?,?,?,?)")
                    ->execute([$id,Auth::user()['nombre'],"Estatus → $estatus. $solucion",'Solución']);
            }
            Auth::flash('success','Ticket actualizado.');
            Audit::log('tickets','UPDATE',(string)$id,'estatus',$_POST['estatus']??'','Estatus actualizado');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header("Location: index.php?page=tickets&action=show&id=".(int)($_POST['id_ticket']??0));exit;
    }

    public function agregarComentario(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=tickets');exit;}
        try {
            $id=(int)$_POST['id_ticket'];
            $this->db->prepare("INSERT INTO comentarios_ticket (id_ticket,autor,comentario,tipo) VALUES (?,?,?,?)")
                ->execute([$id,Auth::user()['nombre'],trim($_POST['comentario']),$_POST['tipo']??'Seguimiento']);
            Auth::flash('success','Comentario agregado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header("Location: index.php?page=tickets&action=show&id=".(int)($_POST['id_ticket']??0));exit;
    }
}
