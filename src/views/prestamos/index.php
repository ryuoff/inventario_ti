<?php $pageTitle='Préstamos'; $breadcrumb='Préstamos'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div><?php endif; ?>

<!-- Modal devolución -->
<div id="modalDev" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:999;align-items:center;justify-content:center">
  <div style="background:var(--bg-2);border:1px solid var(--border);border-radius:10px;padding:28px;width:380px">
    <h3 style="margin-bottom:16px"><i class="fa-solid fa-rotate-left"></i> Registrar Devolución</h3>
    <form method="POST" action="index.php?page=prestamos&action=devolver">
      <input type="hidden" name="id_prestamo" id="dev_id">
      <div class="form-group" style="margin-bottom:16px">
        <label>Observaciones (estado del equipo)</label>
        <textarea name="observaciones" placeholder="¿En qué condición regresó el equipo?"></textarea>
      </div>
      <div class="d-flex gap-8">
        <button type="button" onclick="document.getElementById('modalDev').style.display='none'" class="btn btn-secondary">Cancelar</button>
        <button type="submit" class="btn btn-success"><i class="fa-solid fa-check"></i> Confirmar devolución</button>
      </div>
    </form>
  </div>
</div>

<div class="page-header">
  <div><h1>Préstamos de Equipos</h1><p><?=$total??0?> registros</p></div>
  <div class="page-actions">
    <a href="index.php?page=prestamos&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo préstamo</a>
  </div>
</div>
<div class="card">
  <form method="GET" class="filter-bar">
    <input type="hidden" name="page" value="prestamos">
    <select name="estatus">
      <option value="">— Estatus —</option>
      <?php foreach(['Activo','Devuelto','Vencido','Cancelado'] as $s): ?><option value="<?=$s?>" <?=($_GET['estatus']??'')===$s?'selected':''?>><?=$s?></option><?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
    <a href="index.php?page=prestamos" class="btn btn-secondary">Limpiar</a>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>Folio</th><th>Equipo</th><th>Solicitante</th><th>Área</th><th>F. Préstamo</th><th>Dev. Esperada</th><th>Estatus</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php if(empty($prestamos)): ?>
    <tr><td colspan="8" class="empty-state"><i class="fa-solid fa-hand-holding-box" style="font-size:28px;display:block;margin-bottom:8px;color:var(--text-dim)"></i>Sin préstamos</td></tr>
    <?php else: foreach($prestamos as $p):
      $vencido = $p['estatus']==='Activo' && ($p['dias_vencido']??0) > 0;
    ?>
    <tr class="<?=$vencido?'row-alert':''?>">
      <td><span class="chip"><?=htmlspecialchars($p['folio'])?></span></td>
      <td><span class="chip"><?=htmlspecialchars($p['id_activo'])?></span> <span class="text-muted"><?=htmlspecialchars(trim(($p['marca']??'').' '.($p['modelo']??'')))?></span></td>
      <td><?=htmlspecialchars($p['solicitante']??'')?></td>
      <td class="text-muted"><?=htmlspecialchars($p['area']??'—')?></td>
      <td class="text-mono text-muted" style="font-size:11px"><?=htmlspecialchars(substr($p['fecha_prestamo']??'',0,16))?></td>
      <td class="text-mono <?=$vencido?'text-red':''?>"><?=$p['fecha_devolucion_esperada']??'—'?></td>
      <td>
        <?php if($vencido): ?><span class="badge badge-red">Vencido <?=($p['dias_vencido']??0)?>d</span>
        <?php elseif($p['estatus']==='Devuelto'): ?><span class="badge badge-green">Devuelto</span>
        <?php elseif($p['estatus']==='Cancelado'): ?><span class="badge badge-gray">Cancelado</span>
        <?php else: ?><span class="badge badge-blue">Activo</span><?php endif; ?>
      </td>
      <td>
        <?php if($p['estatus']==='Activo'): ?>
        <button onclick="document.getElementById('dev_id').value=<?=$p['id_prestamo']?>;document.getElementById('modalDev').style.display='flex'" class="btn btn-sm btn-success" title="Registrar devolución">
          <i class="fa-solid fa-rotate-left"></i> Devolver
        </button>
        <?php else: ?>
        <span class="text-muted" style="font-size:11px"><?=$p['fecha_devolucion_real']??''?></span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
  <?php if(($last_page??1)>1): ?><div class="pagination"><?php for($i=1;$i<=$last_page;$i++): ?><?php if($i===$page): ?><span class="current"><?=$i?></span><?php else: ?><a href="?<?=http_build_query(array_merge($_GET,['p'=>$i]))?>"><?=$i?></a><?php endif; ?><?php endfor; ?></div><?php endif; ?>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
