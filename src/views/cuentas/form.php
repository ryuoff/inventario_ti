<?php $isEdit=!empty($cuenta['id_cuenta']); $pageTitle=$isEdit?'Editar Cuenta':'Nueva Cuenta de Acceso'; $breadcrumb='Cuentas / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=cuentas" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=cuentas&action=<?=$isEdit?'update&id='.$cuenta['id_cuenta']:'store'?>">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Sistema *</label>
    <select name="id_sistema" required><option value="">Seleccionar...</option>
    <?php foreach($sistemas as $s): ?><option value="<?=$s['id_sistema']?>" <?=($cuenta['id_sistema']??'')==$s['id_sistema']?'selected':''?>><?=htmlspecialchars($s['nombre'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Usuario *</label><input type="text" name="usuario" value="<?=htmlspecialchars($cuenta['usuario']??'')?>" required placeholder="juan.perez"></div>
  <div class="form-group"><label>Email Corporativo</label><input type="email" name="email_corporativo" value="<?=htmlspecialchars($cuenta['email_corporativo']??'')?>" placeholder="juan.perez@empresa.com"></div>
  <div class="form-group"><label>Área</label>
    <select name="id_area"><option value="">Sin área</option>
    <?php foreach($areas as $a): ?><option value="<?=$a['id_area']?>" <?=($cuenta['id_area']??'')==$a['id_area']?'selected':''?>><?=htmlspecialchars($a['nombre'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Equipo Asignado</label>
    <select name="id_activo"><option value="">Sin equipo</option>
    <?php foreach($equipos as $e): ?><option value="<?=$e['id_activo']?>" <?=($cuenta['id_activo']??'')===$e['id_activo']?'selected':''?>><?=htmlspecialchars($e['id_activo'].' — '.$e['nombre'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Tipo de Cuenta</label>
    <select name="tipo_cuenta"><?php foreach(['Usuario','Administrador','Servicio','Temporal','Compartida'] as $t): ?><option value="<?=$t?>" <?=($cuenta['tipo_cuenta']??'Usuario')===$t?'selected':''?>><?=$t?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Nivel de Acceso</label>
    <select name="nivel_acceso"><?php foreach(['Lectura','Lectura-Escritura','Administrador','Total'] as $n): ?><option value="<?=$n?>" <?=($cuenta['nivel_acceso']??'Lectura')===$n?'selected':''?>><?=$n?></option><?php endforeach; ?></select>
  </div>
  <?php if(!$isEdit): ?>
  <div class="form-group"><label>Fecha Creación</label><input type="date" name="fecha_creacion" value="<?=date('Y-m-d')?>"></div>
  <?php endif; ?>
  <div class="form-group"><label>Fecha Vencimiento</label><input type="date" name="fecha_vencimiento" value="<?=$cuenta['fecha_vencimiento']??''?>"></div>
  <div class="form-group"><label>MFA Habilitado</label>
    <select name="mfa_habilitado"><option value="0" <?=!($cuenta['mfa_habilitado']??0)?'selected':''?>>No</option><option value="1" <?=($cuenta['mfa_habilitado']??0)?'selected':''?>>Sí</option></select>
  </div>
  <div class="form-group"><label>Estado</label>
    <select name="activa"><option value="1" <?=($cuenta['activa']??1)?'selected':''?>>Activa</option><option value="0" <?=!($cuenta['activa']??1)?'selected':''?>>Inactiva</option></select>
  </div>
  <div class="form-group full"><label>Notas</label><textarea name="notas"><?=htmlspecialchars($cuenta['notas']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=cuentas" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?=$isEdit?'Guardar cambios':'Registrar cuenta'?></button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
