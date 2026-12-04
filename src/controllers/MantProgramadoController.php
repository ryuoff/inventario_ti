<?php
class MantProgramadoController {
    private PDO $db;
    public function __construct() {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        $this->db = Database::connect();
    }

    public function index(): void {
        $anio = (int)($_GET['anio'] ?? date('Y'));
        try {
            // Todos los programas activos
            $programas = $this->db->query(
                "SELECT p.*,
                 (SELECT COUNT(*) FROM prog_mant_equipos WHERE id_programa=p.id) AS total_equipos,
                 (SELECT COUNT(*) FROM prog_mant_ejecuciones WHERE id_programa=p.id AND anio=".intval($anio)." AND estatus='Completado') AS completados_anio,
                 (SELECT COUNT(*) FROM prog_mant_ejecuciones WHERE id_programa=p.id AND anio=".intval($anio).") AS total_ejecuciones_anio
                 FROM mantenimientos_programados p
                 ORDER BY p.mes_programado, p.nombre"
            )->fetchAll();

            // Ejecuciones del año para el calendario
            $ejecuciones = $this->db->prepare(
                "SELECT e.*, p.nombre AS programa, p.tipo, p.frecuencia, p.mes_programado, p.dia_programado
                 FROM prog_mant_ejecuciones e
                 JOIN mantenimientos_programados p ON e.id_programa = p.id
                 WHERE e.anio = ? ORDER BY e.mes, p.nombre"
            );
            $ejecuciones->execute([$anio]);
            $ejecuciones = $ejecuciones->fetchAll();

            // Agrupar ejecuciones por mes
            $por_mes = [];
            foreach($ejecuciones as $e) $por_mes[$e['mes']][] = $e;

            // Próximas pendientes (año actual y siguiente)
            $proximas = $this->db->prepare(
                "SELECT e.*, p.nombre AS programa, p.tipo, p.tecnico_responsable, p.dia_programado
                 FROM prog_mant_ejecuciones e
                 JOIN mantenimientos_programados p ON e.id_programa = p.id
                 WHERE e.estatus IN ('Pendiente','En Proceso')
                 AND (e.anio > ? OR (e.anio = ? AND e.mes >= ?))
                 ORDER BY e.anio, e.mes LIMIT 10"
            );
            $proximas->execute([$anio, $anio, (int)date('n')]);
            $proximas = $proximas->fetchAll();

        } catch(\Exception $e){ $programas=[]; $ejecuciones=[]; $por_mes=[]; $proximas=[]; $error_db=$e->getMessage(); }
        require SRC_PATH.'/views/mant_programado/index.php';
    }

    public function create(): void {
        $programa = [];
        $equipos  = $this->getEquipos();
        $tecnicos = $this->getTecnicos();
        require SRC_PATH.'/views/mant_programado/form.php';
    }

