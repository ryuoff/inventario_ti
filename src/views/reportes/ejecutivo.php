<?php $pageTitle='Reporte Ejecutivo'; $breadcrumb='Reportes / Ejecutivo'; ob_start();
$meses=['','Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
$mesActual = date('F Y');
?>

<?php if(!empty($error_db)): ?>
<div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h1><i class="fa-solid fa-chart-pie" style="color:var(--accent)"></i> Reporte Ejecutivo</h1>
    <p style="color:var(--text-dim)">Resumen general del área de TI — <?=date('d/m/Y')?></p>
  </div>
  <div class="page-actions">
    <a href="index.php?page=reportes" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Reportes</a>
    <button onclick="window.print()" class="btn btn-secondary"><i class="fa-solid fa-print"></i> Imprimir</button>
  </div>
</div>

<!-- KPIs principales -->
<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-bottom:16px">
  <?php
  $kpiData = [
    ['Total equipos',   $kpis['total_equipos']??0,   'fa-computer',        'var(--accent)'],
    ['Activos',         $kpis['activos']??0,          'fa-circle-check',    'var(--green)'],
    ['En reparación',   $kpis['reparacion']??0,       'fa-wrench',          'var(--yellow)'],
    ['Tickets abiertos',$tickets_abiertos??0,         'fa-ticket',          'var(--orange)'],
    ['Críticos/Altos',  $tickets_criticos??0,         'fa-triangle-exclamation','var(--red)'],
    ['Inversión TI',    '$'.number_format(($kpis['inversion_total']??0)/1000,0).'K','fa-peso-sign','var(--purple)'],
  ];
  foreach($kpiData as [$lbl,$val,$icon,$color]):
  ?>
  <div class="card" style="border-top:3px solid <?=$color?>">
    <div style="padding:16px;text-align:center">
      <i class="fa-solid <?=$icon?>" style="color:<?=$color?>;font-size:20px;margin-bottom:8px;display:block"></i>
      <div style="font-size:24px;font-weight:700"><?=$val?></div>
      <div style="font-size:11px;color:var(--text-dim);margin-top:2px"><?=$lbl?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Alertas activas -->
<?php if(($garantias_vencer??0)>0 || ($licencias_alerta??0)>0 || ($consumibles_bajo??0)>0 || ($tickets_criticos??0)>0): ?>
<div class="card" style="margin-bottom:16px;border-left:4px solid var(--red)">
  <div class="card-header"><span class="card-title"><i class="fa-solid fa-triangle-exclamation" style="color:var(--red)"></i> Alertas que requieren atención</span></div>
  <div style="padding:16px;display:flex;flex-wrap:wrap;gap:12px">
    <?php if($tickets_criticos??0): ?>
    <a href="index.php?page=tickets" style="text-decoration:none">
      <div style="background:rgba(248,81,73,.1);border:1px solid var(--red);border-radius:8px;padding:12px 16px;display:flex;align-items:center;gap:10px">
        <i class="fa-solid fa-ticket" style="color:var(--red);font-size:20px"></i>
        <div><div style="font-size:18px;font-weight:700;color:var(--red)"><?=$tickets_criticos?></div><div style="font-size:12px;color:var(--text-dim)">Tickets críticos/altos</div></div>
      </div>
    </a>
    <?php endif; ?>
    <?php if($garantias_vencer??0): ?>
    <div style="background:rgba(240,165,0,.1);border:1px solid var(--yellow);border-radius:8px;padding:12px 16px;display:flex;align-items:center;gap:10px">
      <i class="fa-solid fa-shield-halved" style="color:var(--yellow);font-size:20px"></i>
      <div><div style="font-size:18px;font-weight:700;color:var(--yellow)"><?=$garantias_vencer?></div><div style="font-size:12px;color:var(--text-dim)">Garantías por vencer (30d)</div></div>
    </div>
    <?php endif; ?>
    <?php if($licencias_alerta??0): ?>
    <div style="background:rgba(171,125,248,.1);border:1px solid var(--purple);border-radius:8px;padding:12px 16px;display:flex;align-items:center;gap:10px">
      <i class="fa-solid fa-key" style="color:var(--purple);font-size:20px"></i>
      <div><div style="font-size:18px;font-weight:700;color:var(--purple)"><?=$licencias_alerta?></div><div style="font-size:12px;color:var(--text-dim)">Licencias en alerta</div></div>
    </div>
    <?php endif; ?>
    <?php if($consumibles_bajo??0): ?>
    <div style="background:rgba(0,212,255,.1);border:1px solid var(--accent);border-radius:8px;padding:12px 16px;display:flex;align-items:center;gap:10px">
      <i class="fa-solid fa-boxes-stacked" style="color:var(--accent);font-size:20px"></i>
      <div><div style="font-size:18px;font-weight:700;color:var(--accent)"><?=$consumibles_bajo?></div><div style="font-size:12px;color:var(--text-dim)">Consumibles bajo stock</div></div>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">

  <!-- Equipos por tipo -->
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-computer"></i> Equipos por tipo</span></div>
    <div class="card-body">
    <?php foreach($por_tipo??[] as $t):
      $pct = $kpis['total_equipos']>0 ? round($t['total']/$kpis['total_equipos']*100) : 0;
    ?>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
      <span style="font-size:12px;min-width:120px"><?=htmlspecialchars($t['nombre'])?></span>
      <div style="flex:1;background:var(--bg-3);border-radius:4px;height:8px;overflow:hidden">
        <div style="width:<?=$pct?>%;height:100%;background:var(--accent);border-radius:4px"></div>
      </div>
      <span style="font-size:12px;font-weight:600;min-width:28px;text-align:right"><?=$t['total']?></span>
    </div>
    <?php endforeach; ?>
    </div>
  </div>

  <!-- Equipos por área -->
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-building"></i> Equipos por área</span></div>
    <div class="card-body">
    <?php foreach($por_area??[] as $a):
      $pct = $kpis['total_equipos']>0 ? round($a['total']/$kpis['total_equipos']*100) : 0;
    ?>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
      <span style="font-size:12px;min-width:120px"><?=htmlspecialchars($a['nombre'])?></span>
      <div style="flex:1;background:var(--bg-3);border-radius:4px;height:8px;overflow:hidden">
        <div style="width:<?=$pct?>%;height:100%;background:var(--green);border-radius:4px"></div>
      </div>
      <span style="font-size:12px;font-weight:600;min-width:28px;text-align:right"><?=$a['total']?></span>
    </div>
    <?php endforeach; ?>
    </div>
  </div>

</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">

  <!-- Resumen soporte del mes -->
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-headset"></i> Soporte — <?=date('F Y')?></span></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <?php
        $soporteData = [
          ['Tickets abiertos hoy', $tickets_abiertos??0, 'var(--orange)'],
          ['Creados este mes',     $tickets_mes??0,      'var(--accent)'],
          ['Resueltos este mes',   $resueltos_mes??0,    'var(--green)'],
          ['Mantenimientos mes',   $mantenimientos_mes??0,'var(--yellow)'],
        ];
        foreach($soporteData as [$l,$v,$c]):
        ?>
        <div style="background:var(--bg-3);border-radius:8px;padding:14px;text-align:center;border-top:2px solid <?=$c?>">
          <div style="font-size:28px;font-weight:700;color:<?=$c?>"><?=$v?></div>
          <div style="font-size:11px;color:var(--text-dim);margin-top:4px"><?=$l?></div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php if(!empty($tkt_prioridad)): ?>
      <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border)">
        <div style="font-size:11px;color:var(--text-dim);margin-bottom:8px">Tickets abiertos por prioridad</div>
        <?php
        $pCls=['Crítica'=>'var(--red)','Alta'=>'var(--orange)','Media'=>'var(--yellow)','Baja'=>'var(--text-dim)'];
        foreach($tkt_prioridad as $tp): ?>
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
          <span style="color:<?=$pCls[$tp['prioridad']]??'var(--text)'?>"><?=$tp['prioridad']?></span>
          <span style="font-weight:600"><?=$tp['total']?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Mantenimientos programados -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="fa-solid fa-calendar-check"></i> Prog. Anual — <?=date('Y')?></span>
      <span style="font-size:12px;color:var(--text-dim)">Costo mant. año: <strong>$<?=number_format($costo_mant_anio??0,0)?></strong></span>
    </div>
    <div class="card-body">
      <?php if(empty($prog_anual)): ?>
      <div class="empty-state" style="padding:20px"><i class="fa-solid fa-calendar-xmark"></i><br>Sin programas configurados</div>
      <?php else: foreach($prog_anual as $p):
        $avance = ($p['total_ejec']>0) ? round($p['completados']/$p['total_ejec']*100) : 0;
      ?>
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
          <span style="font-size:12px;font-weight:500"><?=htmlspecialchars(mb_substr($p['nombre'],0,40))?></span>
          <span style="font-size:11px;color:<?=$avance>=100?'var(--green)':'var(--text-dim)'?>"><?=$avance?>%</span>
        </div>
        <div style="background:var(--bg-3);border-radius:4px;height:6px;overflow:hidden">
          <div style="width:<?=$avance?>%;height:100%;background:<?=$avance>=100?'var(--green)':'var(--accent)'?>;border-radius:4px;transition:.3s"></div>
        </div>
        <div style="font-size:10px;color:var(--text-dim);margin-top:2px"><?=$p['completados']?>/<?=$p['total_ejec']?> · <?=$p['equipos']?> equipos · <?=$p['frecuencia']?></div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>

