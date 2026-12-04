<?php $pageTitle='Auditoría'; $breadcrumb='Auditoría'; ob_start();
$moduloAct = $_GET['modulo']??'';
$opAct     = $_GET['op']??'';
$opBadge   = [
    'INSERT'     => ['badge-green',  'fa-plus',         'Creación'],
    'UPDATE'     => ['badge-yellow', 'fa-pen',           'Cambio'],
    'DELETE'     => ['badge-red',    'fa-trash',         'Eliminación'],
];
$tablaIcon = [
    'equipos'   => ['fa-computer',         '#00d4ff'],
    'tickets'   => ['fa-ticket',            '#f0a500'],
    'usuarios'  => ['fa-users-gear',        '#f85149'],
    'licencias' => ['fa-key',               '#ab7df8'],
    'consumibles'=> ['fa-boxes-stacked',    '#3fb950'],
    'moviles'   => ['fa-mobile-screen',     '#00d4ff'],
    'cuentas'   => ['fa-user-shield',       '#f85149'],
    'red'       => ['fa-network-wired',     '#3fb950'],
];
?>

<div class="page-header">
  <div>
    <h1><i class="fa-solid fa-shield-halved" style="color:var(--accent)"></i> Log de Auditoría</h1>
    <p style="color:var(--text-dim)"><?= number_format($total??0) ?> eventos registrados</p>
  </div>
</div>

<?php if(!empty($error_db)): ?>
<div class="alert alert-error" style="margin-bottom:16px">
  <i class="fa-solid fa-triangle-exclamation"></i>
  <strong>Error al cargar historial.</strong>
  <br><small style="opacity:.7"><?=htmlspecialchars($error_db)?></small>
</div>
<?php endif; ?>

<!-- Filtros -->
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center">
  <span style="font-size:12px;color:var(--text-dim)">Módulo:</span>
  <a href="index.php?page=auditoria<?=$opAct?'&op='.urlencode($opAct):''?>"
     class="btn btn-sm <?=$moduloAct===''?'btn-primary':'btn-secondary'?>">Todos</a>
  <?php foreach($modulos??[] as $m): ?>
  <a href="index.php?page=auditoria&modulo=<?=urlencode($m)?><?=$opAct?'&op='.urlencode($opAct):''?>"
     class="btn btn-sm <?=$moduloAct===$m?'btn-primary':'btn-secondary'?>">
    <?php [$icon,$color] = $tablaIcon[$m] ?? ['fa-database','#888']; ?>
    <i class="fa-solid <?=$icon?>" style="color:<?=$color?>"></i> <?=ucfirst($m)?>
  </a>
  <?php endforeach; ?>

  <span style="font-size:12px;color:var(--text-dim);margin-left:8px">Acción:</span>
  <?php foreach([''=>'Todas','INSERT'=>'Creaciones','UPDATE'=>'Cambios','DELETE'=>'Eliminaciones'] as $v=>$l): ?>
  <a href="index.php?page=auditoria<?=$moduloAct?'&modulo='.urlencode($moduloAct):''?><?=$v?'&op='.urlencode($v):''?>"
     class="btn btn-sm <?=$opAct===$v?'btn-primary':'btn-secondary'?>"><?=$l?></a>
  <?php endforeach; ?>
</div>

<div class="card">
  <?php if(empty($eventos)): ?>
  <div class="empty-state" style="padding:60px">
    <i class="fa-solid fa-shield-halved" style="font-size:48px;color:var(--text-dim);display:block;margin-bottom:16px"></i>
    <p style="font-size:15px;margin-bottom:6px">Sin eventos registrados</p>
    <p style="color:var(--text-dim);font-size:13px">Los cambios en el sistema quedarán registrados automáticamente aquí</p>
  </div>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead>
      <tr>
        <th>Fecha</th>
        <th>Módulo</th>
        <th>Acción</th>
        <th>Referencia</th>
        <th>Detalle del cambio</th>
        <th>Usuario</th>
        <th>IP</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach($eventos as $e):
      // Detectar tipo por campo_modificado para sesiones y login fallido
      $campo = $e['campo_modificado'] ?? $e['detalle'] ?? '';
      if(str_contains($campo,'sesion') && ($e['operacion']??'')==='INSERT') {
          [$badge,$icon,$label] = ['badge-green','fa-right-to-bracket','Inicio sesión'];
      } elseif(str_contains($campo,'sesion') && ($e['operacion']??'')==='DELETE') {
          [$badge,$icon,$label] = ['badge-gray','fa-right-from-bracket','Cierre sesión'];
      } elseif(str_contains($campo,'login_fallido')) {
          [$badge,$icon,$label] = ['badge-red','fa-shield-xmark','Login fallido'];
      } else {
          [$badge,$icon,$label] = $opBadge[$e['operacion']] ?? ['badge-gray','fa-circle-dot', $e['operacion']??''];
      }
      [$tIcon,$tColor] = $tablaIcon[$e['modulo']] ?? ['fa-database','#888'];
    ?>
    <tr>
      <td class="text-mono" style="font-size:11px;white-space:nowrap;color:var(--text-dim)">
        <?=htmlspecialchars(substr($e['fecha']??'',0,16))?>
      </td>
      <td>
        <span style="display:flex;align-items:center;gap:6px;font-size:12px">
          <i class="fa-solid <?=$tIcon?>" style="color:<?=$tColor?>;width:14px;text-align:center"></i>
          <span style="font-weight:500"><?=htmlspecialchars(ucfirst($e['modulo']??''))?></span>
        </span>
      </td>
      <td>
        <span class="badge <?=$badge?>" style="font-size:10px">
          <i class="fa-solid <?=$icon?>" style="margin-right:3px"></i><?=$label?>
        </span>
      </td>
      <td>
        <span class="chip" style="font-size:11px"><?=htmlspecialchars($e['referencia']??'—')?></span>
      </td>
      <td style="max-width:280px;font-size:12px;color:var(--text-dim)">
        <?=htmlspecialchars(mb_substr($e['detalle']??'',0,80))?>
      </td>
      <td>
        <span style="display:flex;align-items:center;gap:7px">
          <div style="width:24px;height:24px;border-radius:50%;background:var(--bg-3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0;color:var(--accent)">
            <?=strtoupper(substr($e['usuario']??'?',0,1))?>
          </div>
          <span style="font-size:12px"><?=htmlspecialchars($e['usuario']??'Sistema')?></span>
        </span>
      </td>
      <td class="text-mono text-muted" style="font-size:11px"><?=htmlspecialchars($e['ip']??'—')?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>

  <!-- Paginación -->
  <?php if(($last_page??1)>1): ?>
  <div style="padding:16px;display:flex;gap:4px;justify-content:center;flex-wrap:wrap">
    <?php if($page>1): ?>
    <a href="?<?=http_build_query(array_merge($_GET,['p'=>$page-1]))?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-chevron-left"></i></a>
    <?php endif; ?>
    <?php for($i=max(1,$page-3);$i<=min($last_page,$page+3);$i++): ?>
    <a href="?<?=http_build_query(array_merge($_GET,['p'=>$i]))?>"
       class="btn btn-sm <?=$i===$page?'btn-primary':'btn-secondary'?>"><?=$i?></a>
    <?php endfor; ?>
    <?php if($page<$last_page): ?>
    <a href="?<?=http_build_query(array_merge($_GET,['p'=>$page+1]))?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-chevron-right"></i></a>
    <?php endif; ?>
    <span style="font-size:12px;color:var(--text-dim);align-self:center;margin-left:8px">
      Página <?=$page?> de <?=$last_page?> — <?=number_format($total)?> eventos
    </span>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>

<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
