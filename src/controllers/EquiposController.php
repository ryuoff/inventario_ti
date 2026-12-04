<?php
class EquiposController {
    private EquipoModel $model;

    public function __construct() {
        $this->model = new EquipoModel();
        $this->db    = Database::connect();
    }

    // GET  ?page=equipos
    public function index(): void {
        $filters = [
            'estado' => $_GET['estado'] ?? '',
            'tipo'   => $_GET['tipo']   ?? '',
            'area'   => $_GET['area']   ?? '',
            'buscar' => $_GET['buscar'] ?? '',
        ];
        $page    = max(1, (int)($_GET['p'] ?? 1));
        $result  = $this->model->getAllCompleto($filters, $page);

        $tipos   = $this->db->query("SELECT * FROM tipos_equipo ORDER BY nombre")->fetchAll();
        $estados = $this->db->query("SELECT * FROM estados_equipo ORDER BY nombre")->fetchAll();
        $areas   = $this->db->query("SELECT * FROM areas ORDER BY nombre")->fetchAll();

        require SRC_PATH . '/views/equipos/index.php';
    }

    // GET  ?page=equipos&action=show&id=ACT-001
    public function show(): void {
        $id     = $_GET['id'] ?? '';
        $equipo = $this->model->find($id);
        if (!$equipo) { Response::redirectWithFlash('equipos','error','Equipo no encontrado.'); }

        $timeline  = $this->model->getTimeline($id);
        $tickets   = $this->db->prepare("SELECT * FROM tickets WHERE id_activo = ? ORDER BY fecha_apertura DESC");
        $tickets->execute([$id]);
        $tickets   = $tickets->fetchAll();

        $mantenimientos = $this->db->prepare("SELECT * FROM mantenimientos WHERE id_activo = ? ORDER BY fecha_inicio DESC");
        $mantenimientos->execute([$id]);
        $mantenimientos = $mantenimientos->fetchAll();

        // Programas de mantenimiento anuales que incluyen este equipo
        try {
            $stmt_prog = $this->db->prepare(
                "SELECT p.*, e.estatus AS ejec_estatus, e.mes AS ejec_mes, e.anio AS ejec_anio, e.fecha_real
                 FROM mantenimientos_programados p
                 JOIN prog_mant_equipos pe ON pe.id_programa = p.id
                 LEFT JOIN prog_mant_ejecuciones e ON e.id_programa = p.id
                   AND e.anio = YEAR(CURDATE())
                   AND e.mes = p.mes_programado
                 WHERE pe.id_activo = ? AND p.activo = 1
                 ORDER BY p.mes_programado"
            );
            $stmt_prog->execute([$id]);
            $programas_mant = $stmt_prog->fetchAll();
        } catch(\Exception $e) { $programas_mant = []; }

        require SRC_PATH . '/views/equipos/show.php';
    }

    // GET  ?page=equipos&action=create
    public function create(): void {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        $this->loadCatalogos();
        require SRC_PATH . '/views/equipos/form.php';
    }

    // POST ?page=equipos&action=store
    public function store(): void {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { Response::redirect('equipos'); }

        $data = $this->sanitize($_POST);
        try {
            $this->model->insert($data);
            Audit::log('equipos','INSERT',$data['id_activo'],'','','Nuevo equipo registrado');
            Response::redirectWithFlash('equipos', 'success', "Equipo {$data['id_activo']} registrado correctamente.");
        } catch (PDOException $e) {
            Auth::flash('error', 'Error al guardar: ' . $e->getMessage());
            $this->loadCatalogos();
            require SRC_PATH . '/views/equipos/form.php';
        }
    }

    // GET  ?page=equipos&action=edit&id=ACT-001
    public function edit(): void {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        $equipo = $this->model->find($_GET['id'] ?? '');
        if (!$equipo) { Response::redirectWithFlash('equipos','error','Equipo no encontrado.'); }
        $this->loadCatalogos();
        require SRC_PATH . '/views/equipos/form.php';
    }

    // POST ?page=equipos&action=update&id=ACT-001
    public function update(): void {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { Response::redirect('equipos'); }

        $id   = $_GET['id'] ?? '';
        $data = $this->sanitize($_POST);
        unset($data['id_activo']); // PK no se actualiza

        try {
            $this->model->update($id, $data);
            Audit::log('equipos','UPDATE',$id,'','','Equipo actualizado');
            Response::redirectWithFlash('equipos', 'success', "Equipo {$id} actualizado correctamente.");
        } catch (PDOException $e) {
            Auth::flash('error', 'Error al actualizar: ' . $e->getMessage());
            Response::redirect('equipos');
        }
    }

    // POST ?page=equipos&action=delete&id=ACT-001
    public function delete(): void {
        Auth::requireRole([ROL_ADMIN]);
        $id = $_GET['id'] ?? '';
        try {
            $this->model->delete($id);
            Response::redirectWithFlash('equipos', 'success', "Equipo {$id} eliminado.");
        } catch (PDOException $e) {
            Response::redirectWithFlash('equipos', 'error', 'No se puede eliminar: tiene registros asociados.');
        }
    }

    // GET  ?page=equipos&action=exportCsv
    public function exportCsv(): void {
        $result = $this->model->getAllCompleto([], 1, 9999);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="equipos_' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, array_keys($result['data'][0] ?? []));
        foreach ($result['data'] as $row) fputcsv($out, $row);
        fclose($out);
        exit;
    }

    // ── Privados ──────────────────────────────────────────────
    private function sanitize(array $post): array {
        $campos = ['id_activo','id_tipo','marca','modelo','numero_serie','procesador',
                   'ram_gb','almacenamiento','sistema_operativo','monitor','perifericos',
                   'usuario_asignado','id_area','ubicacion_fisica','id_estado',
                   'fecha_compra','garantia_hasta','id_proveedor','costo','observaciones'];
        $data = [];
        foreach ($campos as $campo) {
            $v = trim($_POST[$campo] ?? '');
            $data[$campo] = $v === '' ? null : $v;
        }
        return $data;
    }

    private function loadCatalogos(): void {
        $this->tipos      = $this->db->query("SELECT * FROM tipos_equipo    ORDER BY nombre")->fetchAll();
        $this->estados    = $this->db->query("SELECT * FROM estados_equipo  ORDER BY nombre")->fetchAll();
        $this->areas      = $this->db->query("SELECT * FROM areas           ORDER BY nombre")->fetchAll();
        $this->proveedores= $this->db->query("SELECT * FROM proveedores     ORDER BY nombre")->fetchAll();
    }
}
