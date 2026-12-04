<?php
$tipos = [
    'SLA Vencido'              => ['fa-clock',           'badge-red'],
    'Alerta Stock'             => ['fa-boxes-stacked',   'badge-yellow'],
    'Garantía por Vencer'      => ['fa-shield-halved',   'badge-orange'],
    'Licencia al Límite'       => ['fa-key',             'badge-purple'],
    'Licencia por Vencer'      => ['fa-key',             'badge-yellow'],
    'Backup Fallido'           => ['fa-cloud-arrow-up',  'badge-red'],
    'Préstamo Vencido'         => ['fa-hand-holding-box','badge-orange'],
    'Mantenimiento Programado' => ['fa-calendar-check',  'badge-blue'],
    'General'                  => ['fa-bell',            'badge-gray'],
];
?>
<div class="page-header">
    <div>
        <h1><i class="fa-solid fa-bell" style="color:var(--accent);font-size:19px;margin-right:8px"></i>Notificaciones</h1>
        <p><?= count($notificaciones) ?> registros</p>
    </div>
    <div class="page-actions">
        <button class="btn btn-secondary" id="btnMarkAll">
            <i class="fa-solid fa-check-double"></i> Marcar todas leídas
        </button>
    </div>
</div>

<?php if(empty($notificaciones)): ?>
<div class="card">
    <div class="empty-state" style="padding:60px">
        <i class="fa-solid fa-bell-slash"></i>
        Sin notificaciones
        <p>No hay notificaciones registradas aún</p>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:36px"></th>
                    <th>Tipo</th>
                    <th>Título</th>
                    <th>Mensaje</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($notificaciones as $n):
                [$ico, $badge] = $tipos[$n['tipo']] ?? ['fa-bell','badge-gray'];
                $leida = (bool)$n['leida'];
                $url   = notifUrl($n['tipo'], $n['referencia_id'] ?? '', $n['referencia_tipo'] ?? '');
            ?>
            <tr id="nrow-<?= $n['id'] ?>" class="<?= $leida ? '' : 'row-warn' ?>"
                style="cursor:<?= $url ? 'pointer' : 'default' ?>"
                <?= $url ? "data-href=\"$url\" data-notif-id=\"{$n['id']}\"" : '' ?>>
                <td style="text-align:center">
                    <i class="fa-solid <?= $ico ?>" style="font-size:14px;color:var(--<?= str_replace(['badge-','badge-'], ['',''], $badge) == 'red' ? 'red' : (str_replace('badge-','',$badge) == 'yellow' ? 'yellow' : (str_replace('badge-','',$badge) == 'purple' ? 'purple' : (str_replace('badge-','',$badge) == 'blue' ? 'accent' : 'orange'))) ?>)"></i>
                </td>
                <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($n['tipo']) ?></span></td>
                <td style="font-weight:<?= $leida ? '400' : '600' ?>"><?= htmlspecialchars($n['titulo']) ?></td>
                <td class="text-muted" style="font-size:12px;max-width:300px"><?= htmlspecialchars(mb_substr($n['mensaje'],0,80)) ?></td>
                <td class="text-mono text-muted" style="font-size:11px"><?= $n['creado_en'] ?></td>
                <td>
                    <?php if($leida): ?>
                    <span class="badge badge-gray"><i class="fa-solid fa-check"></i> Leída</span>
                    <?php else: ?>
                    <span class="badge badge-blue">Nueva</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Función helper para construir URL según tipo (igual que en el panel)
function notifRedirectUrl(tipo, refId, refTipo) {
    var map = {
        'ticket':      'index.php?page=tickets&action=show&id=',
        'equipo':      'index.php?page=equipos&action=show&id=',
        'licencia':    'index.php?page=licencias',
        'consumible':  'index.php?page=consumibles',
        'backup':      'index.php?page=backups',
        'mantenimiento':'index.php?page=mantenimiento',
    };
    if (refTipo && map[refTipo] && refId) return map[refTipo] + refId;
    if (refTipo && map[refTipo]) return map[refTipo];
    return '';
}

function markRead(id, redirect) {
    var fd = new FormData();
    fd.append('id', id);
    fd.append('url', redirect || '');
    fetch('index.php?page=notificaciones&action=markRead', {method:'POST', body:fd})
        .then(function(r){ return r.json(); })
        .then(function(d){
            var row = document.getElementById('nrow-' + id);
            if(row) {
                row.classList.remove('row-warn');
                var badge = row.querySelector('.badge-blue');
                if(badge) badge.outerHTML = '<span class="badge badge-gray"><i class="fa-solid fa-check"></i> Leída</span>';
                var td3 = row.querySelectorAll('td')[2];
                if(td3) td3.style.fontWeight = '400';
            }
            if(d.redirect) window.location.href = d.redirect;
        });
}

// Clic en filas
document.querySelectorAll('tr[data-notif-id]').forEach(function(tr){
    tr.addEventListener('click', function(e){
        if(e.target.closest('a,button')) return;
        var id  = tr.dataset.notifId;
        var url = tr.dataset.href || '';
        markRead(id, url);
    });
});

// Marcar todas
document.getElementById('btnMarkAll')?.addEventListener('click', function(){
    var fd = new FormData();
    fetch('index.php?page=notificaciones&action=markAll', {method:'POST', body:fd})
        .then(function(r){ return r.json(); })
        .then(function(d){
            if(d.ok) {
                document.querySelectorAll('.row-warn').forEach(function(r){ r.classList.remove('row-warn'); });
                document.querySelectorAll('.badge-blue').forEach(function(b){
                    b.outerHTML = '<span class="badge badge-gray"><i class="fa-solid fa-check"></i> Leída</span>';
                });
                document.querySelectorAll('td:nth-child(3)').forEach(function(td){ td.style.fontWeight='400'; });
            }
        });
});
</script>

<?php endif; ?>

<?php
// Helper: construir URL de redirección según tipo y referencia
function notifUrl($tipo, $refId, $refTipo) {
    $map = [
        'ticket'      => 'index.php?page=tickets&action=show&id=',
        'equipo'      => 'index.php?page=equipos&action=show&id=',
        'licencia'    => 'index.php?page=licencias',
        'consumible'  => 'index.php?page=consumibles',
        'backup'      => 'index.php?page=backups',
        'mantenimiento'=> 'index.php?page=mantenimiento',
    ];
    if ($refTipo && isset($map[$refTipo])) {
        return $refId ? $map[$refTipo] . $refId : $map[$refTipo];
    }
    return '';
}
