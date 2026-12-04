<?php
class RedController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        try {
            $ips=$this->db->query("SELECT d.*,v.nombre AS vlan,v.numero_vlan,e.marca,e.modelo FROM direcciones_ip d LEFT JOIN vlans v ON d.id_vlan=v.id_vlan LEFT JOIN equipos e ON d.id_activo=e.id_activo ORDER BY INET_ATON(d.direccion_ip)")->fetchAll();
            $vlans=$this->db->query("SELECT * FROM vlans ORDER BY numero_vlan")->fetchAll();
        } catch(Exception $e){ $ips=[];$vlans=[];$error_db=$e->getMessage(); }
        require SRC_PATH.'/views/red/index.php';
    }

    public function createIp(): void {
        try {
            $vlans=$this->db->query("SELECT * FROM vlans ORDER BY numero_vlan")->fetchAll();
            $equipos=$this->db->query("SELECT id_activo,CONCAT(marca,' ',modelo) AS nombre FROM equipos ORDER BY id_activo")->fetchAll();
        } catch(Exception $e){ $vlans=[];$equipos=[]; }
        $ip=[];
        require SRC_PATH.'/views/red/form_ip.php';
    }

    public function storeIp(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=red');exit;}
        try {
            $this->db->prepare("INSERT INTO direcciones_ip (direccion_ip,id_vlan,tipo,id_activo,hostname,mac_address,descripcion,en_uso,fecha_asignacion) VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([trim($_POST['direccion_ip']),$_POST['id_vlan']?:null,$_POST['tipo']??'Estática',$_POST['id_activo']?:null,trim($_POST['hostname']??''),trim($_POST['mac_address']??''),trim($_POST['descripcion']??''),(int)($_POST['en_uso']??1),$_POST['fecha_asignacion']?:date('Y-m-d')]);
            Auth::flash('success','Dirección IP registrada.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=red');exit;
    }

    public function editIp(): void {
        try {
            $stmt=$this->db->prepare("SELECT * FROM direcciones_ip WHERE id_ip=?");$stmt->execute([$_GET['id']??0]);$ip=$stmt->fetch();
            $vlans=$this->db->query("SELECT * FROM vlans ORDER BY numero_vlan")->fetchAll();
            $equipos=$this->db->query("SELECT id_activo,CONCAT(marca,' ',modelo) AS nombre FROM equipos ORDER BY id_activo")->fetchAll();
        } catch(Exception $e){ Auth::flash('error',$e->getMessage());header('Location: index.php?page=red');exit; }
        if(!$ip){Auth::flash('error','No encontrado.');header('Location: index.php?page=red');exit;}
        require SRC_PATH.'/views/red/form_ip.php';
    }

    public function updateIp(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=red');exit;}
        try {
            $this->db->prepare("UPDATE direcciones_ip SET direccion_ip=?,id_vlan=?,tipo=?,id_activo=?,hostname=?,mac_address=?,descripcion=?,en_uso=? WHERE id_ip=?")
                ->execute([trim($_POST['direccion_ip']),$_POST['id_vlan']?:null,$_POST['tipo']??'Estática',$_POST['id_activo']?:null,trim($_POST['hostname']??''),trim($_POST['mac_address']??''),trim($_POST['descripcion']??''),(int)($_POST['en_uso']??1),(int)($_GET['id']??0)]);
            Auth::flash('success','IP actualizada.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=red');exit;
    }

    public function deleteIp(): void {
        try { $this->db->prepare("DELETE FROM direcciones_ip WHERE id_ip=?")->execute([$_GET['id']??0]); Auth::flash('success','IP eliminada.'); }
        catch(Exception $e){ Auth::flash('error','No se puede eliminar.'); }
        header('Location: index.php?page=red');exit;
    }

    public function createVlan(): void {
        $vlan=[];
        require SRC_PATH.'/views/red/form_vlan.php';
    }

    public function storeVlan(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=red');exit;}
        try {
            $this->db->prepare("INSERT INTO vlans (numero_vlan,nombre,descripcion,subred,gateway,dns_primario,dns_secundario) VALUES (?,?,?,?,?,?,?)")
                ->execute([(int)$_POST['numero_vlan'],trim($_POST['nombre']),trim($_POST['descripcion']??''),trim($_POST['subred']??''),trim($_POST['gateway']??''),trim($_POST['dns_primario']??''),trim($_POST['dns_secundario']??'')]);
            Auth::flash('success','VLAN registrada.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=red');exit;
    }

    public function editVlan(): void {
        $stmt=$this->db->prepare("SELECT * FROM vlans WHERE id_vlan=?");$stmt->execute([$_GET['id']??0]);$vlan=$stmt->fetch();
        if(!$vlan){Auth::flash('error','No encontrado.');header('Location: index.php?page=red');exit;}
        require SRC_PATH.'/views/red/form_vlan.php';
    }

    public function updateVlan(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=red');exit;}
        try {
            $this->db->prepare("UPDATE vlans SET numero_vlan=?,nombre=?,descripcion=?,subred=?,gateway=?,dns_primario=?,dns_secundario=? WHERE id_vlan=?")
                ->execute([(int)$_POST['numero_vlan'],trim($_POST['nombre']),trim($_POST['descripcion']??''),trim($_POST['subred']??''),trim($_POST['gateway']??''),trim($_POST['dns_primario']??''),trim($_POST['dns_secundario']??''),(int)($_GET['id']??0)]);
            Auth::flash('success','VLAN actualizada.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=red');exit;
    }

    public function deleteVlan(): void {
        try { $this->db->prepare("DELETE FROM vlans WHERE id_vlan=?")->execute([$_GET['id']??0]); Auth::flash('success','VLAN eliminada.'); }
        catch(Exception $e){ Auth::flash('error','No se puede eliminar: tiene IPs asignadas.'); }
        header('Location: index.php?page=red');exit;
    }
}
