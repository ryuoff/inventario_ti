<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso — Inventario TI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
    <style>
    .field-wrap { position: relative; }
    .field-wrap .field-icon {
        position: absolute; left: 12px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-dim); font-size: 13px;
        pointer-events: none; z-index: 1;
    }
    .field-wrap input { padding-left: 36px !important; }
    .field-wrap.has-toggle input { padding-right: 40px !important; }
    .btn-eye {
        position: absolute; right: 10px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none;
        color: var(--text-dim); cursor: pointer;
        padding: 4px; font-size: 13px; line-height: 1;
        transition: color .15s;
    }
    .btn-eye:hover { color: var(--text-muted); }
    </style>
</head>
<body>
<div class="login-page">
    <div class="login-card">

        <div class="login-logo">
            <div class="logo-icon" style="width:56px;height:56px;font-size:22px;margin:0 auto 14px;border-radius:14px">
                <i class="fa-solid fa-server"></i>
            </div>
            <h1>Inventario TI</h1>
            <p style="font-family:var(--font-mono);font-size:11px;color:var(--text-dim);margin-top:4px">
                Sistema de gestión de activos tecnológicos
            </p>
        </div>

        <?php if (!empty($error)): ?>
        <div class="alert alert-error" style="margin-bottom:20px">
            <i class="fa-solid fa-circle-xmark"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login&action=doLogin" novalidate>

            <div class="form-group" style="margin-bottom:14px">
                <label for="username">Usuario</label>
                <div class="field-wrap">
                    <i class="fa-solid fa-user field-icon"></i>
                    <input type="text" id="username" name="username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           placeholder="tu.usuario"
                           autofocus autocomplete="username" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom:24px">
                <label for="password">Contraseña</label>
                <div class="field-wrap has-toggle">
                    <i class="fa-solid fa-lock field-icon"></i>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••"
                           autocomplete="current-password" required>
                    <button type="button" class="btn-eye" id="togglePwd" title="Mostrar contraseña">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"
                    style="width:100%;justify-content:center;padding:11px;font-size:13px;font-weight:600">
                <i class="fa-solid fa-right-to-bracket"></i> Iniciar sesión
            </button>
        </form>

        <p style="text-align:center;margin-top:24px;font-size:10px;color:var(--text-dim);font-family:var(--font-mono)">
            Inventario TI v<?= APP_VERSION ?> &mdash; <?= date('Y') ?>
        </p>
    </div>
</div>

<script>
document.getElementById('togglePwd')?.addEventListener('click', function() {
    var input = document.getElementById('password');
    var icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa-solid fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fa-solid fa-eye';
    }
});
</script>
</body>
</html>
