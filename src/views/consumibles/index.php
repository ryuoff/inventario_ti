<?php $pageTitle='Consumibles'; $breadcrumb='Consumibles'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div><?php endif; ?>

<!-- Modal movimiento stock -->
<div id="modalMov" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:999;align-items:center;justify-content:center">
  <div style="background:var(--bg-2);border:1px solid var(--border);border-radius:10px;padding:28px;width:380px">
    <h3 style="margin-bottom:16px"><i class="fa-solid fa-right-left"></i> Registrar Movimiento</h3>
    <form method="POST" action="index.php?page=consumibles&action=movimiento">
      <input type="hidden" name="id_consumible" id="mov_id">
      <div class="form-group" style="margin-bottom:12px">
        <label>Tipo de movimiento</label>
        <select name="tipo">
          <option value="Entrada">📥 Entrada (agregar stock)</option>
          <option value="Salida">📤 Salida (retirar stock)</option>
        </select>
      </div>
      <div class="form-group" style="margin-bottom:12px">
        <label>Cantidad</label>
        <input type="number" name="cantidad" min="1" value="1" required>
      </div>
      <div class="form-group" style="margin-bottom:16px">
        <label>Motivo</label>
        <input type="text" name="motivo" placeholder="Motivo del movimiento">
      </div>
      <div class="d-flex gap-8">
        <button type="button" onclick="document.getElementById('modalMov').style.display='none'" class="btn btn-secondary">Cancelar</button>
        <button type="submit" class="btn btn-primary">Registrar</button>
      </div>
    </form>
  </div>
</div>

<div class="page-header">
  <div><h1>Consumibles y Stock</h1><p><?=$total??0?> artículos</p></div>
  <div class="page-actions">
    <a href="index.php?page=consumibles&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo</a>
  </div>
</div>
<div class="card">
  <form method="GET" class="filter-bar">
    <input type="hidden" name="page" value="consumibles">
    <input type="text" name="buscar" placeholder="🔍 Nombre, marca, no. parte..." value="<?=htmlspecialchars($_GET['buscar']??'')?>">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
    <a href="index.php?page=consumibles" class="btn btn-secondary">Limpiar</a>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>Nombre</th><th>Categoría</th><th>Marca</th><th>Stock</th><th>Mínimo</th><th>Ubicación</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php if(empty($consumibles)): ?>
    <tr><td colspan="8" class="empty-state"><i class="fa-solid fa-boxes-stacked" style="font-size:28px;display:block;margin-bottom:8px;color:var(--text-dim)"></i>Sin consumibles</td></tr>
    <?php else: foreach($consumibles as $c):
      $agotado = $c['stock_actual'] <= 0;
      $bajo    = !$agotado && $c['stock_actual'] <= $c['stock_minimo'];
    ?>
    <tr class="<?=$agotado?'row-alert':($bajo?'row-warn':'')?>">
      <td>
        <strong><?=htmlspecialchars($c['nombre'])?></strong>
        <?php if($c['numero_parte']??''): ?><br><span class="chip" style="font-size:10px"><?=htmlspecialchars($c['numero_parte'])?></span><?php endif; ?>
      </td>
      <td class="text-muted"><?=htmlspecialchars($c['categoria']??'')?></td>
      <td class="text-muted"><?=htmlspecialchars($c['marca']??'—')?></td>
      <td><span class="badge <?=$agotado?'badge-red':($bajo?'badge-yellow':'badge-green')?>"><?=$c['stock_actual']?> <?=htmlspecialchars($c['unidad']??'')?></span></td>
      <td class="text-muted"><?=$c['stock_minimo']?></td>
      <td class="text-muted"><?=htmlspecialchars($c['ubicacion_almacen']??'—')?></td>
      <td>
        <?php if($agotado): ?><span class="badge badge-red">Agotado</span>
        <?php elseif($bajo): ?><span class="badge badge-yellow">Bajo stock</span>
        <?php else: ?><span class="badge badge-green">OK</span><?php endif; ?>
      </td>
      <td class="d-flex gap-8">
        <button onclick="document.getElementById('mov_id').value=<?=$c['id_consumible']?>;document.getElementById('modalMov').style.display='flex'" class="btn btn-sm btn-secondary" title="Movimiento de stock"><i class="fa-solid fa-right-left"></i></button>
        <a href="index.php?page=consumibles&action=edit&id=<?=$c['id_consumible']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
