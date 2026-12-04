<?php
$pageTitle  = 'Dashboard';
$breadcrumb = 'Dashboard';

// Fecha en español sin setlocale (más portable)
$diasES  = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
$mesesES = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$fechaHoy = $diasES[date('w')] . ' ' . date('d') . ' de ' . $mesesES[(int)date('n')] . ' ' . date('Y');

ob_start();
?>

<div class="page-header">
    <div>
        <h1><i class="fa-solid fa-gauge-high" style="color:var(--accent);font-size:19px;margin-right:8px"></i>Dashboard</h1>
        <p>Resumen general del inventario TI &mdash; <?= $fechaHoy ?></p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=reportes" class="btn btn-secondary">
            <i class="fa-solid fa-chart-bar"></i> Reporte ejecutivo
        </a>
        <?php if(Auth::hasRole([ROL_ADMIN])): ?>
        <a href="index.php?page=equipos&action=create" class="btn btn-primary btn-new">
            <i class="fa-solid fa-plus"></i> Nuevo activo
        </a>
        <?php endif; ?>
    </div>
</div>

<?php if(!empty($error_db)): ?>
<div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error_db) ?></div>
<?php endif; ?>

<!-- KPIs — los valores se ponen directamente en el HTML, JS anima desde 0 -->
<?php
$totalEq    = (int)($kpis['total']      ?? 0);
$totalAct   = (int)($kpis['activos']    ?? 0);
$totalRep   = (int)($kpis['reparacion'] ?? 0);
$totalDisp  = (int)($kpis['disponibles']?? 0);
$inversionK = (int)(($kpis['inversion'] ?? 0) / 1000);
$tktsCrit   = (int)($tickets_criticos   ?? 0);
?>
<div class="kpi-grid">
    <div class="kpi-card" style="--kpi-color:var(--accent)">
        <div class="kpi-icon"><i class="fa-solid fa-computer"></i></div>
        <div class="kpi-value" data-target="<?= $totalEq ?>"><?= $totalEq ?></div>
        <div class="kpi-label">Total Equipos</div>
    </div>
    <div class="kpi-card" style="--kpi-color:var(--green)">
        <div class="kpi-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div class="kpi-value" data-target="<?= $totalAct ?>"><?= $totalAct ?></div>
        <div class="kpi-label">Activos</div>
    </div>
    <div class="kpi-card" style="--kpi-color:var(--yellow)">
        <div class="kpi-icon"><i class="fa-solid fa-wrench"></i></div>
        <div class="kpi-value" data-target="<?= $totalRep ?>"><?= $totalRep ?></div>
        <div class="kpi-label">En Reparación</div>
    </div>
    <div class="kpi-card" style="--kpi-color:var(--purple)">
        <div class="kpi-icon"><i class="fa-solid fa-box"></i></div>
        <div class="kpi-value" data-target="<?= $totalDisp ?>"><?= $totalDisp ?></div>
        <div class="kpi-label">Disponibles</div>
    </div>
    <div class="kpi-card" style="--kpi-color:var(--orange)">
        <div class="kpi-icon"><i class="fa-solid fa-peso-sign"></i></div>
        <div class="kpi-value" data-target="<?= $inversionK ?>" data-prefix="$" data-suffix="K"><?= '$'.number_format($inversionK).'K' ?></div>
        <div class="kpi-label">Inversión Total</div>
    </div>
    <div class="kpi-card" style="--kpi-color:var(--red)">
        <div class="kpi-icon"><i class="fa-solid fa-ticket"></i></div>
        <div class="kpi-value" data-target="<?= $tktsCrit ?>"><?= $tktsCrit ?></div>
        <div class="kpi-label">Tickets Críticos/Altos</div>
    </div>
</div>

