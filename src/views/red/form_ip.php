<?php $isEdit=!empty($ip['id_ip']); $pageTitle=$isEdit?'Editar Dirección IP':'Nueva Dirección IP'; $breadcrumb='Red / '.$pageTitle; ob_start(); ?>
<div class="page-header"><div><h1><?=$pageTitle?></h1></div><a href="index.php?page=red" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=red&action=<?=$isEdit?'updateIp&id='.$ip['id_ip']:'storeIp'?>">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Dirección IP *</label><input type="text" name="direccion_ip" value="<?=htmlspecialchars($ip['direccion_ip']??'')?>" required placeholder="192.168.10.100"></div>
  <div class="form-group"><label>VLAN</label>
    <select name="id_vlan"><option value="">Sin VLAN</option>
    <?php foreach($vlans as $v): ?><option value="<?=$v['id_vlan']?>" <?=($ip['id_vlan']??'')==$v['id_vlan']?'selected':''?>>VLAN <?=$v['numero_vlan']?> — <?=htmlspecialchars($v['nombre'])?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Tipo</label>
    <select name="tipo"><?php foreach(['Estática','DHCP','Reservada','Gateway','Servidor DNS','Servidor DHCP','Virtual IP','Otro'] as $t): ?><option value="<?=$t?>" <?=($ip['tipo']??'Estática')===$t?'selected':''?>><?=$t?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Equipo</label>
    <select name="id_activo"><option value="">Sin equipo</option>
    <?php foreach($equipos as $e): ?><option value="<?=$e['id_activo']?>" <?=($ip['id_activo']??'')===$e['id_activo']?'selected':''?>><?=htmlspecialchars($e['id_activo'].' — '.$e['nombre'])?></option><?php endforeach; ?></select>
  </div>
  <div class="form-group"><label>Hostname</label><input type="text" name="hostname" value="<?=htmlspecialchars($ip['hostname']??'')?>"></div>
  <div class="form-group"><label>MAC Address</label><input type="text" name="mac_address" value="<?=htmlspecialchars($ip['mac_address']??'')?>" placeholder="AA:BB:CC:DD:EE:FF"></div>
  <div class="form-group"><label>En uso</label>
    <select name="en_uso"><option value="1" <?=($ip['en_uso']??1)?'selected':''?>>Sí</option><option value="0" <?=!($ip['en_uso']??1)?'selected':''?>>No</option></select>
  </div>
  <?php if(!$isEdit): ?><div class="form-group"><label>Fecha Asignación</label><input type="date" name="fecha_asignacion" value="<?=date('Y-m-d')?>"></div><?php endif; ?>
  <div class="form-group full"><label>Descripción</label><textarea name="descripcion"><?=htmlspecialchars($ip['descripcion']??'')?></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=red" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?=$isEdit?'Guardar':'Registrar'?></button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
