<?php $pageTitle='Tickets'; $breadcrumb='Tickets'; ob_start();
$pCls=['Crítica'=>'badge-red','Alta'=>'badge-orange','Media'=>'badge-yellow','Baja'=>'badge-gray'];
$sCls=['Nuevo'=>'badge-blue','Asignado'=>'badge-blue','En Proceso'=>'badge-yellow','Resuelto'=>'badge-green','Cerrado'=>'badge-gray','Cancelado'=>'badge-gray','Pendiente'=>'badge-orange'];
?>

<?php $flash=Auth::getFlash(); if($flash): ?>
<div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px">
  <i class="fa-solid <?=$flash['type']==='success'?'fa-circle-check':'fa-circle-xmark'?>"></i>
  <?=htmlspecialchars($flash['message'])?>
  <button onclick="this.parentElement.remove()" class="alert-close">&times;</button>
</div>
<?php endif; ?>

<div class="page-header">
  <div><h1>Tickets de Soporte</h1><p style="color:var(--text-dim)"><?=$total??0?> tickets registrados</p></div>
  <div class="page-actions">
    <a href="index.php?page=tickets&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo ticket</a>
  </div>
</div>

<!-- Indicadores SLA rápidos -->
<?php
$sla_vencidos  = array_filter($tickets??[], fn($t)=>!in_array($t['estatus'],['Resuelto','Cerrado','Cancelado']) && ($t['horas_abierto']??0)>($t['sla_horas']??99));
$sla_riesgo    = array_filter($tickets??[], fn($t)=>!in_array($t['estatus'],['Resuelto','Cerrado','Cancelado']) && ($t['horas_abierto']??0)>($t['sla_horas']??99)*0.75 && ($t['horas_abierto']??0)<=($t['sla_horas']??99));
$sin_tecnico   = array_filter($tickets??[], fn($t)=>!in_array($t['estatus'],['Resuelto','Cerrado','Cancelado']) && empty($t['tecnico_asignado']));
if(count($sla_vencidos)>0 || count($sla_riesgo)>0 || count($sin_tecnico)>0):
?>
<div style="display:flex;gap:10px;margin-bottom:14px;flex-wrap:wrap">
  <?php if(count($sla_vencidos)>0): ?>
  <div style="background:rgba(248,81,73,.1);border:1px solid var(--red);border-radius:8px;padding:10px 16px;display:flex;align-items:center;gap:10px">
    <i class="fa-solid fa-clock" style="color:var(--red);font-size:18px"></i>
    <div><div style="font-size:16px;font-weight:700;color:var(--red)"><?=count($sla_vencidos)?></div>
    <div style="font-size:11px;color:var(--text-dim)">SLA VENCIDO</div></div>
  </div>
  <?php endif; ?>
  <?php if(count($sla_riesgo)>0): ?>
  <div style="background:rgba(240,165,0,.1);border:1px solid var(--yellow);border-radius:8px;padding:10px 16px;display:flex;align-items:center;gap:10px">
    <i class="fa-solid fa-hourglass-half" style="color:var(--yellow);font-size:18px"></i>
    <div><div style="font-size:16px;font-weight:700;color:var(--yellow)"><?=count($sla_riesgo)?></div>
    <div style="font-size:11px;color:var(--text-dim)">EN RIESGO (&gt;75%)</div></div>
  </div>
  <?php endif; ?>
  <?php if(count($sin_tecnico)>0): ?>
  <div style="background:rgba(139,148,158,.1);border:1px solid var(--border);border-radius:8px;padding:10px 16px;display:flex;align-items:center;gap:10px">
    <i class="fa-solid fa-user-slash" style="color:var(--text-dim);font-size:18px"></i>
    <div><div style="font-size:16px;font-weight:700"><?=count($sin_tecnico)?></div>
    <div style="font-size:11px;color:var(--text-dim)">SIN TÉCNICO</div></div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<div class="card">
  <!-- Filtros -->
  <form method="GET" class="filter-bar">
    <input type="hidden" name="page" value="tickets">
    <input type="text" name="buscar" placeholder="🔍 Folio, título, solicitante..." value="<?=htmlspecialchars($filters['buscar']??'')?>">
    <select name="prioridad">
      <option value="">— Prioridad —</option>
      <?php foreach(['Crítica','Alta','Media','Baja'] as $p): ?>
      <option value="<?=$p?>" <?=($filters['prioridad']??'')===$p?'selected':''?>><?=$p?></option>
      <?php endforeach; ?>
    </select>
    <select name="estatus">
      <option value="">— Estatus —</option>
      <?php foreach(['Nuevo','Asignado','En Proceso','Resuelto','Cerrado','Cancelado'] as $s): ?>
      <option value="<?=$s?>" <?=($filters['estatus']??'')===$s?'selected':''?>><?=$s?></option>
      <?php endforeach; ?>
    </select>
    <select name="sla_filter">
      <option value="">— SLA —</option>
      <option value="vencido" <?=($_GET['sla_filter']??'')==='vencido'?'selected':''?>>SLA Vencido</option>
      <option value="riesgo"  <?=($_GET['sla_filter']??'')==='riesgo' ?'selected':''?>>En riesgo</option>
      <option value="ok"      <?=($_GET['sla_filter']??'')==='ok'     ?'selected':''?>>Dentro de SLA</option>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
    <a href="index.php?page=tickets" class="btn btn-secondary">Limpiar</a>
  </form>

  <div class="table-wrap"><table>
    <thead>
      <tr>
        <th>Folio</th>
        <th>Título</th>
        <th>Prioridad</th>
        <th>Categoría</th>
        <th>Solicitante</th>
        <th>Técnico</th>
        <th>Estatus</th>
        <th style="min-width:130px">SLA</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
    <?php if(empty($tickets)): ?>
    <tr><td colspan="9" class="empty-state" style="padding:40px">
      <i class="fa-solid fa-ticket" style="font-size:32px;display:block;margin-bottom:10px;color:var(--text-dim)"></i>
      Sin tickets que mostrar
    </td></tr>
    <?php else: foreach($tickets as $t):
      $horas     = (int)($t['horas_abierto']??0);
      $minutos   = (int)($t['horas_abierto_min'] ?? $horas * 60);
      $sla_h     = (int)($t['sla_horas']??24);
      $abierto   = !in_array($t['estatus'],['Resuelto','Cerrado','Cancelado']);
      $pct_sla   = $sla_h > 0 ? min(100, round($horas / $sla_h * 100)) : 0;
      $sla_venc  = $abierto && $horas > $sla_h;
      $sla_risk  = $abierto && !$sla_venc && $pct_sla >= 75;
      $bar_color = $sla_venc ? 'var(--red)' : ($sla_risk ? 'var(--yellow)' : 'var(--green)');

      // Tiempo real de resolución (congelado al cierre)
      $t_resolucion = (int)($t['tiempo_resolucion_min'] ?? 0);
      if (!$t_resolucion && !$abierto) $t_resolucion = $minutos;
      $fmt = function($m) {
          if ($m <= 0)   return '—';
          if ($m < 60)   return $m.'min';
          if ($m < 1440) return round($m/60,1).'h';
          return round($m/1440,1).'d';
      };

      // Etiqueta y color SLA
      if (!$abierto) {
          $cumplido  = $sla_h > 0 && $horas <= $sla_h;
          $sla_label = $fmt($t_resolucion);
          $sla_color = $cumplido ? 'var(--green)' : 'var(--red)';
          $sla_icono = $cumplido ? 'fa-check' : 'fa-xmark';
      } elseif ($sla_venc) {
          $exceso    = $horas - $sla_h;
          $sla_label = '+'.($exceso>=24?round($exceso/24).'d':$exceso.'h').' vencido';
          $sla_color = 'var(--red)';
          $sla_icono = 'fa-circle-exclamation';
      } else {
          $resta     = $sla_h - $horas;
          $sla_label = ($resta>=24?round($resta/24).'d':$resta.'h').' restante';
          $sla_color = $sla_risk ? 'var(--yellow)' : 'var(--green)';
          $sla_icono = $sla_risk ? 'fa-hourglass-half' : 'fa-clock';
      }
    ?>
    <tr class="<?=$sla_venc&&$abierto?'row-alert':''?>">
      <td><span class="chip" style="font-size:11px"><?=htmlspecialchars($t['folio'])?></span></td>
      <td style="max-width:240px">
        <a href="index.php?page=tickets&action=show&id=<?=$t['id_ticket']?>" style="color:var(--text);text-decoration:none;font-weight:500">
          <?=htmlspecialchars(mb_substr($t['titulo'],0,50))?>
        </a>
      </td>
      <td><span class="badge <?=$pCls[$t['prioridad']]??'badge-gray'?>" style="font-size:10px"><?=$t['prioridad']?></span></td>
      <td class="text-muted" style="font-size:12px"><?=htmlspecialchars($t['categoria']??'')?></td>
      <td style="font-size:12px"><?=htmlspecialchars($t['solicitante']??'')?></td>
      <td style="font-size:12px">
        <?php if($t['tecnico_asignado']): ?>
        <span><?=htmlspecialchars($t['tecnico_asignado'])?></span>
        <?php else: ?>
        <span style="color:var(--text-dim);font-size:11px"><i class="fa-solid fa-user-slash"></i> Sin asignar</span>
        <?php endif; ?>
      </td>
      <td><span class="badge <?=$sCls[$t['estatus']]??'badge-gray'?>" style="font-size:10px"><?=$t['estatus']?></span></td>
      <td style="min-width:110px">
        <?php if($abierto): ?>
        <div style="margin-bottom:3px">
          <div style="background:var(--bg-3);border-radius:3px;height:4px;overflow:hidden">
            <div style="width:<?=$pct_sla?>%;height:100%;background:<?=$bar_color?>;border-radius:3px;transition:.3s"></div>
          </div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center">
          <span style="font-size:10px;color:<?=$sla_color?>;font-weight:<?=$sla_venc?700:400?>">
            <i class="fa-solid <?=$sla_icono?>" style="font-size:9px"></i> <?=$sla_label?>
          </span>
          <span style="font-size:10px;color:var(--text-dim)"><?=$sla_h?>h</span>
        </div>
        <?php else: ?>
        <div style="display:flex;align-items:center;gap:5px">
          <i class="fa-solid <?=$sla_icono?>" style="font-size:11px;color:<?=$sla_color?>"></i>
          <span style="font-size:11px;color:<?=$sla_color?>;font-weight:500"><?=$sla_label?></span>
          <?php if($sla_h>0): ?>
          <span style="font-size:10px;color:var(--text-dim)">/<?=$sla_h?>h</span>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </td>
      <td>
        <div style="display:flex;gap:5px">
          <a href="index.php?page=tickets&action=show&id=<?=$t['id_ticket']?>" class="btn btn-sm btn-secondary" title="Ver detalle"><i class="fa-solid fa-eye"></i></a>
          <?php if($abierto): ?>
          <a href="index.php?page=tickets&action=show&id=<?=$t['id_ticket']?>" class="btn btn-sm <?=$sla_venc?'btn-danger':'btn-primary'?>" title="Gestionar"><i class="fa-solid fa-wrench"></i></a>
          <?php endif; ?>
        </div>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>

  <?php if(($last_page??1)>1): ?>
  <div class="pagination">
    <?php for($i=1;$i<=$last_page;$i++):
      $q=http_build_query(array_merge($_GET,['p'=>$i]));
    ?>
    <?php if($i===$page): ?><span class="current"><?=$i?></span>
    <?php else: ?><a href="?<?=$q?>"><?=$i?></a><?php endif; ?>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
