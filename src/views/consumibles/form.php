<?php $isEdit=!empty($consumible['id_consumible']); $pageTitle=$isEdit?'Editar Consumible':'Nuevo Consumible'; $breadcrumb='Consumibles / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=consumibles" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=consumibles&action=<?=$isEdit?'update&id='.$consumible['id_consumible']:'store'?>">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Categoría *</label><select name="id_categoria" required><option value="">Seleccionar...</option><?php foreach($categorias as $c): ?><option value="<?=$c['id_categoria']?>" <?=($consumible['id_categoria']??'')==$c['id_categoria']?'selected':''?>><?=htmlspecialchars($c['nombre'])?></option><?php endforeach; ?></select></div>
  <div class="form-group"><label>Nombre *</label><input type="text" name="nombre" value="<?=htmlspecialchars($consumible['nombre']??'')?>" required></div>
  <div class="form-group"><label>Marca</label><input type="text" name="marca" value="<?=htmlspecialchars($consumible['marca']??'')?>"></div>
  <div class="form-group"><label>No. Parte</label><input type="text" name="numero_parte" value="<?=htmlspecialchars($consumible['numero_parte']??'')?>"></div>
  <div class="form-group"><label>Unidad</label><input type="text" name="unidad" value="<?=htmlspecialchars($consumible['unidad']??'pieza')?>"></div>
  <?php if(!$isEdit): ?><div class="form-group"><label>Stock Inicial</label><input type="number" name="stock_actual" value="0" min="0"></div><?php endif; ?>
  <div class="form-group"><label>Stock Mínimo</label><input type="number" name="stock_minimo" value="<?=$consumible['stock_minimo']??2?>" min="0"></div>
  <div class="form-group"><label>Ubicación Almacén</label><input type="text" name="ubicacion_almacen" value="<?=htmlspecialchars($consumible['ubicacion_almacen']??'')?>"></div>
  <div class="form-group full"><label>Descripción</label><textarea name="descripcion"><?=htmlspecialchars($consumible['descripcion']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=consumibles" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?=$isEdit?'Guardar':'Registrar'?></button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
