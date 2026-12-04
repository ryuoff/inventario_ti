<?php
$pageTitle  = 'Mantenimiento';
$breadcrumb = 'Mantenimiento';

// ── Función semáforo ─────────────────────────────────────────
function semaforoMant($estatus, $fechaInicio) {
    // Tickets ya cerrados no cambian
    if (in_array($estatus, ['Completado', 'Cancelado', 'En Proceso'])) {
        return $estatus;
    }
    if (!$fechaInicio) return 'Programado';

    $hoy  = new DateTime(date('Y-m-d'));
    $fecha = new DateTime($fechaInicio);
    $diff = (int)$hoy->diff($fecha)->format('%r%a'); // negativo = pasado

    if ($diff < 0)          return 'Vencido';       // fecha ya pasó
    if ($diff <= 1)         return 'Urgente / Hoy'; // hoy o mañana
    if ($diff <= 6)         return 'Por Iniciar';   // 2-6 días
    return 'Programado';                            // 7+ días
}

$semConfig = [
    'Programado'    => ['badge' => 'badge-blue',   'icono' => 'fa-calendar',           'row' => '',           'dot' => '#378add'],
    'Por Iniciar'   => ['badge' => 'badge-yellow',  'icono' => 'fa-hourglass-half',     'row' => 'row-warn',   'dot' => '#d29922'],
    'Urgente / Hoy' => ['badge' => 'badge-red',     'icono' => 'fa-circle-exclamation', 'row' => 'row-alert',  'dot' => '#f85149'],
    'En Proceso'    => ['badge' => 'badge-yellow',  'icono' => 'fa-spinner',            'row' => '',           'dot' => '#d29922'],
    'Vencido'       => ['badge' => 'badge-red',     'icono' => 'fa-clock-rotate-left',  'row' => 'row-alert',  'dot' => '#f85149'],
    'Completado'    => ['badge' => 'badge-green',   'icono' => 'fa-circle-check',       'row' => '',           'dot' => '#3fb950'],
    'Cancelado'     => ['badge' => 'badge-gray',    'icono' => 'fa-ban',                'row' => '',           'dot' => '#8b949e'],
];

$tipoCls = [
    'Correctivo'    => 'badge-red',
    'Actualización' => 'badge-blue',
    'Limpieza'      => 'badge-green',
    'Garantía'      => 'badge-purple',
    'Predictivo'    => 'badge-yellow',
];

ob_start();
?>

<?php $flash = Auth::getFlash(); if($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>" style="margin-bottom:16px">
    <i class="fa-solid <?= $flash['type']==='success'?'fa-circle-check':'fa-circle-xmark' ?>"></i>
    <?= htmlspecialchars($flash['message']) ?>
    <button onclick="this.parentElement.remove()" class="alert-close">&times;</button>
</div>
<?php endif; ?>

<?php if(!empty($error_db)): ?>
<div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error_db) ?></div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h1><i class="fa-solid fa-screwdriver-wrench" style="color:var(--accent);font-size:19px;margin-right:8px"></i>Mantenimientos</h1>
        <p><?= $total ?? 0 ?> registros</p>
    </div>
    <div class="page-actions">
        <a href="index.php?page=mantenimiento&action=create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Nuevo
        </a>
    </div>
</div>

<!-- Leyenda semáforo -->
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:center">
    <span style="font-size:11px;color:var(--text-dim);font-family:var(--font-mono);text-transform:uppercase;letter-spacing:.06em;margin-right:4px">Semáforo:</span>
    <?php foreach([
        'Programado'    => ['#378add', '+7 días'],
        'Por Iniciar'   => ['#d29922', '2–6 días'],
        'Urgente / Hoy' => ['#f85149', 'Hoy / Mañana'],
        'Vencido'       => ['#f85149', 'Fecha pasada'],
        'En Proceso'    => ['#d29922', 'Iniciado'],
        'Completado'    => ['#3fb950', 'Finalizado'],
    ] as $lbl => [$col, $desc]): ?>
    <span style="display:inline-flex;align-items:center;gap:5px;font-size:11px;color:var(--text-muted)">
        <span style="width:8px;height:8px;border-radius:50%;background:<?= $col ?>;flex-shrink:0"></span>
        <strong style="color:var(--text)"><?= $lbl ?></strong> — <?= $desc ?>
    </span>
    <?php endforeach; ?>
