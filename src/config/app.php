<?php
// ============================================================
//  Configuración General
// ============================================================
define('APP_NAME',    'Inventario TI');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    'http://localhost/inventario_ti/public');
define('ROOT_PATH',   dirname(__DIR__, 2));
define('SRC_PATH',    dirname(__DIR__));

define('ROL_ADMIN',    'admin');
define('ROL_TECNICO',  'tecnico');
define('ROL_CONSULTA', 'consulta');

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Errores visibles para debug (quitar en producción)
//error_reporting(E_ALL);
ini_set('display_errors', 0);

// Sesión — iniciar solo si no hay una activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargar archivos base directamente (sin autoload para evitar problemas)
require_once SRC_PATH . '/config/database.php';
require_once SRC_PATH . '/helpers/Auth.php';
require_once SRC_PATH . '/helpers/Response.php';
require_once SRC_PATH . '/models/BaseModel.php';

// Autoload para controllers y models adicionales
spl_autoload_register(function (string $class) {
    $paths = [
        SRC_PATH . '/controllers/' . $class . '.php',
        SRC_PATH . '/models/'      . $class . '.php',
        SRC_PATH . '/helpers/'     . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
