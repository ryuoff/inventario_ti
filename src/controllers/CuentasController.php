<?php
class CuentasController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        Auth::requireRole([ROL_ADMIN]);
        try {
            $buscar=$_GET['buscar']??''; $where=['1=1']; $params=[];
            if($buscar){ $where[]="(ca.usuario LIKE ? OR s.nombre LIKE ? OR ca.email_corporativo LIKE ?)"; $b="%$buscar%"; $params[]=$b;$params[]=$b;$params[]=$b; }
            $w=implode(' AND ',$where);
            $stmt=$this->db->prepare("SELECT ca.*,s.nombre AS sistema,a.nombre AS area FROM cuentas_acceso ca JOIN sistemas s ON ca.id_sistema=s.id_sistema LEFT JOIN areas a ON ca.id_area=a.id_area WHERE $w ORDER BY s.nombre,ca.usuario");
            $stmt->execute($params); $cuentas=$stmt->fetchAll();
            $sistemas=$this->db->query("SELECT * FROM sistemas ORDER BY nombre")->fetchAll();
            $areas=$this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();
        } catch(Exception $e){ $cuentas=[];$sistemas=[];$areas=[];$error_db=$e->getMessage(); }
        require SRC_PATH.'/views/cuentas/index.php';
    }

    public function create(): void {
        Auth::requireRole([ROL_ADMIN]);
        try {
            $sistemas=$this->db->query("SELECT * FROM sistemas ORDER BY nombre")->fetchAll();
            $areas=$this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();
            $equipos=$this->db->query("SELECT id_activo,CONCAT(marca,' ',modelo) AS nombre FROM equipos ORDER BY id_activo")->fetchAll();
        } catch(Exception $e){ $sistemas=[];$areas=[];$equipos=[]; }
        $cuenta=[];
        require SRC_PATH.'/views/cuentas/form.php';
    }

    public function store(): void {
        Auth::requireRole([ROL_ADMIN]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=cuentas');exit;}
        try {
            $this->db->prepare("INSERT INTO cuentas_acceso (id_sistema,usuario,id_area,id_activo,tipo_cuenta,nivel_acceso,email_corporativo,fecha_creacion,fecha_vencimiento,activa,mfa_habilitado,notas) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([(int)$_POST['id_sistema'],trim($_POST['usuario']),$_POST['id_area']?:null,$_POST['id_activo']?:null,$_POST['tipo_cuenta']??'Usuario',$_POST['nivel_acceso']??'Lectura',trim($_POST['email_corporativo']??''),$_POST['fecha_creacion']?:date('Y-m-d'),$_POST['fecha_vencimiento']?:null,(int)($_POST['activa']??1),(int)($_POST['mfa_habilitado']??0),trim($_POST['notas']??'')]);
            Auth::flash('success','Cuenta registrada correctamente.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=cuentas');exit;
    }

    public function edit(): void {
        Auth::requireRole([ROL_ADMIN]);
        try {
            $stmt=$this->db->prepare("SELECT * FROM cuentas_acceso WHERE id_cuenta=?");$stmt->execute([$_GET['id']??0]);$cuenta=$stmt->fetch();
            $sistemas=$this->db->query("SELECT * FROM sistemas ORDER BY nombre")->fetchAll();
            $areas=$this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();
            $equipos=$this->db->query("SELECT id_activo,CONCAT(marca,' ',modelo) AS nombre FROM equipos ORDER BY id_activo")->fetchAll();
        } catch(Exception $e){ Auth::flash('error',$e->getMessage());header('Location: index.php?page=cuentas');exit; }
        if(!$cuenta){Auth::flash('error','No encontrada.');header('Location: index.php?page=cuentas');exit;}
        require SRC_PATH.'/views/cuentas/form.php';
    }

    public function update(): void {
        Auth::requireRole([ROL_ADMIN]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=cuentas');exit;}
        try {
            $this->db->prepare("UPDATE cuentas_acceso SET id_sistema=?,usuario=?,id_area=?,id_activo=?,tipo_cuenta=?,nivel_acceso=?,email_corporativo=?,fecha_vencimiento=?,activa=?,mfa_habilitado=?,notas=? WHERE id_cuenta=?")
                ->execute([(int)$_POST['id_sistema'],trim($_POST['usuario']),$_POST['id_area']?:null,$_POST['id_activo']?:null,$_POST['tipo_cuenta']??'Usuario',$_POST['nivel_acceso']??'Lectura',trim($_POST['email_corporativo']??''),$_POST['fecha_vencimiento']?:null,(int)($_POST['activa']??1),(int)($_POST['mfa_habilitado']??0),trim($_POST['notas']??''),(int)($_GET['id']??0)]);
            Auth::flash('success','Cuenta actualizada.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=cuentas');exit;
    }

    public function delete(): void {
        Auth::requireRole([ROL_ADMIN]);
        try { $this->db->prepare("DELETE FROM cuentas_acceso WHERE id_cuenta=?")->execute([$_GET['id']??0]); Auth::flash('success','Cuenta eliminada.'); }
        catch(Exception $e){ Auth::flash('error','No se puede eliminar.'); }
        header('Location: index.php?page=cuentas');exit;
    }

    public function toggleActiva(): void {
        Auth::requireRole([ROL_ADMIN]);
        try {
            $this->db->prepare("UPDATE cuentas_acceso SET activa = NOT activa WHERE id_cuenta=?")->execute([$_GET['id']??0]);
            Auth::flash('success','Estado de cuenta actualizado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=cuentas');exit;
    }
}