</div>

<div class="card">
    <!-- Filtros -->
    <form method="GET" class="filter-bar">
        <input type="hidden" name="page" value="mantenimiento">
        <div style="position:relative;flex:2;min-width:180px">
            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-dim);font-size:12px;pointer-events:none"></i>
            <input type="text" name="buscar" placeholder="Folio, equipo, técnico..."
                   value="<?= htmlspecialchars($_GET['buscar']??'') ?>"
                   style="padding-left:30px">
        </div>
        <select name="tipo">
            <option value="">— Tipo —</option>
            <?php foreach(['Correctivo','Actualización','Limpieza','Garantía','Predictivo'] as $t): ?>
            <option value="<?= $t ?>" <?= ($_GET['tipo']??'')===$t?'selected':'' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
        <select name="estatus">
            <option value="">— Semáforo —</option>
            <?php foreach(['Programado','Por Iniciar','Urgente / Hoy','En Proceso','Vencido','Completado','Cancelado'] as $s): ?>
            <option value="<?= $s ?>" <?= ($_GET['estatus']??'')===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
        <a href="index.php?page=mantenimiento" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Limpiar</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Equipo</th>
                    <th>Tipo</th>
                    <th>Técnico</th>
                    <th>F. Programada</th>
                    <th>F. Fin</th>
                    <th>Estado</th>
                    <th>Costo</th>
                    <th data-nosort>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if(empty($mantenimientos)): ?>
            <tr><td colspan="9">
                <div class="empty-state">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    Sin mantenimientos registrados
                </div>
            </td></tr>
            <?php else: foreach($mantenimientos as $m):
                $semaforo = semaforoMant($m['estatus'], $m['fecha_inicio'] ?? null);
                $cfg      = $semConfig[$semaforo] ?? $semConfig['Programado'];
                $hoy      = date('Y-m-d');
                $fecha    = $m['fecha_inicio'] ?? '';
                $diasDiff = $fecha ? (int)(new DateTime($hoy))->diff(new DateTime($fecha))->format('%r%a') : null;
            ?>
            <tr class="<?= $cfg['row'] ?>" style="cursor:pointer"
                data-href="index.php?page=mantenimiento&action=edit&id=<?= $m['id_mantenimiento'] ?>">

                <td><span class="chip"><?= htmlspecialchars($m['folio']) ?></span></td>

                <td>
                    <span class="chip"><?= htmlspecialchars($m['id_activo']) ?></span>
                    <span class="text-muted" style="font-size:12px">
                        <?= htmlspecialchars(trim(($m['marca']??'').' '.($m['modelo']??''))) ?>
                    </span>
                </td>

                <td>
                    <span class="badge <?= $tipoCls[$m['tipo']] ?? 'badge-gray' ?>">
                        <?= $m['tipo'] ?>
                    </span>
                </td>

                <td style="font-size:12px"><?= htmlspecialchars($m['tecnico'] ?? '—') ?></td>

                <td class="text-mono" style="font-size:11px">
                    <?php if($fecha): ?>
                    <div><?= $fecha ?></div>
                    <?php if($diasDiff !== null && !in_array($semaforo, ['Completado','Cancelado','En Proceso'])): ?>
                    <div style="font-size:10px;color:<?= $cfg['dot'] ?>;margin-top:2px">
                        <?php if($diasDiff < 0): ?>
                            <?= abs($diasDiff) ?>d vencido
                        <?php elseif($diasDiff === 0): ?>
                            Hoy
                        <?php elseif($diasDiff === 1): ?>
                            Mañana
                        <?php else: ?>
                            En <?= $diasDiff ?>d
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php else: ?>—<?php endif; ?>
                </td>

                <td class="text-mono" style="font-size:11px">
                    <?php if(!empty($m['fecha_fin'])): ?>
                    <div><?= $m['fecha_fin'] ?></div>
                    <?php if($semaforo === 'Completado' && $fecha): ?>
                    <div style="font-size:10px;color:var(--green);margin-top:2px">
                        <?php
                        $dias_dur = (int)(new DateTime($fecha))->diff(new DateTime($m['fecha_fin']))->format('%r%a');
                        echo $dias_dur === 0 ? 'Mismo día' : abs($dias_dur).'d duración';
                        ?>
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <span style="color:var(--text-dim)">—</span>
                    <?php endif; ?>
                </td>

                <td>
                    <!-- Dot semáforo + badge -->
                    <div style="display:flex;align-items:center;gap:6px">
                        <span style="width:8px;height:8px;border-radius:50%;background:<?= $cfg['dot'] ?>;flex-shrink:0;
                            <?= in_array($semaforo,['Urgente / Hoy','Vencido']) ? 'animation:pulseDot 1.5s ease-in-out infinite;box-shadow:0 0 0 0 '.$cfg['dot'] : '' ?>">
                        </span>
                        <span class="badge <?= $cfg['badge'] ?>">
                            <i class="fa-solid <?= $cfg['icono'] ?>" style="font-size:9px"></i>
                            <?= $semaforo ?>
                        </span>
                    </div>
                </td>

                <td><?= $m['costo'] > 0 ? '$'.number_format($m['costo'], 2) : '—' ?></td>

                <td onclick="event.stopPropagation()">
                    <div class="d-flex gap-4">
                        <?php if(!in_array($semaforo, ['Completado','Cancelado','En Proceso'])): ?>
                        <!-- Botón Iniciar -->
                        <button type="button" class="btn btn-sm btn-success" title="Iniciar mantenimiento"
                           onclick="abrirModal(
                             'fa-play','var(--green)',
                             '¿Iniciar mantenimiento?',
                             'El folio <strong><?= $m['folio'] ?></strong> pasará a estado <strong>En Proceso</strong>. ¿Confirmas?',
                             'index.php?page=mantenimiento&action=iniciar&id=<?= $m['id_mantenimiento'] ?>',
                             'Iniciar','btn-success','fa-play'
                           )">
                            <i class="fa-solid fa-play"></i>
                        </button>
                        <?php elseif($semaforo === 'En Proceso'): ?>
                        <!-- Botón Completar -->
                        <a href="index.php?page=mantenimiento&action=completar&id=<?= $m['id_mantenimiento'] ?>"
                           class="btn btn-sm btn-primary" title="Llenar reporte de cierre">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </a>
                        <?php endif; ?>
                        <?php if($semaforo === 'Completado'): ?>
                        <a href="index.php?page=mantenimiento&action=reporte&id=<?= $m['id_mantenimiento'] ?>"
                           class="btn btn-sm btn-secondary" title="Ver reporte de cierre"
                           style="color:var(--green);border-color:rgba(63,185,80,.4)">
                            <i class="fa-solid fa-file-lines"></i>
                        </a>
                        <?php endif; ?>
                        <a href="index.php?page=mantenimiento&action=edit&id=<?= $m['id_mantenimiento'] ?>"
                           class="btn btn-sm btn-secondary" title="Editar">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <?php if(Auth::hasRole([ROL_ADMIN])): ?>
                        <button type="button" class="btn btn-sm btn-danger" title="Eliminar"
                           onclick="abrirModal(
                             'fa-trash','var(--red)',
                             '¿Eliminar mantenimiento?',
                             'Se eliminará permanentemente el folio <strong><?= $m['folio'] ?></strong>. Esta acción no se puede deshacer.',
                             'index.php?page=mantenimiento&action=delete&id=<?= $m['id_mantenimiento'] ?>',
                             'Eliminar','btn-danger','fa-trash'
                           )">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <?php if(($last_page??1) > 1): ?>
    <div class="pagination">
        <?php for($i = 1; $i <= $last_page; $i++):
            $q = http_build_query(array_merge($_GET, ['p' => $i]));
        ?>
        <?php if($i === $page): ?>
            <span class="current"><?= $i ?></span>
        <?php else: ?>
            <a href="?<?= $q ?>"><?= $i ?></a>
        <?php endif; ?>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Modal de confirmación -->
