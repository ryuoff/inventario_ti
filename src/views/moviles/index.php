<?php if(!isset($error_db)) $error_db=""; $pageTitle='Dispositivos Móviles'; $breadcrumb='Dispositivos Móviles'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<div class="page-header">
  <div><h1>Dispositivos Móviles</h1><p><?=$total?> dispositivos</p></div>
  <div class="page-actions"><?php if(Auth::hasRole([ROL_ADMIN,ROL_TECNICO])): ?><a href="index.php?page=moviles&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo</a><?php endif; ?></div>
</div>
<div class="card">
  <form method="GET" class="filter-bar"><input type="hidden" name="page" value="moviles">
    <input type="text" name="buscar" placeholder="🔍 IMEI, marca, usuario..." value="<?=htmlspecialchars($_GET['buscar']??'')?>">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
    <a href="index.php?page=moviles" class="btn btn-secondary">Limpiar</a>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>Tipo</th><th>Marca / Modelo</th><th>IMEI</th><th>No. Teléfono</th><th>Usuario</th><th>Área</th><th>Estado</th><?php if(Auth::hasRole([ROL_ADMIN,ROL_TECNICO])): ?><th></th><?php endif; ?></tr></thead>
    <tbody>
    <?php if(empty($moviles)): ?><tr><td colspan="8" class="empty-state">Sin dispositivos</td></tr>
    <?php else: foreach($moviles as $m): ?>
    <tr>
      <td><?=htmlspecialchars($m['tipo'])?></td>
      <td><strong><?=htmlspecialchars($m['marca'])?></strong> <?=htmlspecialchars($m['modelo'])?></td>
      <td class="text-mono text-muted"><?=htmlspecialchars($m['imei']??'—')?></td>
      <td><?=htmlspecialchars($m['numero_telefono']??'—')?></td>
      <td><?=htmlspecialchars($m['usuario_asignado']??'—')?></td>
      <td class="text-muted"><?=htmlspecialchars($m['area']??'—')?></td>
      <td><span class="badge badge-<?=$m['estado']==='Activo'?'green':'gray'?>"><?=$m['estado']?></span></td>
      <?php if(Auth::hasRole([ROL_ADMIN,ROL_TECNICO])): ?>
      <td class="d-flex gap-8">
        <a href="index.php?page=moviles&action=edit&id=<?=$m['id_movil']?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-pen"></i></a>
        <?php if(Auth::hasRole([ROL_ADMIN])): ?><a href="index.php?page=moviles&action=delete&id=<?=$m['id_movil']?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar?"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
      </td>
      <?php endif; ?>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
