<?php
class MovilesController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        $buscar=$_GET['buscar']??''; $page=max(1,(int)($_GET['p']??1)); $perPage=20;
        try {
            $where=['1=1']; $params=[];
            if($buscar){ $where[]="(dm.imei LIKE ? OR dm.marca LIKE ? OR dm.modelo LIKE ? OR dm.usuario_asignado LIKE ?)"; $b="%$buscar%"; $params=[$b,$b,$b,$b]; }
            $w=implode(' AND ',$where);
            $stmtC=$this->db->prepare("SELECT COUNT(*) FROM dispositivos_moviles dm WHERE $w"); $stmtC->execute($params); $total=(int)$stmtC->fetchColumn();
            $offset=($page-1)*$perPage;
            $stmt=$this->db->prepare("SELECT dm.*,s.nombre AS estado,a.nombre AS area FROM dispositivos_moviles dm JOIN estados_equipo s ON dm.id_estado=s.id_estado LEFT JOIN areas a ON dm.id_area=a.id_area WHERE $w ORDER BY dm.id_movil DESC LIMIT $perPage OFFSET $offset");
            $stmt->execute($params); $moviles=$stmt->fetchAll();
        } catch(Exception $e){ $moviles=[];$total=0;$error_db=$e->getMessage(); }
        $last_page=max(1,(int)ceil(($total??0)/$perPage));
        require SRC_PATH.'/views/moviles/index.php';
    }

    public function create(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        $estados=$this->db->query("SELECT * FROM estados_equipo ORDER BY nombre")->fetchAll();
        $areas=$this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();
        $movil=[];
        require SRC_PATH.'/views/moviles/form.php';
    }

    public function store(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=moviles'); exit; }
        try {
            $this->db->prepare("INSERT INTO dispositivos_moviles (tipo,marca,modelo,imei,numero_serie,numero_telefono,operadora,id_estado,id_area,usuario_asignado,fecha_compra,garantia_hasta,costo,observaciones) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([$_POST['tipo'],$_POST['marca'],$_POST['modelo'],$_POST['imei']?:null,$_POST['numero_serie']?:null,$_POST['numero_telefono']?:null,$_POST['operadora']?:null,(int)$_POST['id_estado'],$_POST['id_area']?:null,$_POST['usuario_asignado']?:null,$_POST['fecha_compra']?:null,$_POST['garantia_hasta']?:null,$_POST['costo']?:null,$_POST['observaciones']?:null]);
            $newId = (int)$this->db->lastInsertId();
            // Registrar en hist_moviles
            $this->historial($newId, 'registro', '', trim($_POST['marca'].' '.$_POST['modelo']));
            // Registrar en auditoria_general
            Audit::log('moviles','INSERT',(string)$newId,'','',trim($_POST['marca'].' '.$_POST['modelo']).' registrado');
            Auth::flash('success','Dispositivo registrado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=moviles'); exit;
    }

    public function edit(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        try {
            $stmt=$this->db->prepare("SELECT * FROM dispositivos_moviles WHERE id_movil=?"); $stmt->execute([$_GET['id']??0]); $movil=$stmt->fetch();
            $estados=$this->db->query("SELECT * FROM estados_equipo ORDER BY nombre")->fetchAll();
            $areas=$this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();
        } catch(Exception $e){ Auth::flash('error',$e->getMessage()); header('Location: index.php?page=moviles'); exit; }
        if(!$movil){ Auth::flash('error','No encontrado.'); header('Location: index.php?page=moviles'); exit; }
        require SRC_PATH.'/views/moviles/form.php';
    }

    public function update(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        $id = (int)($_GET['id']??0);
        try {
            // Obtener valores anteriores para el historial
            $anterior = $this->db->prepare("SELECT dm.*,s.nombre AS estado FROM dispositivos_moviles dm JOIN estados_equipo s ON dm.id_estado=s.id_estado WHERE id_movil=?");
            $anterior->execute([$id]); $ant = $anterior->fetch();

            $this->db->prepare("UPDATE dispositivos_moviles SET tipo=?,marca=?,modelo=?,imei=?,numero_serie=?,numero_telefono=?,operadora=?,id_estado=?,id_area=?,usuario_asignado=?,fecha_compra=?,garantia_hasta=?,costo=?,observaciones=? WHERE id_movil=?")
                ->execute([$_POST['tipo'],$_POST['marca'],$_POST['modelo'],$_POST['imei']?:null,$_POST['numero_serie']?:null,$_POST['numero_telefono']?:null,$_POST['operadora']?:null,(int)$_POST['id_estado'],$_POST['id_area']?:null,$_POST['usuario_asignado']?:null,$_POST['fecha_compra']?:null,$_POST['garantia_hasta']?:null,$_POST['costo']?:null,$_POST['observaciones']?:null,$id]);

            // Registrar cambios relevantes en hist_moviles
            $campos = [
                'usuario_asignado' => 'usuario_asignado',
                'id_estado'        => 'estado',
                'observaciones'    => 'observaciones',
            ];
            foreach($campos as $postKey => $campo) {
                $valNuevo = $_POST[$postKey] ?? '';
                $valAnt   = $ant[$postKey] ?? '';
                if((string)$valNuevo !== (string)$valAnt) {
                    $this->historial($id, $campo, (string)$valAnt, (string)$valNuevo);
                }
            }
            Audit::log('moviles','UPDATE',(string)$id,'','','Dispositivo actualizado');
            Auth::flash('success','Dispositivo actualizado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=moviles'); exit;
    }

    public function delete(): void {
        Auth::requireRole([ROL_ADMIN]);
        $id = (int)($_GET['id']??0);
        try {
            $stmt = $this->db->prepare("SELECT CONCAT(marca,' ',modelo) AS nombre FROM dispositivos_moviles WHERE id_movil=?");
            $stmt->execute([$id]); $nombre = $stmt->fetchColumn() ?: "ID $id";
            $this->db->prepare("DELETE FROM dispositivos_moviles WHERE id_movil=?")->execute([$id]);
            Audit::log('moviles','DELETE',(string)$id,'','','Eliminado: '.$nombre);
            Auth::flash('success','Eliminado.');
        } catch(Exception $e){ Auth::flash('error','No se puede eliminar.'); }
        header('Location: index.php?page=moviles'); exit;
    }

    // Inserta registro en hist_moviles
    private function historial(int $id_movil, string $campo, string $anterior, string $nuevo): void {
        try {
            $this->db->prepare(
                "INSERT INTO hist_moviles (id_movil, campo, valor_anterior, valor_nuevo, modificado_por, ip_origen)
                 VALUES (?,?,?,?,?,?)"
            )->execute([
                $id_movil, $campo,
                $anterior ?: null,
                $nuevo     ?: null,
                Auth::user()['nombre'] ?? 'Sistema',
                $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch(Exception $e) {
            // Silencioso si hist_moviles no existe
        }
    }
}
