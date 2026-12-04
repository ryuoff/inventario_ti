<?php
$pageTitle  = 'Reporte — '.$mant['folio'];
$breadcrumb = 'Mantenimiento / Reporte';
$tipo       = $mant['tipo'] ?? 'Correctivo';

$tipoConfig = [
    'Correctivo'    => ['color'=>'var(--red)',    'icono'=>'fa-triangle-exclamation', 'badge'=>'badge-red'],
    'Actualización' => ['color'=>'var(--accent)',  'icono'=>'fa-arrow-up-right-dots',  'badge'=>'badge-blue'],
    'Limpieza'      => ['color'=>'var(--green)',   'icono'=>'fa-broom',                'badge'=>'badge-green'],
    'Garantía'      => ['color'=>'var(--purple)',  'icono'=>'fa-shield-halved',        'badge'=>'badge-purple'],
    'Predictivo'    => ['color'=>'var(--yellow)',  'icono'=>'fa-chart-line',           'badge'=>'badge-yellow'],
];
$cfg = $tipoConfig[$tipo] ?? $tipoConfig['Correctivo'];

// Parsear secciones del campo descripcion
function parsearSeccion($texto, $etiqueta) {
    if (!$texto) return '';
    $pattern = '/\[' . preg_quote($etiqueta, '/') . '\]\s*(.*?)(?=\n\n\[|$)/s';
    preg_match($pattern, $texto, $m);
    return trim($m[1] ?? '');
}
$desc      = $mant['descripcion'] ?? '';
$diagTxt   = parsearSeccion($desc, 'Diagnóstico');
$causaTxt  = parsearSeccion($desc, 'Causa / Estado previo / Mediciones');
$observTxt = parsearSeccion($desc, 'Observaciones');

// Separar descripción original (antes del primer [tag])
$descOriginal = trim(preg_replace('/\n\n\[.*$/s', '', $desc));

ob_start();
?>

<div class="page-header">
    <div>
        <h1>
            <i class="fa-solid fa-file-lines" style="color:var(--green);font-size:19px;margin-right:8px"></i>
            Reporte de Cierre
        </h1>
        <div style="display:flex;align-items:center;gap:10px;margin-top:6px;flex-wrap:wrap">
            <span class="chip"><?= htmlspecialchars($mant['folio']) ?></span>
            <span class="badge <?= $cfg['badge'] ?>">
                <i class="fa-solid <?= $cfg['icono'] ?>" style="font-size:9px"></i> <?= $tipo ?>
            </span>
            <span class="badge badge-green"><i class="fa-solid fa-circle-check" style="font-size:9px"></i> Completado</span>
            <span class="text-muted" style="font-size:13px">
                <?= htmlspecialchars(($mant['marca']??'').' '.($mant['modelo']??'')) ?>
                <span class="chip" style="margin-left:4px"><?= $mant['id_activo'] ?></span>
            </span>
        </div>
    </div>
    <div class="d-flex gap-8">
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fa-solid fa-print"></i> Imprimir
        </button>
        <a href="index.php?page=mantenimiento" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<!-- Datos generales -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:10px;margin-bottom:20px">
    <?php
    $dias_dur = '';
    if ($mant['fecha_inicio'] && $mant['fecha_fin']) {
        $d = (int)(new DateTime($mant['fecha_inicio']))->diff(new DateTime($mant['fecha_fin']))->format('%r%a');
        $dias_dur = $d === 0 ? 'Mismo día' : abs($d).'d de duración';
    }
    $items = [
        ['fa-tag',           'Tipo',           $tipo],
        ['fa-user-gear',     'Técnico',         $mant['tecnico'] ?? '—'],
        ['fa-calendar',      'F. Programada',   $mant['fecha_inicio'] ?? '—'],
        ['fa-calendar-check','F. Finalización',  $mant['fecha_fin'] ?? '—'],
        ['fa-clock',         'Duración',         $dias_dur ?: '—'],
        ['fa-peso-sign',     'Costo',            $mant['costo']>0 ? '$'.number_format($mant['costo'],2) : 'Sin costo'],
        ['fa-ticket',        'Ticket relacionado', $mant['numero_orden_servicio'] ?? '—'],
        ['fa-calendar-plus', 'Próx. mantenim.',  $mant['proximo_mant'] ?? '—'],
    ];
    foreach($items as [$ico, $lbl, $val]): ?>
    <div style="background:var(--bg-2);border:1px solid var(--border);border-radius:var(--radius-lg);padding:12px 14px">
        <div style="font-size:10px;color:var(--text-dim);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px">
            <i class="fa-solid <?= $ico ?>" style="color:<?= $cfg['color'] ?>;margin-right:4px"></i><?= $lbl ?>
        </div>
        <div style="font-size:13px;font-weight:500;color:var(--text)"><?= htmlspecialchars($val) ?></div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Motivo original -->
<?php if($descOriginal): ?>
<div class="card" style="margin-bottom:16px">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-align-left"></i> Motivo del servicio</span>
    </div>
    <div class="card-body">
        <p style="font-size:13px;line-height:1.7;white-space:pre-wrap;color:var(--text-muted)"><?= htmlspecialchars($descOriginal) ?></p>
    </div>
