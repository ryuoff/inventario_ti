<?php $isEdit=!empty($ticket['id_ticket']); $pageTitle=$isEdit?'Editar Ticket':'Nuevo Ticket'; $breadcrumb='Tickets / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=tickets" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=tickets&action=store">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group full"><label>Título *</label><input type="text" name="titulo" value="<?=htmlspecialchars($ticket['titulo']??'')?>" required placeholder="Describe brevemente el problema"></div>
  <div class="form-group"><label>Categoría *</label><select name="id_categoria" required><option value="">Seleccionar...</option><?php foreach($categorias as $c): ?><option value="<?=$c['id_categoria']?>"><?=htmlspecialchars($c['nombre'])?></option><?php endforeach; ?></select></div>
  <div class="form-group"><label>Prioridad *</label><select name="prioridad"><?php foreach(['Crítica','Alta','Media','Baja'] as $p): ?><option value="<?=$p?>" <?=($ticket['prioridad']??'Media')===$p?'selected':''?>><?=$p?></option><?php endforeach; ?></select></div>
  <div class="form-group"><label>Solicitante *</label><input type="text" name="solicitante" value="<?=htmlspecialchars($ticket['solicitante']??'')?>" required></div>
  <div class="form-group"><label>Área</label><select name="id_area"><option value="">Sin área</option><?php foreach($areas as $a): ?><option value="<?=$a['id_area']?>"><?=htmlspecialchars($a['nombre'])?></option><?php endforeach; ?></select></div>
  <div class="form-group"><label>Equipo relacionado</label><select name="id_activo"><option value="">Sin equipo</option><?php foreach($equipos as $e): ?><option value="<?=$e['id_activo']?>"><?=htmlspecialchars($e['id_activo'].' - '.$e['nombre'])?></option><?php endforeach; ?></select></div>
  <div class="form-group"><label>Técnico asignado</label><input type="text" name="tecnico_asignado" value="<?=htmlspecialchars($ticket['tecnico_asignado']??'')?>"></div>
  <div class="form-group full"><label>Descripción *</label><textarea name="descripcion" required rows="5" placeholder="Describe el problema con detalle..."><?=htmlspecialchars($ticket['descripcion']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=tickets" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Crear ticket</button>
</div>
</form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