</div>

<!-- Últimos mantenimientos ejecutados -->
<?php if(!empty($ultimos_mant)): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><i class="fa-solid fa-screwdriver-wrench"></i> Últimos mantenimientos ejecutados</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Folio</th><th>Equipo</th><th>Tipo</th><th>Fecha</th><th>Técnico</th><th>Estatus</th><th>Costo</th></tr></thead>
    <tbody>
    <?php foreach($ultimos_mant as $m):
      $sCls=['Completado'=>'badge-green','En Proceso'=>'badge-yellow','Pendiente'=>'badge-gray','Cancelado'=>'badge-gray'];
      $tCls=['Preventivo'=>'badge-green','Correctivo'=>'badge-red','Actualización'=>'badge-blue','Limpieza'=>'badge-yellow','Predictivo'=>'badge-blue'];
    ?>
    <tr>
      <td><span class="chip text-mono" style="font-size:11px"><?=htmlspecialchars($m['folio'])?></span></td>
      <td style="font-size:13px"><?=htmlspecialchars($m['equipo'])?></td>
      <td><span class="badge <?=$tCls[$m['tipo']]??'badge-gray'?>" style="font-size:10px"><?=$m['tipo']?></span></td>
      <td class="text-mono text-muted" style="font-size:12px"><?=$m['fecha_inicio']?></td>
      <td style="font-size:12px"><?=htmlspecialchars($m['tecnico']??'—')?></td>
      <td><span class="badge <?=$sCls[$m['estatus']]??'badge-gray'?>" style="font-size:10px"><?=$m['estatus']?></span></td>
      <td style="font-size:12px">$<?=number_format($m['costo'],0)?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>

<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