</div>
<?php endif; ?>

<!-- Secciones del reporte según tipo -->
<div class="card" style="border-top:3px solid <?= $cfg['color'] ?>">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid <?= $cfg['icono'] ?>" style="color:<?= $cfg['color'] ?>"></i>
            Informe técnico — <?= $tipo ?>
        </span>
    </div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:20px">

        <!-- Diagnóstico / Estado previo / Mediciones -->
        <?php if($diagTxt): ?>
        <?php
        $diagLabel = match($tipo) {
            'Actualización' => 'Estado previo — Especificaciones antes de la mejora',
            'Limpieza'      => 'Estado estético inicial',
            'Garantía'      => 'Diagnóstico — Descripción del defecto',
            'Predictivo'    => 'Mediciones técnicas',
            default         => 'Diagnóstico — Falla encontrada',
        };
        ?>
        <div>
            <div style="font-size:11px;font-weight:600;color:var(--text-muted);text-transform:uppercase;
                        letter-spacing:.06em;margin-bottom:8px;display:flex;align-items:center;gap:6px">
                <i class="fa-solid fa-magnifying-glass" style="color:<?= $cfg['color'] ?>"></i>
                <?= $diagLabel ?>
            </div>
            <div style="background:var(--bg-3);border-radius:var(--radius);padding:14px 16px;
                        border-left:3px solid <?= $cfg['color'] ?>;font-size:13px;
                        line-height:1.7;white-space:pre-wrap;color:var(--text)"><?= htmlspecialchars($diagTxt) ?></div>
        </div>
        <?php endif; ?>

        <!-- Causa raíz / Pruebas compat / Resultado -->
        <?php if($causaTxt): ?>
        <?php
        $causaLabel = match($tipo) {
            'Actualización' => 'Pruebas de compatibilidad',
            'Limpieza'      => 'Resultado posterior — Temperaturas tras el servicio',
            'Garantía'      => 'Verificación de sellos y cumplimiento de términos',
            'Predictivo'    => 'Tendencia — Comparativa con medición anterior',
            default         => 'Causa raíz',
        };
        $causaIco = match($tipo) {
            'Actualización' => 'fa-vial',
            'Limpieza'      => 'fa-temperature-half',
            'Garantía'      => 'fa-seal',
            'Predictivo'    => 'fa-arrow-trend-up',
            default         => 'fa-circle-exclamation',
        };
        ?>
        <div>
            <div style="font-size:11px;font-weight:600;color:var(--text-muted);text-transform:uppercase;
                        letter-spacing:.06em;margin-bottom:8px;display:flex;align-items:center;gap:6px">
                <i class="fa-solid <?= $causaIco ?>" style="color:var(--orange)"></i>
                <?= $causaLabel ?>
            </div>
            <div style="background:var(--bg-3);border-radius:var(--radius);padding:14px 16px;
                        border-left:3px solid var(--orange);font-size:13px;
                        line-height:1.7;white-space:pre-wrap;color:var(--text)"><?= htmlspecialchars($causaTxt) ?></div>
        </div>
        <?php endif; ?>

        <!-- Acciones realizadas -->
        <?php if(!empty($mant['acciones_realizadas'])): ?>
        <?php
        $accionLabel = match($tipo) {
            'Actualización' => 'Cambios implementados',
            'Limpieza'      => 'Métodos y productos utilizados',
            'Garantía'      => 'Cumplimiento de términos y resolución',
            'Predictivo'    => 'Acciones preventivas realizadas',
            default         => 'Acción correctiva realizada',
        };
        ?>
        <div>
            <div style="font-size:11px;font-weight:600;color:var(--text-muted);text-transform:uppercase;
                        letter-spacing:.06em;margin-bottom:8px;display:flex;align-items:center;gap:6px">
                <i class="fa-solid fa-screwdriver-wrench" style="color:var(--green)"></i>
                <?= $accionLabel ?>
            </div>
            <div style="background:var(--bg-3);border-radius:var(--radius);padding:14px 16px;
                        border-left:3px solid var(--green);font-size:13px;
                        line-height:1.7;white-space:pre-wrap;color:var(--text)"><?= htmlspecialchars($mant['acciones_realizadas']) ?></div>
        </div>
        <?php endif; ?>

        <!-- Refacciones -->
        <?php if(!empty($mant['refacciones_usadas'])): ?>
        <div>
            <div style="font-size:11px;font-weight:600;color:var(--text-muted);text-transform:uppercase;
                        letter-spacing:.06em;margin-bottom:8px;display:flex;align-items:center;gap:6px">
                <i class="fa-solid fa-boxes-stacked" style="color:var(--accent)"></i>
                <?= $tipo === 'Garantía' ? 'Resolución obtenida' : 'Refacciones / materiales utilizados' ?>
            </div>
            <div style="background:var(--bg-3);border-radius:var(--radius);padding:14px 16px;
                        border-left:3px solid var(--accent);font-size:13px;
                        line-height:1.7;white-space:pre-wrap;color:var(--text)"><?= htmlspecialchars($mant['refacciones_usadas']) ?></div>
        </div>
        <?php endif; ?>

        <!-- Observaciones -->
        <?php if($observTxt): ?>
        <div>
            <div style="font-size:11px;font-weight:600;color:var(--text-muted);text-transform:uppercase;
                        letter-spacing:.06em;margin-bottom:8px;display:flex;align-items:center;gap:6px">
                <i class="fa-solid fa-lightbulb" style="color:var(--yellow)"></i>
                Observaciones y recomendaciones
            </div>
            <div style="background:var(--bg-3);border-radius:var(--radius);padding:14px 16px;
                        border-left:3px solid var(--yellow);font-size:13px;
                        line-height:1.7;white-space:pre-wrap;color:var(--text)"><?= htmlspecialchars($observTxt) ?></div>
        </div>
        <?php endif; ?>

        <?php if(!$diagTxt && !$causaTxt && empty($mant['acciones_realizadas']) && empty($mant['refacciones_usadas'])): ?>
        <div class="empty-state" style="padding:30px">
            <i class="fa-solid fa-file-circle-xmark"></i>
            No se registró detalle en el reporte de cierre
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- Galería de evidencias -->
<?php
$evidencias = [];
try {
    $dbEv   = Database::connect();
    $stmtEv = $dbEv->prepare("SELECT * FROM mant_evidencias WHERE id_mantenimiento = ? ORDER BY FIELD(momento,'Antes','Durante','Después','General'), creado_en");
    $stmtEv->execute([$mant['id_mantenimiento']]);
    $evidencias = $stmtEv->fetchAll();
} catch(Exception $e) { $evidencias = []; }
?>
<?php if(!empty($evidencias)): ?>
<div class="card" style="margin-bottom:16px">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-images" style="color:var(--accent)"></i>
            Evidencia fotográfica
            <span style="font-size:11px;font-weight:400;color:var(--text-dim);margin-left:6px"><?= count($evidencias) ?> foto(s)</span>
        </span>
    </div>
    <div class="card-body">
        <?php
        $grupos = [];
        foreach($evidencias as $ev) $grupos[$ev['momento']][] = $ev;
        $momColor = ['Antes'=>'var(--red)','Durante'=>'var(--yellow)','Después'=>'var(--green)','General'=>'var(--text-dim)'];
        foreach($grupos as $momento => $fotos):
        ?>
        <div style="margin-bottom:16px">
            <div style="font-size:11px;font-weight:600;color:<?= $momColor[$momento]??'var(--text-dim)' ?>;
                        text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">
                <i class="fa-solid fa-circle-dot" style="font-size:9px;margin-right:5px"></i><?= $momento ?>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:10px">
                <?php foreach($fotos as $f): ?>
                <div style="border-radius:8px;overflow:hidden;border:1px solid var(--border);background:var(--bg-3)">
                    <a href="<?= BASE_URL ?>/<?= htmlspecialchars($f['ruta']) ?>" target="_blank">
                        <img src="<?= BASE_URL ?>/<?= htmlspecialchars($f['ruta']) ?>"
                             style="width:100%;height:130px;object-fit:cover;display:block;transition:opacity .2s"
                             onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'"
                             alt="<?= htmlspecialchars($f['nombre_original']) ?>">
                    </a>
                    <div style="padding:6px 8px">
                        <div style="font-size:10px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            <?= htmlspecialchars($f['nombre_original']) ?>
                        </div>
                        <div style="font-size:10px;color:var(--text-dim);margin-top:2px"><?= $f['tamano_kb'] ?>KB</div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Firma técnica -->
