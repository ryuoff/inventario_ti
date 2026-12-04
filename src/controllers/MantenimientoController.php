<?php
class MantenimientoController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    private function calcularEstatus(string $fecha): string {
        $hoy  = new DateTime(date('Y-m-d'));
        $f    = new DateTime($fecha);
        $diff = (int)$hoy->diff($f)->format('%r%a');
        if ($diff < 0)  return 'Vencido';
        if ($diff <= 1) return 'Urgente / Hoy';
        if ($diff <= 6) return 'Por Iniciar';
        return 'Programado';
    }

    public function index(): void {
        $buscar=$_GET['buscar']??''; $tipo=$_GET['tipo']??''; $estatus=$_GET['estatus']??'';
        $page=max(1,(int)($_GET['p']??1)); $perPage=20;
        try {
            $where=['1=1'];$params=[];
            if($buscar){$where[]="(m.folio LIKE ? OR m.id_activo LIKE ? OR m.tecnico LIKE ?)";$b="%$buscar%";$params[]=$b;$params[]=$b;$params[]=$b;}
            if($tipo){$where[]="m.tipo=?";$params[]=$tipo;}
            if($estatus){$where[]="m.estatus=?";$params[]=$estatus;}
            $w=implode(' AND ',$where);
            $stmtC=$this->db->prepare("SELECT COUNT(*) FROM mantenimientos m WHERE $w");$stmtC->execute($params);$total=(int)$stmtC->fetchColumn();
            $offset=($page-1)*$perPage;
            $stmt=$this->db->prepare("SELECT m.*,e.marca,e.modelo FROM mantenimientos m LEFT JOIN equipos e ON m.id_activo=e.id_activo WHERE $w ORDER BY m.fecha_inicio DESC LIMIT $perPage OFFSET $offset");
            $stmt->execute($params);$mantenimientos=$stmt->fetchAll();
        } catch(Exception $e){ $mantenimientos=[];$total=0;$error_db=$e->getMessage(); }
        $last_page=max(1,(int)ceil(($total??0)/$perPage));
        require SRC_PATH.'/views/mantenimiento/index.php';
    }

    public function create(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        $equipos=$this->db->query("SELECT id_activo,CONCAT(marca,' ',modelo) AS nombre FROM equipos ORDER BY id_activo")->fetchAll();
        $tecnicos=$this->db->query("SELECT nombre FROM usuarios WHERE rol IN ('admin','tecnico') AND activo=1 ORDER BY nombre")->fetchAll(PDO::FETCH_COLUMN);
        $mant=[];
        require SRC_PATH.'/views/mantenimiento/form.php';
    }

    public function store(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=mantenimiento');exit;}
        try {
            $fecha    = $_POST['fecha_inicio'] ?: date('Y-m-d');
            $estatus  = $this->calcularEstatus($fecha);
            $tecnico  = trim($_POST['tecnico'] ?? $_POST['tecnico_externo'] ?? '');
            $proveedor= ($_POST['tipo_servicio']??'')==='externo' ? ($_POST['proveedor_servicio']?:null) : null;
            $costo    = ($_POST['tipo_servicio']??'')==='externo' ? ($_POST['costo']?:0) : 0;
            // Generar folio único basado en el máximo existente, no en COUNT
            $maxFolio = $this->db->query(
                "SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(folio,'-',-1) AS UNSIGNED)),0)+1
                 FROM mantenimientos"
            )->fetchColumn();
            $folio = 'MNT-'.str_pad((int)$maxFolio, 4, '0', STR_PAD_LEFT);
            $this->db->prepare("INSERT INTO mantenimientos (folio,id_activo,tipo,descripcion,tecnico,proveedor_servicio,fecha_inicio,costo,estatus) VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([$folio,$_POST['id_activo'],$_POST['tipo'],trim($_POST['descripcion']??''),$tecnico,$proveedor,$fecha,$costo,$estatus]);
            Auth::flash('success',"Mantenimiento $folio registrado — Estatus: $estatus.");
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=mantenimiento');exit;
    }

    public function edit(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        try {
            $stmt=$this->db->prepare("SELECT * FROM mantenimientos WHERE id_mantenimiento=?");$stmt->execute([$_GET['id']??0]);$mant=$stmt->fetch();
            $equipos=$this->db->query("SELECT id_activo,CONCAT(marca,' ',modelo) AS nombre FROM equipos ORDER BY id_activo")->fetchAll();
            $tecnicos=$this->db->query("SELECT nombre FROM usuarios WHERE rol IN ('admin','tecnico') AND activo=1 ORDER BY nombre")->fetchAll(PDO::FETCH_COLUMN);
        } catch(Exception $e){ Auth::flash('error',$e->getMessage());header('Location: index.php?page=mantenimiento');exit; }
        if(!$mant){Auth::flash('error','No encontrado.');header('Location: index.php?page=mantenimiento');exit;}
        require SRC_PATH.'/views/mantenimiento/form.php';
    }

    public function update(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        try {
            $id = (int)($_GET['id']??0);
            $cur = $this->db->prepare("SELECT estatus FROM mantenimientos WHERE id_mantenimiento=?");
            $cur->execute([$id]);
            $curEstatus = $cur->fetchColumn();
            $fecha   = $_POST['fecha_inicio'] ?: date('Y-m-d');
            $estatus = in_array($curEstatus, ['En Proceso','Completado','Cancelado'])
                       ? $curEstatus : $this->calcularEstatus($fecha);
            $tecnico  = trim($_POST['tecnico'] ?? $_POST['tecnico_externo'] ?? '');
            $proveedor= ($_POST['tipo_servicio']??'')==='externo' ? ($_POST['proveedor_servicio']?:null) : null;
            $costo    = ($_POST['tipo_servicio']??'')==='externo' ? ($_POST['costo']?:0) : 0;
            $this->db->prepare("UPDATE mantenimientos SET id_activo=?,tipo=?,descripcion=?,tecnico=?,proveedor_servicio=?,fecha_inicio=?,fecha_fin=?,costo=?,estatus=? WHERE id_mantenimiento=?")
                ->execute([$_POST['id_activo'],$_POST['tipo'],trim($_POST['descripcion']??''),$tecnico,$proveedor,$fecha,$_POST['fecha_fin']?:null,$costo,$estatus,$id]);
            Auth::flash('success','Actualizado. Estatus: '.$estatus);
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=mantenimiento');exit;
    }

    public function iniciar(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        try {
            $this->db->prepare("UPDATE mantenimientos SET estatus='En Proceso' WHERE id_mantenimiento=?")
                ->execute([(int)($_GET['id']??0)]);
            Auth::flash('success','Mantenimiento iniciado.');
        } catch(Exception $e){ Auth::flash('error',$e->getMessage()); }
        header('Location: index.php?page=mantenimiento');exit;
    }

    // Muestra el formulario de reporte de cierre
    public function reporte(): void {
        $id = (int)($_GET['id']??0);
        try {
            $stmt = $this->db->prepare(
                "SELECT m.*, e.marca, e.modelo
                 FROM mantenimientos m
                 LEFT JOIN equipos e ON m.id_activo = e.id_activo
                 WHERE m.id_mantenimiento = ?"
            );
            $stmt->execute([$id]);
            $mant = $stmt->fetch();
        } catch(Exception $e) {
            Auth::flash('error', $e->getMessage());
            header('Location: index.php?page=mantenimiento'); exit;
        }
        if (!$mant) {
            Auth::flash('error', 'Registro no encontrado.');
            header('Location: index.php?page=mantenimiento'); exit;
        }
        require SRC_PATH . '/views/mantenimiento/reporte.php';
    }

    public function completar(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        $id = (int)($_GET['id']??0);
        try {
            $stmt = $this->db->prepare(
                "SELECT m.*, e.marca, e.modelo
                 FROM mantenimientos m
                 LEFT JOIN equipos e ON m.id_activo = e.id_activo
                 WHERE m.id_mantenimiento = ?"
            );
            $stmt->execute([$id]);
            $mant = $stmt->fetch();
        } catch(Exception $e){
            Auth::flash('error', $e->getMessage());
            header('Location: index.php?page=mantenimiento'); exit;
        }
        if (!$mant) {
            Auth::flash('error', 'Mantenimiento no encontrado.');
            header('Location: index.php?page=mantenimiento'); exit;
        }
        require SRC_PATH . '/views/mantenimiento/completar.php';
    }

    // Guarda el reporte y marca como Completado
    public function guardarReporte(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=mantenimiento'); exit;
        }
        $id = (int)($_GET['id']??0);
        try {
            $fechaFin    = $_POST['fecha_fin']                ?: date('Y-m-d');
            $costo       = (float)($_POST['costo']            ?? 0);
            $acciones    = trim($_POST['acciones_realizadas'] ?? '');
            $refacciones = trim($_POST['refacciones_usadas']  ?? '') ?: null;
            $orden       = trim($_POST['numero_orden_servicio']?? '') ?: null;
            $proximo     = $_POST['proximo_mant']             ?: null;
            $resultado   = $_POST['resultado_servicio']       ?? 'Exitoso';

            // Consolidar campos extra en descripcion (no existen como columnas propias)
            $extra = '';
            $diag  = trim($_POST['diagnostico']  ?? '');
            $causa = trim($_POST['causa_raiz']   ?? '');
            $observ= trim($_POST['observaciones']?? '');
            if ($diag)   $extra .= "

[Diagnóstico]
"     . $diag;
            if ($causa)  $extra .= "

[Causa / Estado previo / Mediciones]
" . $causa;
            if ($observ) $extra .= "

[Observaciones]
"   . $observ;
            if ($resultado !== 'Exitoso') $extra .= "

[Resultado: $resultado]";

            $this->db->prepare(
                "UPDATE mantenimientos SET
                    estatus               = 'Completado',
                    fecha_fin             = ?,
                    costo                 = ?,
                    acciones_realizadas   = ?,
                    refacciones_usadas    = ?,
                    numero_orden_servicio = ?,
                    proximo_mant          = ?,
                    descripcion           = CONCAT(COALESCE(descripcion,''), ?)
                 WHERE id_mantenimiento   = ?"
            )->execute([$fechaFin, $costo, $acciones, $refacciones, $orden, $proximo, $extra, $id]);

            Auth::flash('success', 'Reporte guardado. Mantenimiento completado.');

            // Procesar fotos de evidencia
            if (!empty($_FILES['evidencias']['name'][0])) {
                $uploadDir = dirname(__DIR__, 3) . '/public/uploads/evidencias/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $momentos  = $_POST['momentos'] ?? [];
                $allowed   = ['image/jpeg','image/png','image/webp'];
                foreach ($_FILES['evidencias']['tmp_name'] as $k => $tmp) {
                    if (!is_uploaded_file($tmp)) continue;
                    $mime = mime_content_type($tmp);
                    if (!in_array($mime, $allowed)) continue;
                    if ($_FILES['evidencias']['size'][$k] > 5 * 1024 * 1024) continue;
                    $ext      = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime] ?? 'jpg';
                    $nombre   = 'ev_' . $id . '_' . uniqid() . '.' . $ext;
                    $ruta     = $uploadDir . $nombre;
                    if (move_uploaded_file($tmp, $ruta)) {
                        $momento  = $momentos[$k] ?? 'General';
                        $original = $_FILES['evidencias']['name'][$k];
                        $kb       = (int)($_FILES['evidencias']['size'][$k] / 1024);
                        $this->db->prepare(
                            "INSERT INTO mant_evidencias
                             (id_mantenimiento, nombre_original, nombre_archivo, ruta, tipo_mime, tamano_kb, momento, subido_por)
                             VALUES (?,?,?,?,?,?,?,?)"
                        )->execute([$id, $original, $nombre, 'uploads/evidencias/'.$nombre, $mime, $kb, $momento, Auth::id()]);
                    }
                }
            }
        } catch(Exception $e){
            Auth::flash('error', 'Error al guardar: ' . $e->getMessage());
        }
        header('Location: index.php?page=mantenimiento'); exit;
    }

    public function delete(): void {
        Auth::requireRole([ROL_ADMIN]);
        try { $this->db->prepare("DELETE FROM mantenimientos WHERE id_mantenimiento=?")->execute([$_GET['id']??0]); Auth::flash('success','Eliminado.'); }
        catch(Exception $e){ Auth::flash('error','No se puede eliminar.'); }
        header('Location: index.php?page=mantenimiento');exit;
    }
}
