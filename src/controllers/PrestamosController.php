<?php
class PrestamosController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        $estatus=$_GET['estatus']??'';$page=max(1,(int)($_GET['p']??1));$perPage=20;
        try {
            $where=['1=1'];$params=[];
            if($estatus){$where[]="p.estatus=?";$params[]=$estatus;}
            $w=implode(' AND ',$where);
            $stmtC=$this->db->prepare("SELECT COUNT(*) FROM prestamos p WHERE $w");$stmtC->execute($params);$total=(int)$stmtC->fetchColumn();
            $offset=($page-1)*$perPage;
            $stmt=$this->db->prepare("SELECT p.*,e.marca,e.modelo,a.nombre AS area,DATEDIFF(CURDATE(),p.fecha_devolucion_esperada) AS dias_vencido FROM prestamos p LEFT JOIN equipos e ON p.id_activo=e.id_activo LEFT JOIN areas a ON p.id_area=a.id_area WHERE $w ORDER BY p.fecha_prestamo DESC LIMIT $perPage OFFSET $offset");
            $stmt->execute($params);$prestamos=$stmt->fetchAll();
        } catch(Exception $e){ $prestamos=[];$total=0;$error_db=$e->getMessage(); }
        $last_page=max(1,(int)ceil(($total??0)/$perPage));
        require SRC_PATH.'/views/prestamos/index.php';
    }

    public function create(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        try {
            $equipos=$this->db->query("SELECT e.id_activo,CONCAT(e.marca,' ',e.modelo) AS nombre FROM equipos e JOIN estados_equipo s ON e.id_estado=s.id_estado WHERE s.nombre='Disponible' ORDER BY e.id_activo")->fetchAll();
            $areas=$this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();
        } catch(Exception $e){ $equipos=[];$areas=[]; }
        $prestamo=[];
        require SRC_PATH.'/views/prestamos/form.php';
    }

    public function store(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=prestamos');exit;}
        try {
            $num=(int)$this->db->query("SELECT COUNT(*)+1 FROM prestamos")->fetchColumn();
            $folio='PREST-'.str_pad($num,4,'0',STR_PAD_LEFT);
            $this->db->prepare("INSERT INTO prestamos (folio,id_activo,solicitante,id_area,proposito,fecha_devolucion_esperada,entregado_por,observaciones) VALUES (?,?,?,?,?,?,?,?)")
                ->execute([$folio,$_POST['id_activo'],trim($_POST['solicitante']),$_POST['id_area']?:null,trim($_POST['proposito']??''),$_POST['fecha_devolucion_esperada']?:null,Auth::user()['nombre'],trim($_POST['observaciones']??'')]);
            $this->db->prepare("UPDATE equipos SET id_estado=(SELECT id_estado FROM estados_equipo WHERE nombre='En Préstamo' LIMIT 1) WHERE id_activo=?")->execute([$_POST['id_activo']]);
            Auth::flash('success',"Préstamo $folio registrado.");
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=prestamos');exit;
    }

    public function devolver(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=prestamos');exit;}
        try {
            $id=(int)$_POST['id_prestamo'];
            $stmt=$this->db->prepare("SELECT * FROM prestamos WHERE id_prestamo=?");$stmt->execute([$id]);$p=$stmt->fetch();
            if($p){
                $this->db->prepare("UPDATE prestamos SET estatus='Devuelto',fecha_devolucion_real=CURDATE(),recibido_por=? WHERE id_prestamo=?")->execute([Auth::user()['nombre'],$id]);
                $this->db->prepare("UPDATE equipos SET id_estado=(SELECT id_estado FROM estados_equipo WHERE nombre='Disponible' LIMIT 1) WHERE id_activo=?")->execute([$p['id_activo']]);
                Auth::flash('success','Equipo devuelto correctamente.');
            }
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=prestamos');exit;
    }
}
