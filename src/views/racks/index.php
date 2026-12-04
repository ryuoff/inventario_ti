<?php $pageTitle='Rack / Data Center'; $breadcrumb='Rack / DC'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div><?php endif; ?>
<div class="page-header">
  <div><h1>Rack / Data Center</h1></div>
  <div class="page-actions">
    <a href="index.php?page=racks&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo rack</a>
  </div>
</div>
<div class="dash-grid">
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-database"></i> Ubicaciones DC</span></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Ubicación</th><th>Responsable</th></tr></thead>
      <tbody>
      <?php if(empty($ubicaciones)): ?><tr><td colspan="2" class="empty-state">Sin ubicaciones</td></tr>
      <?php else: foreach($ubicaciones as $u): ?>
      <tr><td><strong><?=htmlspecialchars($u['nombre'])?></strong></td><td class="text-muted"><?=htmlspecialchars($u['responsable']??'—')?></td></tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-server"></i> Racks</span></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Nombre</th><th>Ubicación</th><th>Capacidad</th><th>Ocupación</th><th>Tipo</th><th>Marca / Modelo</th><th>Acciones</th></tr></thead>
      <tbody>
      <?php if(empty($racks)): ?><tr><td colspan="7" class="empty-state">Sin racks registrados</td></tr>
      <?php else: foreach($racks as $r):
        $pct = $r['unidades_u']>0 ? min(100,round(($r['equipos_count']??0)/$r['unidades_u']*100)) : 0;
      ?>
      <tr>
        <td><strong><?=htmlspecialchars($r['nombre'])?></strong></td>
        <td class="text-muted"><?=htmlspecialchars($r['ubicacion']??'—')?></td>
        <td class="text-mono"><?=$r['unidades_u']?> U</td>
        <td>
          <div style="display:flex;align-items:center;gap:8px">
            <div style="background:var(--bg-3);border-radius:4px;height:8px;width:80px;overflow:hidden">
              <div style="background:<?=$pct>80?'var(--red)':($pct>60?'var(--yellow)':'var(--green)')?>; height:100%;width:<?=$pct?>%"></div>
            </div>
            <span class="text-mono text-muted" style="font-size:11px"><?=$r['equipos_count']?> eq. (<?=$pct?>%)</span>
          </div>
        </td>
        <td class="text-muted"><?=$r['tipo']??'—'?></td>
        <td class="text-muted"><?=htmlspecialchars(trim(($r['marca']??'').' '.($r['modelo']??'')))?></td>
        <td class="d-flex gap-8">
          <a href="index.php?page=racks&action=edit&id=<?=$r['id_rack']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
          <a href="index.php?page=racks&action=delete&id=<?=$r['id_rack']?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar rack <?=htmlspecialchars($r['nombre'])?>?" title="Eliminar"><i class="fa-solid fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table></div>
  </div>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
