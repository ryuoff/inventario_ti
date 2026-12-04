<?php $isEdit=!empty($rack['id_rack']); $pageTitle=$isEdit?'Editar Rack':'Nuevo Rack'; $breadcrumb='Racks / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=racks" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=racks&action=<?=$isEdit?'update&id='.$rack['id_rack']:'store'?>">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Nombre *</label><input type="text" name="nombre" value="<?=htmlspecialchars($rack['nombre']??'')?>" required placeholder="RACK-01"></div>
  <div class="form-group"><label>Ubicación *</label>
    <select name="id_ubicacion" required>
      <option value="">Seleccionar...</option>
      <?php foreach($ubicaciones as $u): ?><option value="<?=$u['id_ubicacion']?>" <?=($rack['id_ubicacion']??'')==$u['id_ubicacion']?'selected':''?>><?=htmlspecialchars($u['nombre'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Unidades (U) *</label><input type="number" name="unidades_u" value="<?=$rack['unidades_u']??42?>" min="1" max="48" required></div>
  <div class="form-group"><label>Tipo</label>
    <select name="tipo"><?php foreach(['Cerrado','Abierto','Pared'] as $t): ?><option value="<?=$t?>" <?=($rack['tipo']??'Cerrado')===$t?'selected':''?>><?=$t?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Marca</label><input type="text" name="marca" value="<?=htmlspecialchars($rack['marca']??'')?>"></div>
  <div class="form-group"><label>Modelo</label><input type="text" name="modelo" value="<?=htmlspecialchars($rack['modelo']??'')?>"></div>
  <div class="form-group"><label>No. Serie</label><input type="text" name="numero_serie" value="<?=htmlspecialchars($rack['numero_serie']??'')?>"></div>
  <div class="form-group"><label>Consumo Watts</label><input type="number" name="consumo_watts" value="<?=$rack['consumo_watts']??''?>" min="0"></div>
  <div class="form-group full"><label>Notas</label><textarea name="notas"><?=htmlspecialchars($rack['notas']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=racks" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?=$isEdit?'Guardar':'Registrar'?></button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
