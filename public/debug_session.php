<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head><title>Debug Sesión</title>
<style>body{background:#0d1117;color:#e6edf3;font-family:monospace;padding:30px}
.ok{color:#3fb950}.err{color:#f85149}.warn{color:#e3b341}
pre{background:#161b22;border:1px solid #30363d;border-radius:8px;padding:20px}
h2{color:#00d4ff;border-bottom:1px solid #30363d;padding-bottom:8px}</style>
</head>
<body>
<h2>🔍 Debug de Sesión — Inventario TI</h2>
<pre>
<?php
echo "=== ESTADO DE SESIÓN ===\n";
$uid  = $_SESSION['user_id'] ?? null;
$user = $_SESSION['user']    ?? null;
$rol  = $user['rol']         ?? null;

echo "session_id:  " . session_id() . "\n";
echo "user_id:     " . ($uid  ?? '<span class=err>NO DEFINIDO</span>') . "\n";
echo "nombre:      " . (htmlspecialchars($user['nombre'] ?? '') ?: '<span class=err>NO DEFINIDO</span>') . "\n";
echo "rol:         " . ($rol  ? "<span class=ok>$rol</span>" : '<span class=err>NO DEFINIDO</span>') . "\n";

echo "\n=== VERIFICACIÓN DE PERMISOS ===\n";
echo "¿Es admin?   " . ($rol === 'admin'   ? '<span class=ok>SÍ ✅</span>' : '<span class=err>NO ❌</span>') . "\n";
echo "¿Es tecnico? " . ($rol === 'tecnico' ? '<span class=ok>SÍ ✅</span>' : '<span class=warn>NO</span>') . "\n";

echo "\n=== DATOS COMPLETOS DE SESIÓN ===\n";
print_r($_SESSION);

echo "\n=== PHP / SERVIDOR ===\n";
echo "PHP:         " . PHP_VERSION . "\n";
echo "session.name: " . ini_get('session.name') . "\n";
echo "session.save_handler: " . ini_get('session.save_handler') . "\n";
?>
</pre>

<?php if(empty($_SESSION['user_id'])): ?>
<p><span class='err'>❌ NO HAY SESIÓN ACTIVA.</span> <a href='index.php?page=login' style='color:#00d4ff'>→ Ir a Login</a></p>
<?php else: ?>
<p><span class='ok'>✅ Sesión activa como: <?=htmlspecialchars($_SESSION['user']['nombre']??'')?></span></p>
<p><a href='index.php?page=dashboard' style='color:#00d4ff'>→ Volver al Dashboard</a></p>
<?php endif; ?>
</body></html>