    public function store(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=mant_programado'); exit; }
        try {
            $this->db->prepare(
                "INSERT INTO mantenimientos_programados (nombre,descripcion,tipo,frecuencia,mes_programado,dia_programado,tecnico_responsable,proveedor,costo_estimado,notas)
                 VALUES (?,?,?,?,?,?,?,?,?,?)"
            )->execute([
                trim($_POST['nombre']),
                trim($_POST['descripcion']??''),
                $_POST['tipo'],
                $_POST['frecuencia'],
                (int)$_POST['mes_programado'],
                $_POST['dia_programado']?:null,
                trim($_POST['tecnico_responsable']??''),
                trim($_POST['proveedor']??''),
                floatval($_POST['costo_estimado']??0),
                trim($_POST['notas']??''),
            ]);
            $id = (int)$this->db->lastInsertId();

            // Asociar equipos
            if(!empty($_POST['equipos']) && is_array($_POST['equipos'])) {
                $stmt = $this->db->prepare("INSERT INTO prog_mant_equipos (id_programa,id_activo) VALUES (?,?)");
                foreach($_POST['equipos'] as $eq) {
                    if(trim($eq)) $stmt->execute([$id, trim($eq)]);
                }
            }

            // Generar ejecuciones para los próximos 2 años
            $this->generarEjecuciones($id);

            Auth::flash('success', 'Programa de mantenimiento creado correctamente.');
        } catch(\Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=mant_programado'); exit;
    }

    public function edit(): void {
        $id = (int)($_GET['id']??0);
        try {
            $programa = $this->db->prepare("SELECT * FROM mantenimientos_programados WHERE id=?")->execute([$id]) ?
                        $this->db->prepare("SELECT * FROM mantenimientos_programados WHERE id=?")->execute([$id]) : null;
            $stmt = $this->db->prepare("SELECT * FROM mantenimientos_programados WHERE id=?");
            $stmt->execute([$id]); $programa = $stmt->fetch();
            if(!$programa){ Auth::flash('error','No encontrado.'); header('Location: index.php?page=mant_programado'); exit; }
            $stmt2 = $this->db->prepare("SELECT id_activo FROM prog_mant_equipos WHERE id_programa=?");
            $stmt2->execute([$id]);
            $equipos_sel = $stmt2->fetchAll(PDO::FETCH_COLUMN);
        } catch(\Exception $e){ Auth::flash('error',$e->getMessage()); header('Location: index.php?page=mant_programado'); exit; }
        $equipos  = $this->getEquipos();
        $tecnicos = $this->getTecnicos();
        require SRC_PATH.'/views/mant_programado/form.php';
    }

    public function update(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=mant_programado'); exit; }
        $id = (int)($_GET['id']??0);
        try {
            $this->db->prepare(
                "UPDATE mantenimientos_programados SET nombre=?,descripcion=?,tipo=?,frecuencia=?,mes_programado=?,dia_programado=?,tecnico_responsable=?,proveedor=?,costo_estimado=?,notas=?,activo=? WHERE id=?"
            )->execute([
                trim($_POST['nombre']),
                trim($_POST['descripcion']??''),
                $_POST['tipo'],
                $_POST['frecuencia'],
                (int)$_POST['mes_programado'],
                $_POST['dia_programado']?:null,
                trim($_POST['tecnico_responsable']??''),
                trim($_POST['proveedor']??''),
                floatval($_POST['costo_estimado']??0),
                trim($_POST['notas']??''),
                isset($_POST['activo'])?1:0,
                $id
            ]);
            // Actualizar equipos
            $this->db->prepare("DELETE FROM prog_mant_equipos WHERE id_programa=?")->execute([$id]);
            if(!empty($_POST['equipos']) && is_array($_POST['equipos'])) {
                $stmt = $this->db->prepare("INSERT INTO prog_mant_equipos (id_programa,id_activo) VALUES (?,?)");
                foreach($_POST['equipos'] as $eq) if(trim($eq)) $stmt->execute([$id, trim($eq)]);
            }
            Auth::flash('success','Programa actualizado.');
        } catch(\Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=mant_programado'); exit;
    }

    public function delete(): void {
        $id = (int)($_GET['id']??0);
        try {
            $this->db->prepare("DELETE FROM mantenimientos_programados WHERE id=?")->execute([$id]);
            Auth::flash('success','Programa eliminado.');
        } catch(\Exception $e){ Auth::flash('error','No se puede eliminar.'); }
        header('Location: index.php?page=mant_programado'); exit;
    }

    public function actualizarEjecucion(): void {
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=mant_programado'); exit; }
        $id_ejec = (int)$_POST['id_ejecucion'];
        $estatus = $_POST['estatus'];
        try {
            $sql = "UPDATE prog_mant_ejecuciones SET estatus=?, completado_por=?, notas=?";
            $params = [$estatus, Auth::user()['nombre'], trim($_POST['notas']??'')];
            if($estatus === 'Completado') { $sql .= ", fecha_real=?"; $params[] = date('Y-m-d'); }
            $sql .= " WHERE id=?"; $params[] = $id_ejec;
            $this->db->prepare($sql)->execute($params);
            Auth::flash('success','Ejecución actualizada.');
        } catch(\Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        $anio = $_POST['anio'] ?? date('Y');
        header("Location: index.php?page=mant_programado&anio=$anio"); exit;
    }

    private function generarEjecuciones(int $id): void {
        $stmt = $this->db->prepare("SELECT frecuencia, mes_programado FROM mantenimientos_programados WHERE id=?");
        $stmt->execute([$id]); $prog = $stmt->fetch();
        if(!$prog) return;

        $meses = match($prog['frecuencia']) {
            'Mensual'     => [1,2,3,4,5,6,7,8,9,10,11,12],
            'Trimestral'  => [$prog['mes_programado'], ($prog['mes_programado']+3-1)%12+1, ($prog['mes_programado']+6-1)%12+1, ($prog['mes_programado']+9-1)%12+1],
            'Semestral'   => [$prog['mes_programado'], ($prog['mes_programado']+6-1)%12+1],
            default       => [$prog['mes_programado']], // Anual
        };

        $insert = $this->db->prepare("INSERT IGNORE INTO prog_mant_ejecuciones (id_programa,anio,mes) VALUES (?,?,?)");
        $anioActual = (int)date('Y');
        foreach([$anioActual, $anioActual+1] as $anio) {
            foreach($meses as $mes) {
                try { $insert->execute([$id, $anio, $mes]); } catch(\Exception $e) {}
            }
        }
    }

    private function getEquipos(): array {
        try { return $this->db->query("SELECT id_activo, CONCAT(marca,' ',modelo,' (',id_activo,')') AS nombre FROM equipos ORDER BY id_activo")->fetchAll(); }
        catch(\Exception $e){ return []; }
    }
    private function getTecnicos(): array {
        try { return $this->db->query("SELECT nombre FROM usuarios WHERE rol IN ('admin','tecnico') AND activo=1 ORDER BY nombre")->fetchAll(PDO::FETCH_COLUMN); }
        catch(\Exception $e){ return []; }
    }
}
