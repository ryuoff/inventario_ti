<?php $pageTitle='Red / IPs'; $breadcrumb='Red / IPs'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div><?php endif; ?>
<div class="page-header">
  <div><h1>Red / IPs</h1><p><?=count($ips??[])?> direcciones · <?=count($vlans??[])?> VLANs</p></div>
  <div class="page-actions">
    <a href="index.php?page=red&action=createIp" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nueva IP</a>
    <a href="index.php?page=red&action=createVlan" class="btn btn-secondary"><i class="fa-solid fa-plus"></i> Nueva VLAN</a>
  </div>
</div>
<div class="dash-grid">
  <div class="card span-2">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-network-wired"></i> Direcciones IP</span></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Dirección IP</th><th>VLAN</th><th>Tipo</th><th>Equipo</th><th>Hostname</th><th>MAC</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
      <?php if(empty($ips)): ?><tr><td colspan="8" class="empty-state">Sin IPs registradas</td></tr>
      <?php else: foreach($ips as $ip): ?>
      <tr>
        <td class="text-mono"><strong><?=htmlspecialchars($ip['direccion_ip'])?></strong></td>
        <td><?=$ip['vlan']?'<span class="chip">VLAN '.htmlspecialchars($ip['numero_vlan']).' — '.htmlspecialchars($ip['vlan']).'</span>':'—'?></td>
        <td><span class="badge badge-blue"><?=htmlspecialchars($ip['tipo']??'—')?></span></td>
        <td class="text-mono text-muted"><?=htmlspecialchars($ip['id_activo']??'—')?><?=$ip['marca']?' <span class="text-muted">'.htmlspecialchars($ip['marca'].' '.$ip['modelo']).'</span>':''?></td>
        <td class="text-mono text-muted"><?=htmlspecialchars($ip['hostname']??'—')?></td>
        <td class="text-mono text-muted" style="font-size:11px"><?=htmlspecialchars($ip['mac_address']??'—')?></td>
        <td><span class="badge <?=$ip['en_uso']?'badge-green':'badge-gray'?>"><?=$ip['en_uso']?'En uso':'Libre'?></span></td>
        <td class="d-flex gap-8">
          <a href="index.php?page=red&action=editIp&id=<?=$ip['id_ip']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
          <a href="index.php?page=red&action=deleteIp&id=<?=$ip['id_ip']?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar IP <?=htmlspecialchars($ip['direccion_ip'])?>?" title="Eliminar"><i class="fa-solid fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card span-2">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-sitemap"></i> VLANs</span></div>
    <div class="table-wrap"><table>
      <thead><tr><th>No.</th><th>Nombre</th><th>Subred</th><th>Gateway</th><th>DNS Primario</th><th>Acciones</th></tr></thead>
      <tbody>
      <?php if(empty($vlans)): ?><tr><td colspan="6" class="empty-state">Sin VLANs</td></tr>
      <?php else: foreach($vlans as $v): ?>
      <tr>
        <td class="text-mono"><strong><?=$v['numero_vlan']?></strong></td>
        <td><?=htmlspecialchars($v['nombre'])?></td>
        <td class="text-mono text-muted"><?=htmlspecialchars($v['subred']??'—')?></td>
        <td class="text-mono text-muted"><?=htmlspecialchars($v['gateway']??'—')?></td>
        <td class="text-mono text-muted"><?=htmlspecialchars($v['dns_primario']??'—')?></td>
        <td class="d-flex gap-8">
          <a href="index.php?page=red&action=editVlan&id=<?=$v['id_vlan']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
          <a href="index.php?page=red&action=deleteVlan&id=<?=$v['id_vlan']?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar VLAN <?=$v['numero_vlan']?>?" title="Eliminar"><i class="fa-solid fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table></div>
  </div>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
