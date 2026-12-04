<?php $isEdit=!empty($vlan['id_vlan']); $pageTitle=$isEdit?'Editar VLAN':'Nueva VLAN'; $breadcrumb='Red / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=red" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=red&action=<?=$isEdit?'updateVlan&id='.$vlan['id_vlan']:'storeVlan'?>">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Número VLAN *</label><input type="number" name="numero_vlan" value="<?=$vlan['numero_vlan']??''?>" required min="1" max="4094" placeholder="10"></div>
  <div class="form-group"><label>Nombre *</label><input type="text" name="nombre" value="<?=htmlspecialchars($vlan['nombre']??'')?>" required placeholder="Usuarios TI"></div>
  <div class="form-group"><label>Subred</label><input type="text" name="subred" value="<?=htmlspecialchars($vlan['subred']??'')?>" placeholder="192.168.10.0/24"></div>
  <div class="form-group"><label>Gateway</label><input type="text" name="gateway" value="<?=htmlspecialchars($vlan['gateway']??'')?>" placeholder="192.168.10.1"></div>
  <div class="form-group"><label>DNS Primario</label><input type="text" name="dns_primario" value="<?=htmlspecialchars($vlan['dns_primario']??'')?>"></div>
  <div class="form-group"><label>DNS Secundario</label><input type="text" name="dns_secundario" value="<?=htmlspecialchars($vlan['dns_secundario']??'')?>"></div>
  <div class="form-group full"><label>Descripción</label><textarea name="descripcion"><?=htmlspecialchars($vlan['descripcion']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=red" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?=$isEdit?'Guardar':'Registrar'?></button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
