<?php
$pageTitle  = 'Equipos';
$breadcrumb = 'Equipos';
ob_start();
?>

<div class="page-header">
    <div>
        <h1><i class="fa-solid fa-computer" style="color:var(--accent);font-size:19px;margin-right:8px"></i>Equipos de Cómputo</h1>
        <p><?= number_format($result['total']) ?> equipos registrados</p>
    </div>
    <div class="page-actions">
        <?php if (Auth::hasRole([ROL_ADMIN, ROL_TECNICO])): ?>
        <a href="index.php?page=equipos&action=create" class="btn btn-primary btn-new">
            <i class="fa-solid fa-plus"></i> Nuevo equipo
        </a>
        <?php endif; ?>
        <button class="btn btn-secondary" data-export-table="#tablaEquipos" data-filename="equipos_<?= date('Ymd') ?>.csv">
            <i class="fa-solid fa-file-csv"></i> Exportar CSV
        </button>
    </div>
</div>

<div class="card">
    <!-- Filtros -->
    <form method="GET" action="" class="filter-bar">
        <input type="hidden" name="page" value="equipos">
        <div class="input-icon" style="flex:2;min-width:200px">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="localSearch" name="buscar"
                   placeholder="Buscar activo, marca, usuario..."
                   value="<?= htmlspecialchars($filters['buscar']) ?>"
                   autocomplete="off">
        </div>
        <select name="tipo">
            <option value="">— Tipo —</option>
            <?php foreach ($tipos as $t): ?>
            <option value="<?= $t['nombre'] ?>" <?= $filters['tipo'] === $t['nombre'] ? 'selected' : '' ?>><?= $t['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
        <select name="estado">
            <option value="">— Estado —</option>
            <?php foreach ($estados as $e): ?>
            <option value="<?= $e['nombre'] ?>" <?= $filters['estado'] === $e['nombre'] ? 'selected' : '' ?>><?= $e['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
        <select name="area">
            <option value="">— Área —</option>
            <?php foreach ($areas as $a): ?>
            <option value="<?= $a['nombre'] ?>" <?= $filters['area'] === $a['nombre'] ? 'selected' : '' ?>><?= $a['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
        <a href="index.php?page=equipos" class="btn btn-secondary">
            <i class="fa-solid fa-xmark"></i> Limpiar
        </a>
    </form>

    <!-- Barra de acciones masivas (oculta por defecto) -->
    <?php if(Auth::hasRole([ROL_ADMIN])): ?>
    <div id="bulkActionBar" style="display:none;align-items:center;gap:10px;padding:10px 20px;background:rgba(0,212,255,.06);border-bottom:1px solid rgba(0,212,255,.2)">
        <span style="font-size:12px;color:var(--accent)">
            <i class="fa-solid fa-check-square"></i>
            <strong id="bulkCount">0</strong> seleccionados
        </span>
        <button class="btn btn-sm btn-secondary" onclick="bulkExport()">
            <i class="fa-solid fa-file-export"></i> Exportar seleccionados
        </button>
        <button class="btn btn-sm btn-danger" onclick="bulkDelete()">
            <i class="fa-solid fa-trash"></i> Eliminar seleccionados
        </button>
    </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table id="tablaEquipos" data-sortable data-searchable>
            <thead>
                <tr>
                    <?php if(Auth::hasRole([ROL_ADMIN])): ?>
                    <th data-nosort style="width:36px">
                        <input type="checkbox" id="selectAll" title="Seleccionar todos">
                    </th>
                    <?php endif; ?>
                    <th>ID Activo</th>
                    <th>Tipo</th>
                    <th>Marca / Modelo</th>
                    <th class="hide-mobile">No. Serie</th>
                    <th>Usuario</th>
                    <th class="hide-mobile">Área</th>
                    <th>Estado</th>
                    <th>Garantía</th>
                    <th data-nosort>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($result['data'])): ?>
                <tr>
                    <td colspan="10">
                        <div class="empty-state">
                            <i class="fa-solid fa-search"></i>
                            Sin resultados para los filtros aplicados
                            <p><a href="index.php?page=equipos">Limpiar filtros</a></p>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
            <?php foreach ($result['data'] as $eq):
                $diasG  = $eq['dias_garantia'] ?? 0;
                $rowCls = ($diasG !== null && $diasG < 0) ? 'row-alert' : ($diasG < 30 ? 'row-warn' : '');
                $href   = "index.php?page=equipos&action=show&id={$eq['id_activo']}";
                $badges = [
                    'Activo'        => 'badge-green',
                    'Disponible'    => 'badge-blue',
                    'En Reparación' => 'badge-yellow',
                    'Dado de Baja'  => 'badge-red',
                    'En Préstamo'   => 'badge-purple',
                    'En Almacén'    => 'badge-gray',
                    'Obsoleto'      => 'badge-gray',
                ];
            ?>
            <tr class="<?= $rowCls ?>" data-href="<?= $href ?>">
                <?php if(Auth::hasRole([ROL_ADMIN])): ?>
                <td onclick="event.stopPropagation()">
                    <input type="checkbox" name="ids[]" value="<?= $eq['id_activo'] ?>">
                </td>
                <?php endif; ?>
                <td>
                    <span class="chip" data-copy="<?= $eq['id_activo'] ?>" title="Clic para copiar">
                        <?= htmlspecialchars($eq['id_activo']) ?>
                    </span>
                </td>
                <td class="text-muted" style="font-size:12px"><?= htmlspecialchars($eq['tipo_equipo']) ?></td>
                <td>
                    <strong><?= htmlspecialchars($eq['marca']) ?></strong>
                    <span class="text-muted"> <?= htmlspecialchars($eq['modelo']) ?></span>
                </td>
                <td class="text-mono text-muted hide-mobile" style="font-size:11px">
                    <?= htmlspecialchars($eq['numero_serie']) ?>
                </td>
                <td style="font-size:12px"><?= htmlspecialchars($eq['usuario_asignado'] ?? '—') ?></td>
                <td class="text-muted hide-mobile" style="font-size:12px"><?= htmlspecialchars($eq['area'] ?? '—') ?></td>
                <td>
                    <span class="badge <?= $badges[$eq['estado']] ?? 'badge-gray' ?>">
                        <?= $eq['estado'] ?>
                    </span>
                </td>
                <td class="text-mono" style="font-size:11px">
                    <?php if ($eq['garantia_hasta']): ?>
                    <span class="<?= $diasG < 0 ? 'badge badge-red' : ($diasG < 30 ? 'badge badge-yellow' : 'text-muted') ?>">
                        <?= $eq['garantia_hasta'] ?>
                    </span>
                    <?php else: ?>
                    <span class="text-dim">—</span>
                    <?php endif; ?>
                </td>
                <td onclick="event.stopPropagation()">
                    <div class="d-flex gap-4">
                        <a href="<?= $href ?>" class="btn btn-sm btn-secondary" data-tip="Ver detalle">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <?php if (Auth::hasRole([ROL_ADMIN, ROL_TECNICO])): ?>
                        <a href="index.php?page=equipos&action=edit&id=<?= $eq['id_activo'] ?>" class="btn btn-sm btn-secondary" data-tip="Editar">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (Auth::hasRole([ROL_ADMIN])): ?>
                        <a href="index.php?page=equipos&action=delete&id=<?= $eq['id_activo'] ?>"
                           class="btn btn-sm btn-danger"
                           data-confirm="¿Eliminar el equipo <?= $eq['id_activo'] ?> (<?= $eq['marca'] ?> <?= $eq['modelo'] ?>)? Esta acción no se puede deshacer."
                           data-tip="Eliminar">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación mejorada con info -->
    <?php if ($result['last_page'] > 1): ?>
    <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 20px;border-top:1px solid var(--border);flex-wrap:wrap;gap:8px">
        <span style="font-size:12px;color:var(--text-muted)">
            Página <?= $result['page'] ?> de <?= $result['last_page'] ?>
            · <?= number_format($result['total']) ?> registros
        </span>
        <div class="pagination" style="padding:0">
            <?php if ($result['page'] > 1): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['p' => $result['page']-1])) ?>" title="Anterior">
                <i class="fa-solid fa-chevron-left" style="font-size:10px"></i>
            </a>
            <?php endif; ?>

            <?php for ($i = max(1, $result['page']-2); $i <= min($result['last_page'], $result['page']+2); $i++):
                $q = http_build_query(array_merge($_GET, ['p' => $i]));
            ?>
            <?php if ($i === $result['page']): ?>
                <span class="current"><?= $i ?></span>
            <?php else: ?>
                <a href="?<?= $q ?>"><?= $i ?></a>
            <?php endif; ?>
            <?php endfor; ?>

            <?php if ($result['page'] < $result['last_page']): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['p' => $result['page']+1])) ?>" title="Siguiente">
                <i class="fa-solid fa-chevron-right" style="font-size:10px"></i>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require SRC_PATH . '/views/layouts/main.php';