<div id="confirmModal" style="
    display:none;position:fixed;inset:0;z-index:9999;
    background:rgba(0,0,0,.7);backdrop-filter:blur(4px);
    align-items:center;justify-content:center;padding:20px">
  <div style="
      background:#161b22;border:1px solid #30363d;border-radius:14px;
      width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,.7);
      animation:modalIn .22s ease" id="confirmBox">

    <!-- Header -->
    <div style="padding:20px 24px 0;display:flex;align-items:center;gap:14px">
      <div id="modalIconWrap" style="
          width:44px;height:44px;border-radius:50%;
          display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <i id="modalIcono" class="fa-solid fa-question" style="font-size:18px"></i>
      </div>
      <div>
        <div id="modalTitulo" style="font-size:16px;font-weight:600;color:#e6edf3"></div>
      </div>
      <button onclick="cerrarModal()" style="
          margin-left:auto;background:none;border:none;
          color:#8b949e;font-size:20px;cursor:pointer;line-height:1;padding:2px">&times;</button>
    </div>

    <!-- Body -->
    <div id="modalMensaje" style="
        padding:14px 24px 20px 82px;
        font-size:13px;color:#8b949e;line-height:1.6"></div>

    <!-- Footer -->
    <div style="
        padding:16px 24px;border-top:1px solid #21262d;
        display:flex;justify-content:flex-end;gap:8px">
      <button onclick="cerrarModal()" class="btn btn-secondary" style="min-width:90px">
        <i class="fa-solid fa-xmark"></i> Cancelar
      </button>
      <a id="modalConfirmBtn" href="#" class="btn" style="min-width:110px;justify-content:center">
        <i id="modalBtnIcono" class="fa-solid fa-check"></i>
        <span id="modalBtnTexto">Confirmar</span>
      </a>
    </div>
  </div>
