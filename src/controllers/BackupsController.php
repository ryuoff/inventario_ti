<?php
class BackupsController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        try {
            $politicas=$this->db->query("SELECT * FROM politicas_backup ORDER BY nombre")->fetchAll();
            $registros=$this->db->query("SELECT r.*,p.nombre AS politica,e.marca,e.modelo FROM registros_backup r JOIN politicas_backup p ON r.id_politica=p.id_politica LEFT JOIN equipos e ON r.id_activo=e.id_activo ORDER BY r.fecha_inicio DESC LIMIT 50")->fetchAll();
        } catch(Exception $e){ $politicas=[];$registros=[];$error_db=$e->getMessage(); }
        require SRC_PATH.'/views/backups/index.php';
    }

    public function createPolitica(): void {
        $politica=[];
        require SRC_PATH.'/views/backups/form_politica.php';
    }

    public function storePolitica(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=backups');exit;}
        try {
            $this->db->prepare("INSERT INTO politicas_backup (nombre,descripcion,frecuencia,hora_ejecucion,retencion_dias,tipo_backup,destino,ruta_destino,responsable,activa) VALUES (?,?,?,?,?,?,?,?,?,?)")
                ->execute([trim($_POST['nombre']),trim($_POST['descripcion']??''),$_POST['frecuencia'],$_POST['hora_ejecucion']?:null,(int)($_POST['retencion_dias']??30),$_POST['tipo_backup'],$_POST['destino'],trim($_POST['ruta_destino']??''),trim($_POST['responsable']??''),(int)($_POST['activa']??1)]);
            Auth::flash('success','Política registrada.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=backups');exit;
    }

    public function editPolitica(): void {
        $stmt=$this->db->prepare("SELECT * FROM politicas_backup WHERE id_politica=?");$stmt->execute([$_GET['id']??0]);$politica=$stmt->fetch();
        if(!$politica){Auth::flash('error','No encontrado.');header('Location: index.php?page=backups');exit;}
        require SRC_PATH.'/views/backups/form_politica.php';
    }

    public function updatePolitica(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=backups');exit;}
        try {
            $this->db->prepare("UPDATE politicas_backup SET nombre=?,descripcion=?,frecuencia=?,hora_ejecucion=?,retencion_dias=?,tipo_backup=?,destino=?,ruta_destino=?,responsable=?,activa=? WHERE id_politica=?")
                ->execute([trim($_POST['nombre']),trim($_POST['descripcion']??''),$_POST['frecuencia'],$_POST['hora_ejecucion']?:null,(int)$_POST['retencion_dias'],$_POST['tipo_backup'],$_POST['destino'],trim($_POST['ruta_destino']??''),trim($_POST['responsable']??''),(int)($_POST['activa']??1),(int)($_GET['id']??0)]);
            Auth::flash('success','Política actualizada.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=backups');exit;
    }

    public function deletePolitica(): void {
        try { $this->db->prepare("DELETE FROM politicas_backup WHERE id_politica=?")->execute([$_GET['id']??0]); Auth::flash('success','Política eliminada.'); }
        catch(Exception $e){ Auth::flash('error','No se puede eliminar: tiene registros asociados.'); }
        header('Location: index.php?page=backups');exit;
    }

    public function registrar(): void {
        try { $politicas=$this->db->query("SELECT * FROM politicas_backup WHERE activa=1 ORDER BY nombre")->fetchAll();
              $equipos=$this->db->query("SELECT id_activo,CONCAT(marca,' ',modelo) AS nombre FROM equipos ORDER BY id_activo")->fetchAll(); }
        catch(Exception $e){ $politicas=[];$equipos=[]; }
        require SRC_PATH.'/views/backups/form_registro.php';
    }

    public function storeRegistro(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=backups');exit;}
        try {
            $this->db->prepare("INSERT INTO registros_backup (id_politica,id_activo,fecha_inicio,fecha_fin,resultado,tamano_gb,duracion_min,ejecutado_por) VALUES (?,?,?,?,?,?,?,?)")
                ->execute([(int)$_POST['id_politica'],$_POST['id_activo']?:null,$_POST['fecha_inicio'],$_POST['fecha_fin']?:null,$_POST['resultado'],($_POST['tamano_gb']??'')?:null,($_POST['duracion_min']??'')?:null,Auth::user()['nombre']]);
            Auth::flash('success','Registro de backup guardado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=backups');exit;
    }
}
