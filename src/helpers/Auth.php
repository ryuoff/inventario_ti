<?php
class Auth {

    public static function check(): bool {
        return isset($_SESSION['user_id']);
    }

    public static function user(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role(): ?string {
        return $_SESSION['user']['rol'] ?? null;
    }

    public static function hasRole(array $roles): bool {
        return in_array(self::role(), $roles);
    }

    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = $user;
    }

    public static function logout(): void {
        session_unset();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }

    public static function requireRole(array $roles): void {
        if (!self::hasRole($roles)) {
            self::flash('error', 'No tienes permisos para acceder a esa sección.');
            header('Location: index.php?page=dashboard');
            exit;
        }
    }

    public static function flash(string $type, string $message): void {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function getFlash(): ?array {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
