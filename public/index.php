<?php
require_once dirname(__DIR__) . '/src/config/app.php';

$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

$public = ['login', 'logout'];

// Redirigir si no está autenticado
if (!Auth::check() && !in_array($page, $public)) {
    header('Location: index.php?page=login');
    exit;
}

// Si ya está autenticado y va al login
if (Auth::check() && $page === 'login') {
    header('Location: index.php?page=dashboard');
    exit;
}

$routes = [
    'login'         => ['controller' => 'AuthController',          'roles' => []],
    'logout'        => ['controller' => 'AuthController',          'roles' => []],
    'dashboard'     => ['controller' => 'DashboardController',     'roles' => [ROL_ADMIN, ROL_TECNICO, ROL_CONSULTA]],
    'equipos'       => ['controller' => 'EquiposController',       'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'licencias'     => ['controller' => 'LicenciasController',     'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'tickets'       => ['controller' => 'TicketsController',       'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'mis_tickets'   => ['controller' => 'MisTicketsController',    'roles' => [ROL_CONSULTA]],
    'mantenimiento'   => ['controller' => 'MantenimientoController',  'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'mant_programado' => ['controller' => 'MantProgramadoController', 'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'moviles'       => ['controller' => 'MovilesController',       'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'consumibles'   => ['controller' => 'ConsumiblesController',   'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'red'           => ['controller' => 'RedController',           'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'backups'       => ['controller' => 'BackupsController',       'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'cuentas'       => ['controller' => 'CuentasController',       'roles' => [ROL_ADMIN]],
    'usuarios'      => ['controller' => 'UsuariosController',      'roles' => [ROL_ADMIN]],
    'prestamos'     => ['controller' => 'PrestamosController',     'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'racks'         => ['controller' => 'RacksController',         'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'reportes'      => ['controller' => 'ReportesController',      'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'auditoria'     => ['controller' => 'AuditoriaController',     'roles' => [ROL_ADMIN]],
    'catalogos'       => ['controller' => 'CatalogosController',       'roles' => [ROL_ADMIN]],
    'notificaciones'  => ['controller' => 'NotificacionesController',  'roles' => [ROL_ADMIN, ROL_TECNICO]],
    'mantenimiento'   => ['controller' => 'MantenimientoController',   'roles' => [ROL_ADMIN, ROL_TECNICO]],
];

if (!isset($routes[$page])) {
    echo '<div style="font-family:monospace;padding:40px;background:#161b22;color:#e6edf3;min-height:100vh">';
    echo '<h2 style="color:#f85149">404 - Página no encontrada</h2>';
    echo '<a href="index.php?page=dashboard" style="color:#00d4ff">← Dashboard</a>';
    echo '</div>';
    exit;
}

$route = $routes[$page];

if (!empty($route['roles']) && !Auth::hasRole($route['roles'])) {
    echo '<div style="font-family:monospace;padding:40px;background:#161b22;color:#e6edf3;min-height:100vh">';
    echo '<h2 style="color:#f85149">403 - Sin permisos</h2>';
    echo '<a href="index.php?page=dashboard" style="color:#00d4ff">← Dashboard</a>';
    echo '</div>';
    exit;
}

$controllerName = $route['controller'];
$controllerFile = SRC_PATH . '/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    echo '<div style="font-family:monospace;padding:40px;background:#161b22;color:#e6edf3;min-height:100vh">';
    echo '<h2 style="color:#e3b341">🚧 Módulo en construcción</h2>';
    echo '<p style="color:#8b949e">El módulo <strong style="color:#00d4ff">' . htmlspecialchars($page) . '</strong> aún no está implementado.</p>';
    echo '<a href="index.php?page=dashboard" style="color:#00d4ff">← Volver al Dashboard</a>';
    echo '</div>';
    exit;
}

$controller = new $controllerName();
$method = method_exists($controller, $action) ? $action : 'index';
$controller->$method();