<div class="dash-grid">

    <!-- Tickets alta prioridad -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-ticket"></i> Tickets — Alta Prioridad</span>
            <a href="index.php?page=tickets" class="btn btn-sm btn-secondary">Ver todos <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <?php if (empty($tickets_alerta)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-circle-check" style="color:var(--green)"></i>
                Sin tickets críticos pendientes
                <p>El equipo está al día</p>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Folio</th><th>Título</th><th>Prioridad</th><th>SLA</th></tr></thead>
                <tbody>
                <?php foreach ($tickets_alerta as $t):
                    $cls     = ['Crítica'=>'badge-red','Alta'=>'badge-orange','Media'=>'badge-yellow','Baja'=>'badge-gray'];
                    $horas   = (int)($t['horas_abierto'] ?? 0);
                    $slaH    = (int)($t['sla_horas'] ?? 4);
                    $vencido = $horas > $slaH;
                    $pct     = $slaH > 0 ? min(100, round($horas / $slaH * 100)) : 0;
                    $href    = "index.php?page=tickets&action=show&id={$t['id_ticket']}";
                    $barColor= $vencido ? 'var(--red)' : ($pct >= 75 ? 'var(--yellow)' : 'var(--green)');
                ?>
                <tr class="<?= $vencido ? 'row-alert' : '' ?>" data-href="<?= $href ?>" style="cursor:pointer">
                    <td><span class="chip"><?= htmlspecialchars($t['folio']) ?></span></td>
                    <td style="max-width:200px;font-weight:500">
                        <a href="<?= $href ?>" style="color:var(--text)"><?= htmlspecialchars(mb_substr($t['titulo'],0,40)) ?></a>
                    </td>
                    <td><span class="badge <?= $cls[$t['prioridad']] ?? 'badge-gray' ?>"><?= $t['prioridad'] ?></span></td>
                    <td style="min-width:100px">
                        <div style="background:var(--bg-3);border-radius:3px;height:4px;margin-bottom:4px">
                            <div style="width:<?= $pct ?>%;height:100%;background:<?= $barColor ?>;border-radius:3px;transition:width .5s ease"></div>
                        </div>
                        <span style="font-size:10px;color:<?= $vencido ? 'var(--red)' : 'var(--text-dim)' ?>">
                            <?= $vencido ? '+'.(($horas-$slaH)).'h vencido' : $horas.'h / '.$slaH.'h SLA' ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Garantías por vencer -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-shield-halved"></i> Garantías por Vencer</span>
            <a href="index.php?page=reportes" class="btn btn-sm btn-secondary">Reporte <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <?php if (empty($garantias)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-shield-check" style="color:var(--green)"></i>
                Sin garantías próximas a vencer
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Activo</th><th>Equipo</th><th>Vence</th><th>Días</th></tr></thead>
                <tbody>
                <?php foreach ($garantias as $g):
                    $d = (int)($g['dias'] ?? 0);
                ?>
                <tr class="<?= $d <= 7 ? 'row-alert' : 'row-warn' ?>"
                    data-href="index.php?page=equipos&action=show&id=<?= $g['id_activo'] ?>" style="cursor:pointer">
                    <td><span class="chip"><?= htmlspecialchars($g['id_activo']) ?></span></td>
                    <td><?= htmlspecialchars($g['equipo'] ?? '') ?></td>
                    <td class="text-mono" style="font-size:11px"><?= $g['garantia_hasta'] ?></td>
                    <td><span class="badge <?= $d <= 7 ? 'badge-red' : 'badge-yellow' ?>"><?= $d ?>d</span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Licencias en alerta -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-key"></i> Licencias en Alerta</span>
            <a href="index.php?page=licencias" class="btn btn-sm btn-secondary">Ver todas</a>
        </div>
        <?php if (empty($licencias_alerta)): ?>
            <div class="empty-state"><i class="fa-solid fa-key"></i> Sin alertas de licencias</div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Software</th><th>Uso</th><th>Disponibles</th><th>Vence</th></tr></thead>
                <tbody>
                <?php foreach ($licencias_alerta as $l):
                    $usada   = (int)($l['cantidad_usada']  ?? 0);
                    $total_l = (int)($l['cantidad_total']  ?? 0);
                    $avail   = $total_l - $usada;
                    $pctUso  = $total_l > 0 ? min(100, round($usada / $total_l * 100)) : 0;
                    $agotada = $usada >= $total_l && $total_l > 0;
                    $barCol  = $agotada ? 'var(--red)' : ($pctUso >= 75 ? 'var(--yellow)' : 'var(--green)');
                ?>
                <tr data-href="index.php?page=licencias" style="cursor:pointer">
                    <td style="font-weight:500"><?= htmlspecialchars($l['software'] ?? '') ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="flex:1;background:var(--bg-3);border-radius:3px;height:4px;min-width:40px">
                                <div style="width:<?= $pctUso ?>%;height:100%;background:<?= $barCol ?>;border-radius:3px"></div>
                            </div>
                            <span class="badge <?= $agotada ? 'badge-red' : 'badge-yellow' ?>"><?= $usada ?>/<?= $total_l ?></span>
                        </div>
                    </td>
                    <td><span style="color:<?= $avail <= 0 ? 'var(--red)' : 'var(--text-muted)' ?>"><?= $avail ?></span></td>
                    <td class="text-mono text-muted" style="font-size:11px"><?= $l['fecha_vencimiento'] ?? '—' ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Consumibles bajo stock -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-boxes-stacked"></i> Consumibles Bajo Stock</span>
            <a href="index.php?page=consumibles" class="btn btn-sm btn-secondary">Ver todos</a>
        </div>
        <?php if (empty($consumibles_bajo)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-boxes-stacked" style="color:var(--green)"></i>
                Stock en niveles correctos
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Consumible</th><th>Stock</th><th>Mínimo</th><th>Estado</th></tr></thead>
                <tbody>
                <?php foreach ($consumibles_bajo as $c): ?>
                <tr class="row-warn" data-href="index.php?page=consumibles" style="cursor:pointer">
                    <td><?= htmlspecialchars($c['nombre']) ?></td>
                    <td><span class="badge <?= $c['stock_actual'] == 0 ? 'badge-red' : 'badge-yellow' ?>"><?= $c['stock_actual'] ?></span></td>
                    <td class="text-muted"><?= $c['stock_minimo'] ?></td>
                    <td><span class="badge <?= $c['stock_actual'] == 0 ? 'badge-red' : 'badge-yellow' ?>"><?= $c['stock_actual'] == 0 ? 'Sin stock' : 'Bajo mínimo' ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

</div>

<script>
// Animación de conteo en KPIs — lee data-target, anima desde 0 al valor real
document.querySelectorAll('.kpi-value[data-target]').forEach(function(el) {
    var target = parseInt(el.dataset.target, 10);
    if (!target || target === 0) return;
    var prefix = el.dataset.prefix || '';
    var suffix = el.dataset.suffix || '';
    var start  = null;
    var duration = 700;
    el.textContent = prefix + '0' + suffix;
    function step(ts) {
        if (!start) start = ts;
        var progress = Math.min((ts - start) / duration, 1);
        var eased    = 1 - Math.pow(1 - progress, 3);
        el.textContent = prefix + Math.floor(eased * target).toLocaleString('es') + suffix;
        if (progress < 1) requestAnimationFrame(step);
        else el.textContent = prefix + target.toLocaleString('es') + suffix;
    }
    requestAnimationFrame(step);
});

// Filas clickeables
document.querySelectorAll('tr[data-href]').forEach(function(tr) {
    tr.addEventListener('click', function(e) {
        if (e.target.closest('a,button')) return;
        window.location.href = tr.dataset.href;
    });
});
</script>

<?php
$content = ob_get_clean();
require SRC_PATH . '/views/layouts/main.php';
