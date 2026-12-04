<?php
class RacksController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        try {
            $racks = $this->db->query(
                "SELECT r.*, u.nombre AS ubicacion,
                 (SELECT COUNT(*) FROM equipos e WHERE e.id_rack=r.id_rack) AS equipos_count
                 FROM racks r LEFT JOIN ubicaciones_dc u ON r.id_ubicacion=u.id_ubicacion
                 ORDER BY u.nombre, r.nombre"
            )->fetchAll();
            $ubicaciones = $this->db->query("SELECT * FROM ubicaciones_dc ORDER BY nombre")->fetchAll();
        } catch(Exception $e){ $racks=[];$ubicaciones=[];$error_db=$e->getMessage(); }
        require SRC_PATH.'/views/racks/index.php';
    }

    public function create(): void {
        try { $ubicaciones=$this->db->query("SELECT * FROM ubicaciones_dc ORDER BY nombre")->fetchAll(); }
        catch(Exception $e){ $ubicaciones=[]; }
        $rack=[];
        require SRC_PATH.'/views/racks/form.php';
    }

    public function store(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=racks');exit;}
        try {
            $this->db->prepare("INSERT INTO racks (nombre,id_ubicacion,unidades_u,marca,modelo,numero_serie,tipo,consumo_watts,notas) VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([trim($_POST['nombre']),(int)$_POST['id_ubicacion'],(int)($_POST['unidades_u']??42),trim($_POST['marca']??''),trim($_POST['modelo']??''),trim($_POST['numero_serie']??''),$_POST['tipo']??'Cerrado',$_POST['consumo_watts']?:null,trim($_POST['notas']??'')]);
            Auth::flash('success','Rack registrado correctamente.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=racks');exit;
    }

    public function edit(): void {
        try {
            $stmt=$this->db->prepare("SELECT * FROM racks WHERE id_rack=?");$stmt->execute([$_GET['id']??0]);$rack=$stmt->fetch();
            $ubicaciones=$this->db->query("SELECT * FROM ubicaciones_dc ORDER BY nombre")->fetchAll();
        } catch(Exception $e){ Auth::flash('error',$e->getMessage());header('Location: index.php?page=racks');exit; }
        if(!$rack){Auth::flash('error','No encontrado.');header('Location: index.php?page=racks');exit;}
        require SRC_PATH.'/views/racks/form.php';
    }

    public function update(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=racks');exit;}
        try {
            $this->db->prepare("UPDATE racks SET nombre=?,id_ubicacion=?,unidades_u=?,marca=?,modelo=?,numero_serie=?,tipo=?,consumo_watts=?,notas=? WHERE id_rack=?")
                ->execute([trim($_POST['nombre']),(int)$_POST['id_ubicacion'],(int)($_POST['unidades_u']??42),trim($_POST['marca']??''),trim($_POST['modelo']??''),trim($_POST['numero_serie']??''),$_POST['tipo']??'Cerrado',$_POST['consumo_watts']?:null,trim($_POST['notas']??''),(int)($_GET['id']??0)]);
            Auth::flash('success','Rack actualizado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=racks');exit;
    }

    public function delete(): void {
        try { $this->db->prepare("DELETE FROM racks WHERE id_rack=?")->execute([$_GET['id']??0]); Auth::flash('success','Rack eliminado.'); }
        catch(Exception $e){ Auth::flash('error','No se puede eliminar: tiene equipos asociados.'); }
        header('Location: index.php?page=racks');exit;
    }
}
