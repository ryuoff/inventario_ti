<?php $pageTitle='Cuentas y Accesos'; $breadcrumb='Cuentas y Accesos'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div><?php endif; ?>
<div class="page-header">
  <div><h1>Cuentas y Accesos</h1><p><?=count($cuentas??[])?> cuentas registradas</p></div>
  <div class="page-actions">
    <a href="index.php?page=cuentas&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nueva cuenta</a>
  </div>
</div>
<div class="card">
  <form method="GET" class="filter-bar">
    <input type="hidden" name="page" value="cuentas">
    <input type="text" name="buscar" placeholder="🔍 Usuario, sistema, email..." value="<?=htmlspecialchars($_GET['buscar']??'')?>">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
    <a href="index.php?page=cuentas" class="btn btn-secondary">Limpiar</a>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>Usuario</th><th>Sistema</th><th>Área</th><th>Tipo</th><th>Nivel</th><th>MFA</th><th>Vencimiento</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php if(empty($cuentas)): ?>
    <tr><td colspan="9" class="empty-state"><i class="fa-solid fa-user-lock" style="font-size:28px;display:block;margin-bottom:8px;color:var(--text-dim)"></i>Sin cuentas registradas</td></tr>
    <?php else: foreach($cuentas as $c):
      $vencida = $c['fecha_vencimiento'] && $c['fecha_vencimiento'] < date('Y-m-d');
    ?>
    <tr class="<?=$vencida&&$c['activa']?'row-warn':''?>">
      <td>
        <strong><?=htmlspecialchars($c['usuario'])?></strong>
        <?php if($c['email_corporativo']??''): ?><br><span class="text-muted" style="font-size:10px"><?=htmlspecialchars($c['email_corporativo'])?></span><?php endif; ?>
      </td>
      <td><span class="chip"><?=htmlspecialchars($c['sistema'])?></span></td>
      <td class="text-muted"><?=htmlspecialchars($c['area']??'—')?></td>
      <td class="text-muted"><?=htmlspecialchars($c['tipo_cuenta']??'—')?></td>
      <td><span class="badge badge-blue"><?=htmlspecialchars($c['nivel_acceso']??'—')?></span></td>
      <td><?=$c['mfa_habilitado']?'<span class="badge badge-green">✓ MFA</span>':'<span class="badge badge-gray">No</span>'?></td>
      <td class="text-mono text-muted" style="font-size:11px">
        <?php if($c['fecha_vencimiento']): ?>
          <span class="<?=$vencida?'text-red':''?>"><?=$c['fecha_vencimiento']?><?=$vencida?' ⚠️':''?></span>
        <?php else: ?>—<?php endif; ?>
      </td>
      <td>
        <a href="index.php?page=cuentas&action=toggleActiva&id=<?=$c['id_cuenta']?>" title="Click para cambiar estado">
          <span class="badge <?=$c['activa']?'badge-green':'badge-gray'?>" style="cursor:pointer"><?=$c['activa']?'Activa':'Inactiva'?></span>
        </a>
      </td>
      <td class="d-flex gap-8">
        <a href="index.php?page=cuentas&action=edit&id=<?=$c['id_cuenta']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
        <a href="index.php?page=cuentas&action=delete&id=<?=$c['id_cuenta']?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar cuenta '<?=htmlspecialchars($c['usuario'])?>?'" title="Eliminar"><i class="fa-solid fa-trash"></i></a>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
