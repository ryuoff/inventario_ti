<?php $pageTitle='Usuarios del Sistema'; $breadcrumb='Usuarios del Sistema'; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>
<?php if(!empty($error_db)): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div><?php endif; ?>
<div class="page-header">
  <div>
    <h1>Usuarios del Sistema</h1>
    <p>Gestión de acceso al inventario TI — <?=count($usuarios??[])?> usuarios</p>
  </div>
  <div class="page-actions">
    <a href="index.php?page=usuarios&action=create" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Nuevo usuario</a>
  </div>
</div>

<!-- Cards por rol -->
<?php
$roles = ['admin'=>['color'=>'#f85149','icon'=>'fa-shield-halved','label'=>'Administradores'],
          'tecnico'=>['color'=>'#00d4ff','icon'=>'fa-screwdriver-wrench','label'=>'Técnicos'],
          'consulta'=>['color'=>'#3fb950','icon'=>'fa-user','label'=>'Usuario']];
$byRol=['admin'=>[],'tecnico'=>[],'consulta'=>[]];
foreach($usuarios??[] as $u) $byRol[$u['rol']][]=$u;
?>
<div class="dash-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
  <?php foreach($roles as $r=>$cfg): ?>
  <div class="card" style="border-top:3px solid <?=$cfg['color']?>">
    <div style="display:flex;align-items:center;gap:12px;padding:16px 20px">
      <i class="fa-solid <?=$cfg['icon']?>" style="font-size:22px;color:<?=$cfg['color']?>"></i>
      <div>
        <div style="font-size:24px;font-weight:700;color:<?=$cfg['color']?>"><?=count($byRol[$r])?></div>
        <div style="font-size:12px;color:var(--text-dim)"><?=$cfg['label']?></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="table-wrap"><table>
    <thead><tr><th>Nombre</th><th>Username</th><th>Email</th><th>Rol</th><th>Último Acceso</th><th>Creado</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php if(empty($usuarios)): ?>
    <tr><td colspan="8" class="empty-state">Sin usuarios</td></tr>
    <?php else:
    $rolBadge=['admin'=>'badge-red','tecnico'=>'badge-blue','consulta'=>'badge-green'];
    $rolIcon=['admin'=>'fa-shield-halved','tecnico'=>'fa-screwdriver-wrench','consulta'=>'fa-user'];
    foreach($usuarios as $u):
      $esYo = $u['id'] === Auth::id();
    ?>
    <tr>
      <td>
        <strong><?=htmlspecialchars($u['nombre'])?></strong>
        <?php if($esYo): ?><span class="chip" style="font-size:10px;margin-left:6px">Tú</span><?php endif; ?>
      </td>
      <td class="text-mono"><i class="fa-solid <?=$rolIcon[$u['rol']]??'fa-user'?>" style="font-size:11px;margin-right:4px;opacity:.7"></i><?=htmlspecialchars($u['username'])?></td>
      <td class="text-muted"><?=htmlspecialchars($u['email'])?></td>
      <td>
        <span class="badge <?=$rolBadge[$u['rol']]??'badge-gray'?>"><?=$u['rol']==='consulta'?'Usuario':ucfirst($u['rol'])?></span>
      </td>
      <td class="text-mono text-muted" style="font-size:11px"><?=$u['ultimo_acceso']?substr($u['ultimo_acceso'],0,16):'Nunca'?></td>
      <td class="text-mono text-muted" style="font-size:11px"><?=substr($u['creado_en'],0,10)?></td>
      <td>
        <?php if(!$esYo): ?>
        <a href="index.php?page=usuarios&action=toggleActivo&id=<?=$u['id']?>" title="Click para cambiar">
          <span class="badge <?=$u['activo']?'badge-green':'badge-gray'?>" style="cursor:pointer"><?=$u['activo']?'Activo':'Inactivo'?></span>
        </a>
        <?php else: ?>
        <span class="badge badge-green">Activo</span>
        <?php endif; ?>
      </td>
      <td class="d-flex gap-8">
        <a href="index.php?page=usuarios&action=edit&id=<?=$u['id']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
        <?php if(!$esYo): ?>
        <a href="index.php?page=usuarios&action=delete&id=<?=$u['id']?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar usuario '<?=htmlspecialchars($u['username'])?>?  Esta acción no se puede deshacer." title="Eliminar"><i class="fa-solid fa-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>

<div class="card" style="border-left:3px solid var(--yellow);padding:16px 20px;display:flex;gap:12px;align-items:flex-start;margin-top:4px">
  <i class="fa-solid fa-circle-info" style="color:var(--yellow);margin-top:2px"></i>
  <div style="font-size:13px;color:var(--text-dim)">
    <strong style="color:var(--text)">Roles del sistema:</strong><br>
    <span style="color:#f85149">● Admin</span> — Acceso total: todos los módulos, gestión de usuarios, catálogos y auditoría.<br>
    <span style="color:#00d4ff">● Técnico</span> — CRUD en equipos, tickets, mantenimiento, móviles, consumibles y préstamos. Sin acceso a usuarios ni auditoría.<br>
    <span style="color:#3fb950">● Usuario</span> — Portal de soporte: puede crear y ver sus propios tickets de soporte.
  </div>
</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
