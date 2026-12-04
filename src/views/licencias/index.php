<?php $pageTitle='Licencias'; $breadcrumb='Licencias'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <strong>Error:</strong> <?=htmlspecialchars($error_db)?></div><?php endif; ?>

<div class="page-header">
  <div><h1>Licencias de Software</h1><p><?=$total??0?> licencias</p></div>
  <div class="page-actions">
    <a href="index.php?page=licencias&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nueva licencia</a>
  </div>
</div>
<div class="card">
  <form method="GET" class="filter-bar">
    <input type="hidden" name="page" value="licencias">
    <input type="text" name="buscar" placeholder="🔍 Software, clave, tipo..." value="<?=htmlspecialchars($_GET['buscar']??'')?>">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
    <a href="index.php?page=licencias" class="btn btn-secondary">Limpiar</a>
  </form>
  <?php if(empty($licencias)): ?>
  <div class="empty-state" style="padding:60px">
    <i class="fa-solid fa-key" style="font-size:40px;color:var(--text-dim);margin-bottom:12px;display:block"></i>
    <p><?=!empty($error_db)?'Error al cargar':'No hay licencias registradas'?></p>
    <?php if(empty($error_db)): ?>
    <a href="index.php?page=licencias&action=create" class="btn btn-primary" style="margin-top:12px"><i class="fa-solid fa-plus"></i> Agregar primera licencia</a>
    <?php endif; ?>
  </div>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Software</th><th>Tipo</th><th>Fabricante</th><th>Uso / Total</th><th>Vencimiento</th><th>Días</th><th>Costo</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach($licencias as $l):
      $dias = is_null($l['dias_vencimiento']) ? null : (int)$l['dias_vencimiento'];
      $badgeDias = is_null($dias)?'':($dias<0?'badge-red':($dias<30?'badge-yellow':'badge-green'));
      $usada = (int)($l['cantidad_usada']??0);
      $total_lic = (int)($l['cantidad_total']??0);
    ?>
    <tr class="<?=!is_null($dias)&&$dias<0?'row-alert':(!is_null($dias)&&$dias<30?'row-warn':'')?>">
      <td>
        <strong><?=htmlspecialchars($l['software']??'')?></strong>
        <?php if($l['version']??''): ?><span class="text-muted" style="font-size:11px"> v<?=htmlspecialchars($l['version'])?></span><?php endif; ?>
        <?php if($l['clave_producto']??''): ?><br><span class="text-mono" style="font-size:10px;color:var(--text-dim)"><?=htmlspecialchars(substr($l['clave_producto'],0,28))?></span><?php endif; ?>
      </td>
      <td><span class="badge badge-blue"><?=htmlspecialchars($l['tipo_licencia']??'—')?></span></td>
      <td class="text-muted"><?=htmlspecialchars($l['fabricante']??'—')?></td>
      <td><span class="badge <?=$usada>=$total_lic&&$total_lic>0?'badge-red':'badge-blue'?>"><?=$usada?>/<?=$total_lic?></span></td>
      <td class="text-mono"><?=$l['fecha_vencimiento']??'Sin vencimiento'?></td>
      <td><?php if(!is_null($dias)): ?><span class="badge <?=$badgeDias?>"><?=$dias>0?'+'.$dias:$dias?>d</span><?php else: ?>—<?php endif; ?></td>
      <td><?=$l['costo_total']?'$'.number_format((float)$l['costo_total'],2):'—'?></td>
      <td class="d-flex gap-8">
        <a href="index.php?page=licencias&action=edit&id=<?=$l['id_licencia']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
        <a href="index.php?page=licencias&action=delete&id=<?=$l['id_licencia']?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar esta licencia?" title="Eliminar"><i class="fa-solid fa-trash"></i></a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php if(($last_page??1)>1): ?><div class="pagination"><?php for($i=1;$i<=$last_page;$i++): ?><?php if($i===$page): ?><span class="current"><?=$i?></span><?php else: ?><a href="?<?=http_build_query(array_merge($_GET,['p'=>$i]))?>"><?=$i?></a><?php endif; ?><?php endfor; ?></div><?php endif; ?>
  <?php endif; ?>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
