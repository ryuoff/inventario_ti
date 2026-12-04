<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Test login directo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = new PDO("mysql:host=localhost;dbname=inventario_ti;charset=utf8mb4", "root", "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ? AND activo = 1 LIMIT 1");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($_POST['password'], $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = ['id'=>$user['id'],'nombre'=>$user['nombre'],'rol'=>$user['rol'],'email'=>$user['email']];
        echo "<h2 style='color:green'>✅ Login OK — Sesión iniciada para: {$user['nombre']} ({$user['rol']})</h2>";
        echo "<p>La sesión funciona. El problema está en BASE_URL o el router.</p>";
        echo "<p>Prueba ir directamente a: <a href='index.php?page=dashboard'>index.php?page=dashboard</a></p>";
        echo "<p>SESSION: <pre>" . print_r($_SESSION, true) . "</pre></p>";
    } else {
        echo "<h2 style='color:red'>❌ Login falló</h2>";
    }
    exit;
}
?>
<!DOCTYPE html><html><body style="font-family:sans-serif;padding:40px;background:#111;color:#eee">
<h2>🔑 Test Login Directo</h2>
<form method="POST">
    <input type="text" name="username" placeholder="usuario" value="admin" style="display:block;margin:8px 0;padding:8px;width:300px"><br>
    <input type="password" name="password" placeholder="contraseña" value="password" style="display:block;margin:8px 0;padding:8px;width:300px"><br>
    <button type="submit" style="padding:10px 20px;background:#00d4ff;border:none;cursor:pointer">Probar Login</button>
</form>
</body></html>
