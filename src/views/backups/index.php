<?php $pageTitle='Backups'; $breadcrumb='Backups'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div><?php endif; ?>
<div class="page-header">
  <div><h1>Gestión de Backups</h1></div>
  <div class="page-actions">
    <a href="index.php?page=backups&action=registrar" class="btn btn-secondary"><i class="fa-solid fa-plus"></i> Registrar backup</a>
    <a href="index.php?page=backups&action=createPolitica" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nueva política</a>
  </div>
</div>
<div class="dash-grid">
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-cloud-arrow-up"></i> Políticas de Backup</span></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Política</th><th>Tipo</th><th>Frecuencia</th><th>Retención</th><th>Destino</th><th>Activa</th><th>Acciones</th></tr></thead>
      <tbody>
      <?php if(empty($politicas)): ?><tr><td colspan="7" class="empty-state">Sin políticas</td></tr>
      <?php else: foreach($politicas as $p): ?>
      <tr>
        <td><strong><?=htmlspecialchars($p['nombre'])?></strong><br><span class="text-muted" style="font-size:11px"><?=htmlspecialchars($p['responsable']??'')?></span></td>
        <td><span class="badge badge-blue"><?=$p['tipo_backup']?></span></td>
        <td><?=$p['frecuencia']?> <?=$p['hora_ejecucion']?'<span class="text-muted" style="font-size:11px">@ '.substr($p['hora_ejecucion'],0,5).'</span>':''?></td>
        <td class="text-muted"><?=$p['retencion_dias']?> días</td>
        <td><span class="chip"><?=$p['destino']?></span></td>
        <td><?=$p['activa']?'<span class="badge badge-green">Sí</span>':'<span class="badge badge-gray">No</span>'?></td>
        <td class="d-flex gap-8">
          <a href="index.php?page=backups&action=editPolitica&id=<?=$p['id_politica']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
          <a href="index.php?page=backups&action=deletePolitica&id=<?=$p['id_politica']?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar política '<?=htmlspecialchars($p['nombre'])?>?'" title="Eliminar"><i class="fa-solid fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card span-2">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Últimos 50 Registros</span></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Política</th><th>Equipo</th><th>Inicio</th><th>Fin</th><th>Resultado</th><th>Tamaño</th><th>Duración</th><th>Verificado</th></tr></thead>
      <tbody>
      <?php if(empty($registros)): ?><tr><td colspan="8" class="empty-state">Sin registros</td></tr>
      <?php else: foreach($registros as $r): ?>
      <tr class="<?=$r['resultado']==='Fallido'?'row-alert':''?>">
        <td><?=htmlspecialchars($r['politica'])?></td>
        <td class="text-mono text-muted"><?=htmlspecialchars($r['id_activo']??'—')?></td>
        <td class="text-mono text-muted" style="font-size:11px"><?=substr($r['fecha_inicio'],0,16)?></td>
        <td class="text-mono text-muted" style="font-size:11px"><?=$r['fecha_fin']?substr($r['fecha_fin'],0,16):'<span class="badge badge-yellow">En proceso</span>'?></td>
        <td><span class="badge <?=$r['resultado']==='Exitoso'?'badge-green':($r['resultado']==='Fallido'?'badge-red':'badge-yellow')?>"><?=$r['resultado']?></span></td>
        <td class="text-muted"><?=$r['tamano_gb']?number_format($r['tamano_gb'],2).' GB':'—'?></td>
        <td class="text-muted"><?=$r['duracion_min']??'—'?> min</td>
        <td><?=$r['verificado']?'<span class="badge badge-green">✓</span>':'<span class="badge badge-gray">—</span>'?></td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table></div>
  </div>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