<div class="card">
    <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div style="display:flex;align-items:center;gap:12px">
            <div style="width:40px;height:40px;border-radius:50%;
                        background:linear-gradient(135deg,var(--purple),var(--accent-dim));
                        display:flex;align-items:center;justify-content:center;
                        font-weight:700;color:#fff;font-size:16px">
                <?= strtoupper(substr($mant['tecnico']??'T', 0, 1)) ?>
            </div>
            <div>
                <div style="font-size:13px;font-weight:600"><?= htmlspecialchars($mant['tecnico'] ?? 'Técnico') ?></div>
                <div style="font-size:11px;color:var(--text-muted)">
                    Completado el <?= $mant['fecha_fin'] ?? '—' ?>
                    <?php if($mant['proveedor_servicio']): ?>
                    &mdash; <?= htmlspecialchars($mant['proveedor_servicio']) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <span class="badge badge-green" style="font-size:12px;padding:6px 14px">
            <i class="fa-solid fa-circle-check"></i> Servicio completado
        </span>
    </div>
</div>

<style>
@media print {
    .sidebar, .topbar, .page-actions, .btn, .breadcrumb { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .card { border: 1px solid #ccc !important; break-inside: avoid; }
    body { background: #fff !important; color: #000 !important; }
    .card-body div[style*="var(--bg-3)"] { background: #f5f5f5 !important; border-left-color: #333 !important; }
}
</style>

<?php $content = ob_get_clean(); require SRC_PATH . '/views/layouts/main.php';
