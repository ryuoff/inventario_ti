<?php
class LicenciasController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        $buscar = $_GET['buscar'] ?? '';
        $page   = max(1,(int)($_GET['p'] ?? 1));
        $perPage= 20;

        try {
            $where = ['1=1']; $params = [];
            if ($buscar) {
                $where[] = "(s.nombre LIKE ? OR l.clave_producto LIKE ? OR l.tipo_licencia LIKE ?)";
                $b = "%$buscar%"; $params[] = $b; $params[] = $b; $params[] = $b;
            }
            $w = implode(' AND ', $where);

            $stmtC = $this->db->prepare("SELECT COUNT(*) FROM licencias l JOIN software s ON l.id_software=s.id_software WHERE $w");
            $stmtC->execute($params);
            $total = (int)$stmtC->fetchColumn();

            $offset = ($page-1) * $perPage;
            $stmt = $this->db->prepare(
                "SELECT l.*, s.nombre AS software, s.fabricante, s.version, s.categoria,
                 DATEDIFF(l.fecha_vencimiento, CURDATE()) AS dias_vencimiento
                 FROM licencias l
                 JOIN software s ON l.id_software = s.id_software
                 WHERE $w
                 ORDER BY l.fecha_vencimiento ASC
                 LIMIT $perPage OFFSET $offset"
            );
            $stmt->execute($params);
            $licencias = $stmt->fetchAll();
        } catch (Exception $e) {
            $licencias = []; $total = 0; $error_db = $e->getMessage();
        }

        $last_page = max(1, (int)ceil(($total??0) / $perPage));
        require SRC_PATH . '/views/licencias/index.php';
    }

    public function create(): void {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        try { $softwares = $this->db->query("SELECT * FROM software ORDER BY nombre")->fetchAll(); }
        catch(Exception $e) { $softwares = []; }
        $licencia = [];
        require SRC_PATH . '/views/licencias/form.php';
    }

    public function store(): void {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=licencias'); exit; }
        try {
            $this->db->prepare(
                "INSERT INTO licencias (id_software, tipo_licencia, clave_producto, cantidad_total,
                 fecha_compra, fecha_vencimiento, costo_total, numero_contrato, notas)
                 VALUES (?,?,?,?,?,?,?,?,?)"
            )->execute([
                (int)$_POST['id_software'],
                $_POST['tipo_licencia'] ?? 'Perpetua',
                $_POST['clave_producto'] ?: null,
                (int)($_POST['cantidad_total'] ?? 1),
                $_POST['fecha_compra'] ?: null,
                $_POST['fecha_vencimiento'] ?: null,
                $_POST['costo_total'] ?: null,
                $_POST['numero_contrato'] ?: null,
                $_POST['notas'] ?: null,
            ]);
            Auth::flash('success', 'Licencia registrada correctamente.');
        } catch (Exception $e) {
            Auth::flash('error', 'Error: ' . $e->getMessage());
        }
        header('Location: index.php?page=licencias'); exit;
    }

    public function edit(): void {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        try {
            $stmt = $this->db->prepare("SELECT l.*, s.nombre AS software_nombre FROM licencias l JOIN software s ON l.id_software=s.id_software WHERE l.id_licencia=?");
            $stmt->execute([$_GET['id'] ?? 0]); $licencia = $stmt->fetch();
            $softwares = $this->db->query("SELECT * FROM software ORDER BY nombre")->fetchAll();
        } catch (Exception $e) { Auth::flash('error', $e->getMessage()); header('Location: index.php?page=licencias'); exit; }
        if (!$licencia) { Auth::flash('error', 'No encontrada.'); header('Location: index.php?page=licencias'); exit; }
        require SRC_PATH . '/views/licencias/form.php';
    }

    public function update(): void {
        Auth::requireRole([ROL_ADMIN, ROL_TECNICO]);
        try {
            $this->db->prepare(
                "UPDATE licencias SET id_software=?, tipo_licencia=?, clave_producto=?, cantidad_total=?,
                 fecha_compra=?, fecha_vencimiento=?, costo_total=?, numero_contrato=?, notas=?
                 WHERE id_licencia=?"
            )->execute([
                (int)$_POST['id_software'],
                $_POST['tipo_licencia'] ?? 'Perpetua',
                $_POST['clave_producto'] ?: null,
                (int)($_POST['cantidad_total'] ?? 1),
                $_POST['fecha_compra'] ?: null,
                $_POST['fecha_vencimiento'] ?: null,
                $_POST['costo_total'] ?: null,
                $_POST['numero_contrato'] ?: null,
                $_POST['notas'] ?: null,
                (int)($_GET['id'] ?? 0),
            ]);
            Auth::flash('success', 'Licencia actualizada.');
        } catch (Exception $e) { Auth::flash('error', 'Error: ' . $e->getMessage()); }
        header('Location: index.php?page=licencias'); exit;
    }

    public function delete(): void {
        Auth::requireRole([ROL_ADMIN]);
        try {
            $this->db->prepare("DELETE FROM licencias WHERE id_licencia=?")->execute([$_GET['id'] ?? 0]);
            Auth::flash('success', 'Licencia eliminada.');
        } catch (Exception $e) { Auth::flash('error', 'No se puede eliminar.'); }
        header('Location: index.php?page=licencias'); exit;
    }
}
