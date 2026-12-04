<?php $isEdit=!empty($politica['id_politica']); $pageTitle=$isEdit?'Editar Política':'Nueva Política de Backup'; $breadcrumb='Backups / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=backups" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=backups&action=<?=$isEdit?'updatePolitica&id='.$politica['id_politica']:'storePolitica'?>">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Nombre *</label><input type="text" name="nombre" value="<?=htmlspecialchars($politica['nombre']??'')?>" required placeholder="Backup Diario Servidores"></div>
  <div class="form-group"><label>Tipo *</label>
    <select name="tipo_backup"><?php foreach(['Completo','Incremental','Diferencial','Espejo'] as $t): ?><option value="<?=$t?>" <?=($politica['tipo_backup']??'Completo')===$t?'selected':''?>><?=$t?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Frecuencia *</label>
    <select name="frecuencia"><?php foreach(['Horario','Diario','Semanal','Mensual','Manual'] as $f): ?><option value="<?=$f?>" <?=($politica['frecuencia']??'Diario')===$f?'selected':''?>><?=$f?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Hora de Ejecución</label><input type="time" name="hora_ejecucion" value="<?=$politica['hora_ejecucion']??''?>"></div>
  <div class="form-group"><label>Retención (días) *</label><input type="number" name="retencion_dias" value="<?=$politica['retencion_dias']??30?>" min="1" required></div>
  <div class="form-group"><label>Destino *</label>
    <select name="destino"><?php foreach(['Local','NAS','Nube','Cinta','Offsite'] as $d): ?><option value="<?=$d?>" <?=($politica['destino']??'Local')===$d?'selected':''?>><?=$d?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Ruta / Destino</label><input type="text" name="ruta_destino" value="<?=htmlspecialchars($politica['ruta_destino']??'')?>" placeholder="\\\\nas01\\backups"></div>
  <div class="form-group"><label>Responsable</label><input type="text" name="responsable" value="<?=htmlspecialchars($politica['responsable']??'')?>"></div>
  <div class="form-group"><label>Activa</label>
    <select name="activa"><option value="1" <?=($politica['activa']??1)?'selected':''?>>Sí</option><option value="0" <?=!($politica['activa']??1)?'selected':''?>>No</option></select>
  </div>
  <div class="form-group full"><label>Descripción</label><textarea name="descripcion"><?=htmlspecialchars($politica['descripcion']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=backups" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?=$isEdit?'Guardar cambios':'Crear política'?></button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
