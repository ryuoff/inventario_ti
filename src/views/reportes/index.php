<?php
// views/reportes/index.php
$pageTitle  = 'Reportes';
$breadcrumb = 'Reportes';
ob_start();
?>

<div class="page-header">
    <div><h1>Reportes</h1><p>Exporta y consulta información del inventario</p></div>
</div>

<div class="kpi-grid">
<?php
$reportes = [
    ['icon'=>'fa-computer',      'title'=>'Inventario Completo',        'desc'=>'Todos los equipos con sus atributos',          'link'=>'reportes&action=inventario',  'color'=>'var(--accent)'],
    ['icon'=>'fa-shield-halved', 'title'=>'Garantías por Vencer',       'desc'=>'Equipos con garantía en los próximos 90 días', 'link'=>'reportes&action=garantias',   'color'=>'var(--yellow)'],
    ['icon'=>'fa-key',           'title'=>'Licencias en Alerta',        'desc'=>'Licencias vencidas o agotadas',                'link'=>'reportes&action=licencias',   'color'=>'var(--red)'],
    ['icon'=>'fa-ticket',        'title'=>'Tickets por Período',        'desc'=>'Historial de tickets filtrado por fechas',     'link'=>'reportes&action=tickets',     'color'=>'var(--purple)'],
    ['icon'=>'fa-boxes-stacked', 'title'=>'Consumibles Bajo Stock',     'desc'=>'Consumibles que requieren reposición',         'link'=>'reportes&action=consumibles', 'color'=>'var(--orange)'],
    ['icon'=>'fa-chart-bar',     'title'=>'Resumen Ejecutivo',          'desc'=>'KPIs y resumen general para dirección',        'link'=>'reportes&action=ejecutivo',   'color'=>'var(--green)'],
];
foreach ($reportes as $r): ?>
<div class="kpi-card" style="--kpi-color:<?= $r['color'] ?>; cursor:pointer" onclick="window.location='<?= BASE_URL ?>?page=<?= $r['link'] ?>'">
    <div class="kpi-icon"><i class="fa-solid <?= $r['icon'] ?>"></i></div>
    <div style="font-size:13px; font-weight:600; margin-bottom:4px"><?= $r['title'] ?></div>
    <div class="kpi-label" style="text-transform:none; font-size:11px"><?= $r['desc'] ?></div>
</div>
<?php endforeach; ?>
</div>

<?php
$content = ob_get_clean();
require SRC_PATH . '/views/layouts/main.php';
