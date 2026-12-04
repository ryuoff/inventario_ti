<?php $pageTitle='Mis Tickets'; $breadcrumb='Mis Tickets'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div><?php endif; ?>

<div class="page-header">
  <div><h1>Mis Tickets de Soporte</h1><p style="color:var(--text-dim)"><?=count($tickets??[])?> solicitudes registradas</p></div>
  <div class="page-actions">
    <a href="index.php?page=mis_tickets&action=create" class="btn btn-primary" style="font-size:14px;padding:10px 20px">
      <i class="fa-solid fa-headset"></i> Nueva solicitud
    </a>
  </div>
</div>

<!-- Filtro estatus -->
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
  <?php
  $filtros=[''=> 'Todos','Nuevo'=>'Nuevos','Asignado'=>'Asignados','En Proceso'=>'En Proceso','Resuelto'=>'Resueltos','Cerrado'=>'Cerrados'];
  $estAct=$_GET['estatus']??'';
  foreach($filtros as $val=>$lbl):
  ?>
  <a href="index.php?page=mis_tickets<?=$val?'&estatus='.urlencode($val):''?>"
     class="btn btn-sm <?=$estAct===$val?'btn-primary':'btn-secondary'?>"><?=$lbl?></a>
  <?php endforeach; ?>
</div>

<div class="card">
  <?php if(empty($tickets)): ?>
  <div class="empty-state" style="padding:70px">
    <i class="fa-solid fa-ticket" style="font-size:48px;color:var(--text-dim);margin-bottom:16px;display:block"></i>
    <?php if($estAct): ?>
    <p>No tienes tickets con estatus "<?=htmlspecialchars($estAct)?>"</p>
    <a href="index.php?page=mis_tickets" class="btn btn-secondary" style="margin-top:12px">Ver todos</a>
    <?php else: ?>
    <p style="font-size:16px;margin-bottom:8px">No has creado ningún ticket aún</p>
    <p style="color:var(--text-dim);margin-bottom:20px">¿Tienes algún problema técnico? Crea una solicitud y el equipo de TI te ayudará</p>
    <a href="index.php?page=mis_tickets&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Crear primera solicitud</a>
    <?php endif; ?>
  </div>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Folio</th><th>Asunto</th><th>Categoría</th><th>Prioridad</th><th>Estatus</th><th>Creado</th><th>Técnico</th><th></th></tr></thead>
    <tbody>
    <?php
    $sCls=['Nuevo'=>'badge-blue','Asignado'=>'badge-blue','En Proceso'=>'badge-yellow','Resuelto'=>'badge-green','Cerrado'=>'badge-gray','Cancelado'=>'badge-gray'];
    $pCls=['Crítica'=>'badge-red','Alta'=>'badge-orange','Media'=>'badge-yellow','Baja'=>'badge-gray'];
    foreach($tickets as $t):
      $abierto = !in_array($t['estatus'],['Resuelto','Cerrado','Cancelado']);
    ?>
    <tr>
      <td><span class="chip"><?=htmlspecialchars($t['folio'])?></span></td>
      <td style="max-width:260px"><strong><?=htmlspecialchars(mb_substr($t['titulo'],0,50))?></strong></td>
      <td class="text-muted"><?=htmlspecialchars($t['categoria']??'')?></td>
      <td><span class="badge <?=$pCls[$t['prioridad']]??'badge-gray'?>"><?=$t['prioridad']?></span></td>
      <td>
        <span class="badge <?=$sCls[$t['estatus']]??'badge-gray'?>"><?=$t['estatus']?></span>
        <?php if($abierto && ($t['horas_abierto']??0) > ($t['sla_horas']??99)): ?>
        <span class="badge badge-red" style="font-size:9px">SLA vencido</span>
        <?php endif; ?>
      </td>
      <td class="text-mono text-muted" style="font-size:11px"><?=substr($t['fecha_apertura'],0,10)?></td>
      <td class="text-muted"><?=htmlspecialchars($t['tecnico_asignado']??'Pendiente de asignación')?></td>
      <td><a href="index.php?page=mis_tickets&action=ver&id=<?=$t['id_ticket']?>" class="btn btn-sm btn-secondary">Ver detalle</a></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
