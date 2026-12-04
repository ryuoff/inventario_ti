<?php $pageTitle='Registrar Backup Manual'; $breadcrumb='Backups / Registrar'; ob_start(); ?>
<div class="page-header"><div><h1>Registrar Backup Manual</h1></div><a href="index.php?page=backups" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=backups&action=storeRegistro">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Política *</label>
    <select name="id_politica" required><option value="">Seleccionar...</option>
    <?php foreach($politicas as $p): ?><option value="<?=$p['id_politica']?>"><?=htmlspecialchars($p['nombre'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Equipo</label>
    <select name="id_activo"><option value="">Sin equipo específico</option>
    <?php foreach($equipos as $e): ?><option value="<?=$e['id_activo']?>"><?=htmlspecialchars($e['id_activo'].' — '.$e['nombre'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Fecha/Hora Inicio *</label><input type="datetime-local" name="fecha_inicio" value="<?=date('Y-m-d\TH:i')?>" required></div>
  <div class="form-group"><label>Fecha/Hora Fin</label><input type="datetime-local" name="fecha_fin"></div>
  <div class="form-group"><label>Resultado *</label>
    <select name="resultado"><?php foreach(['Exitoso','Fallido','Incompleto','En Proceso'] as $r): ?><option value="<?=$r?>"><?=$r?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Tamaño (GB)</label><input type="number" name="tamano_gb" step="0.001" min="0" placeholder="12.450"></div>
  <div class="form-group"><label>Duración (min)</label><input type="number" name="duracion_min" min="0"></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=backups" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar registro</button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
