<?php
class AuthController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function index(): void {
        if (Auth::check()) { header('Location: index.php?page=dashboard'); exit; }
        $error = '';
        require SRC_PATH . '/views/auth/login.php';
    }

    public function login(): void {
        if (Auth::check()) { header('Location: index.php?page=dashboard'); exit; }
        $error = '';
        require SRC_PATH . '/views/auth/login.php';
    }

    public function doLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login'); exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $ip       = $_SERVER['REMOTE_ADDR'] ?? '—';
        $error    = '';

        if (empty($username) || empty($password)) {
            $error = 'Ingresa tu usuario y contraseña.';
            require SRC_PATH . '/views/auth/login.php';
            return;
        }

        try {
            $stmt = $this->db->prepare(
                "SELECT * FROM usuarios WHERE username = ? AND password_hash = MD5(?) AND activo = 1 LIMIT 1"
            );
            $stmt->execute([$username, $password]);
            $user = $stmt->fetch();
        } catch (\Exception $e) {
            $error = 'Error de BD: ' . $e->getMessage();
            require SRC_PATH . '/views/auth/login.php';
            return;
        }

        if (!$user) {
            // LOGIN FALLIDO — operacion UPDATE, campo = 'login_fallido'
            try {
                $this->db->prepare(
                    "INSERT INTO auditoria_general (tabla, operacion, id_registro, campo_modificado, valor_anterior, valor_nuevo, usuario_sistema, ip_origen, aplicacion)
                     VALUES ('usuarios','UPDATE',?,'login_fallido','intento_fallido','Contraseña incorrecta',?,?,'InventarioTI')"
                )->execute([$username, $username, $ip]);
            } catch(\Exception $e) {}

            $error = 'Usuario o contraseña incorrectos.';
            require SRC_PATH . '/views/auth/login.php';
            return;
        }

        // Actualizar último acceso
        $this->db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?")
                 ->execute([$user['id']]);

        // Registrar login exitoso — operacion INSERT, campo = 'sesion'
        try {
            $this->db->prepare(
                "INSERT INTO auditoria_general (tabla, operacion, id_registro, campo_modificado, valor_nuevo, usuario_sistema, ip_origen, aplicacion)
                 VALUES ('usuarios','INSERT',?,'sesion','Inicio de sesión',?,?,'InventarioTI')"
            )->execute([$user['username'], $user['nombre'], $ip]);
        } catch(\Exception $e) {}

        Auth::login([
            'id'     => $user['id'],
            'nombre' => $user['nombre'],
            'email'  => $user['email'],
            'rol'    => $user['rol'],
        ]);

        header('Location: index.php?page=dashboard');
        exit;
    }

    public function logout(): void {
        if (Auth::check()) {
            try {
                $db = Database::connect();
                $db->prepare(
                    "INSERT INTO auditoria_general (tabla, operacion, id_registro, campo_modificado, valor_nuevo, usuario_sistema, ip_origen, aplicacion)
                     VALUES ('usuarios','DELETE',?,'sesion','Cierre de sesión',?,?,'InventarioTI')"
                )->execute([
                    Auth::user()['nombre'] ?? '—',
                    Auth::user()['nombre'] ?? '—',
                    $_SERVER['REMOTE_ADDR'] ?? '—'
                ]);
            } catch(\Exception $e) {}
        }
        session_unset();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}
