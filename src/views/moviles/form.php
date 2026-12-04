<?php $isEdit=!empty($movil['id_movil']); $pageTitle=$isEdit?'Editar Dispositivo':'Nuevo Dispositivo Móvil'; $breadcrumb='Móviles / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=moviles" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=moviles&action=<?=$isEdit?'update&id='.$movil['id_movil']:'store'?>">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Tipo *</label><select name="tipo"><?php foreach(['Smartphone','Tablet','Laptop','Teléfono IP','Radio'] as $t): ?><option value="<?=$t?>" <?=($movil['tipo']??'')===$t?'selected':''?>><?=$t?></option><?php endforeach; ?></select></div>
  <div class="form-group"><label>Marca *</label><input type="text" name="marca" value="<?=htmlspecialchars($movil['marca']??'')?>" required></div>
  <div class="form-group"><label>Modelo *</label><input type="text" name="modelo" value="<?=htmlspecialchars($movil['modelo']??'')?>" required></div>
  <div class="form-group"><label>IMEI</label><input type="text" name="imei" value="<?=htmlspecialchars($movil['imei']??'')?>"></div>
  <div class="form-group"><label>No. Serie</label><input type="text" name="numero_serie" value="<?=htmlspecialchars($movil['numero_serie']??'')?>"></div>
  <div class="form-group"><label>No. Teléfono</label><input type="text" name="numero_telefono" value="<?=htmlspecialchars($movil['numero_telefono']??'')?>"></div>
  <div class="form-group"><label>Operadora</label><input type="text" name="operadora" value="<?=htmlspecialchars($movil['operadora']??'')?>"></div>
  <div class="form-group"><label>Estado *</label><select name="id_estado"><?php foreach($estados as $s): ?><option value="<?=$s['id_estado']?>" <?=($movil['id_estado']??'')==$s['id_estado']?'selected':''?>><?=htmlspecialchars($s['nombre'])?></option><?php endforeach; ?></select></div>
  <div class="form-group"><label>Área</label><select name="id_area"><option value="">Sin área</option><?php foreach($areas as $a): ?><option value="<?=$a['id_area']?>" <?=($movil['id_area']??'')==$a['id_area']?'selected':''?>><?=htmlspecialchars($a['nombre'])?></option><?php endforeach; ?></select></div>
  <div class="form-group"><label>Usuario</label><input type="text" name="usuario_asignado" value="<?=htmlspecialchars($movil['usuario_asignado']??'')?>"></div>
  <div class="form-group"><label>F. Compra</label><input type="date" name="fecha_compra" value="<?=htmlspecialchars($movil['fecha_compra']??'')?>"></div>
  <div class="form-group"><label>Garantía hasta</label><input type="date" name="garantia_hasta" value="<?=htmlspecialchars($movil['garantia_hasta']??'')?>"></div>
  <div class="form-group"><label>Costo</label><input type="number" name="costo" step="0.01" value="<?=htmlspecialchars($movil['costo']??'')?>"></div>
  <div class="form-group full"><label>Observaciones</label><textarea name="observaciones"><?=htmlspecialchars($movil['observaciones']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=moviles" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?=$isEdit?'Guardar':'Registrar'?></button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
