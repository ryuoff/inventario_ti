<?php
$pageTitle  = $titulo ?? 'Reporte';
$breadcrumb = 'Reportes / ' . $pageTitle;
ob_start();
$tipoExp = $_GET['tipo'] ?? basename(str_replace('&action=','-',$_SERVER['QUERY_STRING']));
?>

<div class="page-header">
    <div><h1><?= htmlspecialchars($titulo ?? 'Reporte') ?></h1>
    <p><?= count($datos) ?> registros encontrados</p></div>
    <div class="page-actions">
        <button class="btn btn-secondary" data-export-table="#reportTable">
            <i class="fa-solid fa-file-csv"></i> Exportar CSV
        </button>
        <a href="<?= BASE_URL ?>?page=reportes" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
</div>

<div class="card">
    <div class="filter-bar">
        <input type="text" id="localSearch" placeholder="🔍 Buscar en resultados...">
    </div>
    <?php if (empty($datos)): ?>
        <div class="empty-state"><i class="fa-solid fa-inbox"></i> Sin datos para mostrar</div>
    <?php else: ?>
    <div class="table-wrap" data-searchable>
        <table id="reportTable">
            <thead>
                <tr>
                <?php foreach (array_keys($datos[0]) as $col): ?>
                    <th><?= htmlspecialchars(ucwords(str_replace('_',' ',$col))) ?></th>
                <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($datos as $row): ?>
                <tr>
                <?php foreach ($row as $val): ?>
                    <td><?= htmlspecialchars($val ?? '—') ?></td>
                <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require SRC_PATH . '/views/layouts/main.php';
