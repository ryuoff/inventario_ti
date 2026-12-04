<?php
$isEdit = !empty($usuario['id']);
$pageTitle = $isEdit ? 'Editar Usuario' : 'Nuevo Usuario';
$breadcrumb = 'Usuarios / '.$pageTitle;
$esYo = $isEdit && $usuario['id'] === Auth::id();
ob_start();
?>
<div class="page-header">
  <div><h1><?=$pageTitle?></h1><?php if($esYo): ?><p style="color:var(--yellow)"><i class="fa-solid fa-triangle-exclamation"></i> Estás editando tu propia cuenta</p><?php endif; ?></div>
  <a href="index.php?page=usuarios" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
</div>

<form method="POST" action="index.php?page=usuarios&action=<?=$isEdit?'update&id='.$usuario['id']:'store'?>">
<div class="card"><div class="card-body">
  <h3 style="color:var(--accent);margin-bottom:16px;font-size:13px;text-transform:uppercase;letter-spacing:.08em"><i class="fa-solid fa-user"></i> Datos del usuario</h3>
  <div class="form-grid">
    <div class="form-group">
      <label>Nombre completo *</label>
      <input type="text" name="nombre" value="<?=htmlspecialchars($usuario['nombre']??'')?>" required placeholder="Juan Pérez García">
    </div>
    <div class="form-group">
      <label>Username *</label>
      <input type="text" name="username" value="<?=htmlspecialchars($usuario['username']??'')?>" required placeholder="juan.perez" autocomplete="off">
      <small style="color:var(--text-dim)">Sin espacios ni caracteres especiales</small>
    </div>
    <div class="form-group">
      <label>Email *</label>
      <input type="email" name="email" value="<?=htmlspecialchars($usuario['email']??'')?>" required placeholder="juan@empresa.com">
    </div>
    <div class="form-group">
      <label>Rol *</label>
      <select name="rol" <?=$esYo?'disabled':''?>>
        <option value="consulta" <?=($usuario['rol']??'consulta')==='consulta'?'selected':''?>>
          👤 Usuario — Portal de tickets
        </option>
        <option value="tecnico" <?=($usuario['rol']??'')==='tecnico'?'selected':''?>>
          🔧 Técnico — CRUD operativo
        </option>
        <?php if(!$esYo): ?>
        <option value="admin" <?=($usuario['rol']??'')==='admin'?'selected':''?>>
          🛡 Administrador — Acceso total
        </option>
        <?php endif; ?>
      </select>
      <?php if($esYo): ?>
        <input type="hidden" name="rol" value="admin">
        <small style="color:var(--yellow)">No puedes cambiar tu propio rol</small>
      <?php endif; ?>
    </div>
  </div>

  <h3 style="color:var(--accent);margin:24px 0 16px;font-size:13px;text-transform:uppercase;letter-spacing:.08em"><i class="fa-solid fa-lock"></i> <?=$isEdit?'Cambiar contraseña (dejar vacío para mantener)':'Contraseña'?></h3>
  <div class="form-grid">
    <div class="form-group">
      <label>Contraseña <?=$isEdit?'nueva':''?> <?=$isEdit?'':'*'?></label>
      <input type="password" name="password" autocomplete="new-password" <?=$isEdit?'':'required'?> minlength="4" placeholder="<?=$isEdit?'Dejar vacío para no cambiar':'Mínimo 4 caracteres'?>">
    </div>
    <div class="form-group">
      <label>Confirmar contraseña</label>
      <input type="password" name="password_confirm" autocomplete="new-password" placeholder="Repetir contraseña">
    </div>
  </div>

  <?php if(!empty($isEdit)): ?>
  <div style="background:var(--bg-3);border-radius:8px;padding:12px 16px;margin-top:8px;font-size:12px;color:var(--text-dim)">
    <i class="fa-solid fa-circle-info"></i>
    Último acceso: <strong style="color:var(--text)"><?=$usuario['ultimo_acceso']??'Nunca'?></strong> &nbsp;·&nbsp;
    Creado: <strong style="color:var(--text)"><?=substr($usuario['creado_en']??'',0,10)?></strong>
  </div>
  <?php endif; ?>
</div></div>

<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=usuarios" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary">
    <i class="fa-solid fa-<?=$isEdit?'floppy-disk':'user-plus'?>"></i>
    <?=$isEdit?'Guardar cambios':'Crear usuario'?>
  </button>
</div>
</form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
