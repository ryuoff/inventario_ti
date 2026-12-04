<?php
class Response {

    public static function json(mixed $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    public static function success(string $message, mixed $data = null): void {
        self::json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    public static function error(string $message, int $status = 400): void {
        self::json(['success' => false, 'message' => $message], $status);
    }

    public static function redirect(string $page, string $action = 'index'): void {
        header("Location: index.php?page={$page}&action={$action}");
        exit;
    }

    public static function redirectWithFlash(string $page, string $type, string $msg): void {
        Auth::flash($type, $msg);
        self::redirect($page);
    }
}