</div>

<style>
@keyframes modalIn  { from{opacity:0;transform:scale(.95) translateY(8px)} to{opacity:1;transform:scale(1) translateY(0)} }
@keyframes pulseDot { 0%{box-shadow:0 0 0 0 rgba(248,81,73,.6)} 70%{box-shadow:0 0 0 6px rgba(248,81,73,0)} 100%{box-shadow:0 0 0 0 rgba(248,81,73,0)} }
</style>

<script>
var _modalUrl = '#';

function abrirModal(icono, color, titulo, mensaje, url, btnTexto, btnCls, btnIcono) {
  _modalUrl = url;

  // Icono y color
  var wrap = document.getElementById('modalIconWrap');
  var ico  = document.getElementById('modalIcono');
  wrap.style.background = color.replace('var(--red)','rgba(248,81,73,.15)')
                               .replace('var(--green)','rgba(63,185,80,.15)')
                               .replace('var(--accent)','rgba(0,212,255,.12)')
                               .replace('var(--yellow)','rgba(210,153,34,.15)');
  // simplificado: fondo siempre semi-opaco del color
  wrap.style.background = 'rgba(0,0,0,.25)';
  ico.className = 'fa-solid ' + icono;
  ico.style.color = color;

  document.getElementById('modalTitulo').textContent  = titulo;
  document.getElementById('modalMensaje').innerHTML   = mensaje;

  var btn = document.getElementById('modalConfirmBtn');
  btn.href = url;
  btn.className = 'btn ' + btnCls;
  btn.style.minWidth = '110px';
  btn.style.justifyContent = 'center';
  document.getElementById('modalBtnIcono').className = 'fa-solid ' + btnIcono;
  document.getElementById('modalBtnTexto').textContent = btnTexto;

  var modal = document.getElementById('confirmModal');
  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';

  // Re-animar el box
  var box = document.getElementById('confirmBox');
  box.style.animation = 'none';
  box.offsetHeight; // reflow
  box.style.animation = 'modalIn .22s ease';
}

function cerrarModal() {
  document.getElementById('confirmModal').style.display = 'none';
  document.body.style.overflow = '';
}

// Cerrar al hacer clic en el fondo
document.getElementById('confirmModal').addEventListener('click', function(e){
  if(e.target === this) cerrarModal();
});

// Cerrar con Escape
document.addEventListener('keydown', function(e){
  if(e.key === 'Escape') cerrarModal();
});

// Filas clickeables
document.querySelectorAll('tr[data-href]').forEach(function(tr){
  tr.addEventListener('click', function(e){
    if(e.target.closest('a,button')) return;
    window.location.href = tr.dataset.href;
  });
});
</script>

<?php $content = ob_get_clean(); require SRC_PATH . '/views/layouts/main.php';
