<?php
class NotificacionesController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    // AJAX: marcar una como leída y devolver redirect URL
    public function markRead(): void {
        header('Content-Type: application/json');
        if (!Auth::check()) { echo json_encode(['ok'=>false]); exit; }
        $id  = (int)($_POST['id'] ?? 0);
        $url = trim($_POST['url'] ?? '');
        if (!$id) { echo json_encode(['ok'=>false,'error'=>'ID inválido']); exit; }
        try {
            $this->db->prepare(
                "UPDATE notificaciones SET leida=1, fecha_leida=NOW()
                 WHERE id=? AND id_usuario=?"
            )->execute([$id, Auth::id()]);
            echo json_encode(['ok'=>true, 'redirect'=>$url]);
        } catch(Exception $e) { echo json_encode(['ok'=>false]); }
        exit;
    }

    // AJAX: marcar todas como leídas
    public function markAll(): void {
        header('Content-Type: application/json');
        if (!Auth::check()) { echo json_encode(['ok'=>false]); exit; }
        try {
            $this->db->prepare(
                "UPDATE notificaciones SET leida=1, fecha_leida=NOW()
                 WHERE id_usuario=? AND leida=0"
            )->execute([Auth::id()]);
            echo json_encode(['ok'=>true]);
        } catch(Exception $e) { echo json_encode(['ok'=>false]); }
        exit;
    }

    // Historial completo
    public function index(): void {
        try {
            $stmt = $this->db->prepare(
                "SELECT * FROM notificaciones WHERE id_usuario=?
                 ORDER BY creado_en DESC LIMIT 100"
            );
            $stmt->execute([Auth::id()]);
            $notificaciones = $stmt->fetchAll();
        } catch(Exception $e) { $notificaciones = []; }
        $pageTitle  = 'Notificaciones';
        $breadcrumb = 'Notificaciones';
        ob_start();
        require SRC_PATH . '/views/notificaciones/index.php';
        $content = ob_get_clean();
        require SRC_PATH . '/views/layouts/main.php';
    }
}
