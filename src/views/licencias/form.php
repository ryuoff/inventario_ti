<?php $isEdit=!empty($licencia['id_licencia']); $pageTitle=$isEdit?'Editar Licencia':'Nueva Licencia'; $breadcrumb='Licencias / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=licencias" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=licencias&action=<?=$isEdit?'update&id='.$licencia['id_licencia']:'store'?>">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Software *</label>
    <select name="id_software" required><option value="">Seleccionar...</option>
    <?php foreach($softwares as $s): ?><option value="<?=$s['id_software']?>" <?=($licencia['id_software']??'')==$s['id_software']?'selected':''?>><?=htmlspecialchars($s['nombre'].' ('.$s['fabricante'].')')?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Tipo de Licencia *</label>
    <select name="tipo_licencia"><?php foreach(['OEM','Volumen','Suscripción','Perpetua','Freemium','Open Source'] as $t): ?>
    <option value="<?=$t?>" <?=($licencia['tipo_licencia']??'Perpetua')===$t?'selected':''?>><?=$t?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Clave de Producto</label><input type="text" name="clave_producto" value="<?=htmlspecialchars($licencia['clave_producto']??'')?>" placeholder="XXXXX-XXXXX-XXXXX"></div>
  <div class="form-group"><label>Cantidad Total *</label><input type="number" name="cantidad_total" value="<?=$licencia['cantidad_total']??1?>" min="1" required></div>
  <div class="form-group"><label>Fecha de Compra</label><input type="date" name="fecha_compra" value="<?=$licencia['fecha_compra']??''?>"></div>
  <div class="form-group"><label>Fecha de Vencimiento</label><input type="date" name="fecha_vencimiento" value="<?=$licencia['fecha_vencimiento']??''?>"></div>
  <div class="form-group"><label>Costo Total</label><input type="number" name="costo_total" value="<?=$licencia['costo_total']??''?>" step="0.01" min="0"></div>
  <div class="form-group"><label>No. Contrato</label><input type="text" name="numero_contrato" value="<?=htmlspecialchars($licencia['numero_contrato']??'')?>"></div>
  <div class="form-group full"><label>Notas</label><textarea name="notas"><?=htmlspecialchars($licencia['notas']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=licencias" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?=$isEdit?'Guardar cambios':'Registrar licencia'?></button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
