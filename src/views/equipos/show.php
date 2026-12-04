<?php
$pageTitle  = 'Detalle Equipo ' . $equipo['id_activo'];
$breadcrumb = 'Equipos / ' . $equipo['id_activo'];
ob_start();
$e = $equipo;
?>

<div class="page-header">
    <div>
        <h1><?= htmlspecialchars($e['marca'].' '.$e['modelo']) ?> <span class="chip"><?= $e['id_activo'] ?></span></h1>
        <p><?= htmlspecialchars($e['tipo_equipo'] ?? $e['id_tipo']) ?> — <?= htmlspecialchars($e['numero_serie']) ?></p>
    </div>
    <div class="page-actions">
        <?php if (Auth::hasRole([ROL_ADMIN, ROL_TECNICO])): ?>
        <a href="index.php?page=equipos&action=edit&id=<?= $e['id_activo'] ?>" class="btn btn-secondary"><i class="fa-solid fa-pen"></i> Editar</a>
        <?php endif; ?>
        <a href="index.php?page=equipos" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
</div>

<div class="dash-grid">
    <!-- Info general -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-info-circle"></i> Información General</span></div>
        <div class="card-body">
            <table>
                <tbody>
                <?php $campos = [
                    'Tipo'        => 'tipo_equipo',
                    'Marca'       => 'marca',
                    'Modelo'      => 'modelo',
                    'No. Serie'   => 'numero_serie',
                    'Procesador'  => 'procesador',
                    'RAM'         => 'ram_gb',
                    'Almacenamiento'=>'almacenamiento',
                    'SO'          => 'sistema_operativo',
                    'Periféricos' => 'perifericos',
                ];
                foreach ($campos as $label => $key): ?>
                <tr>
                    <td style="width:40%; color: var(--text-muted); font-size:11px; text-transform:uppercase; letter-spacing:.05em"><?= $label ?></td>
                    <td><?= htmlspecialchars($e[$key] ?? '—') ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Asignación y estado -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-user-check"></i> Asignación y Estado</span></div>
        <div class="card-body">
            <table><tbody>
            <?php $campos2 = [
                'Usuario'    => 'usuario_asignado',
                'Área'       => 'area',
                'Ubicación'  => 'ubicacion_fisica',
                'Estado'     => 'estado',
                'Proveedor'  => 'proveedor',
                'F. Compra'  => 'fecha_compra',
                'Garantía'   => 'garantia_hasta',
                'Costo'      => 'costo',
            ];
            foreach ($campos2 as $label => $key): ?>
            <tr>
                <td style="width:40%; color:var(--text-muted); font-size:11px; text-transform:uppercase;"><?= $label ?></td>
                <td>
                <?php if ($key === 'estado'):
                    $cls = ['Activo'=>'badge-green','En Reparación'=>'badge-yellow','Disponible'=>'badge-blue','Dado de Baja'=>'badge-red'];
                    echo "<span class='badge ".($cls[$e[$key]]??'badge-gray')."'>{$e[$key]}</span>";
                elseif ($key === 'costo'):
                    echo $e[$key] ? '$'.number_format($e[$key],2) : '—';
                else:
                    echo htmlspecialchars($e[$key] ?? '—');
                endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>

    <!-- Tickets relacionados -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-ticket"></i> Tickets Relacionados</span>
            <a href="index.php?page=tickets&action=create&id_activo=<?= $e['id_activo'] ?>" class="btn btn-sm btn-secondary">+ Nuevo ticket</a>
        </div>
        <?php if (empty($tickets)): ?>
        <div class="empty-state"><i class="fa-solid fa-ticket"></i> Sin tickets</div>
        <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Folio</th><th>Título</th><th>Estatus</th></tr></thead>
            <tbody>
            <?php foreach ($tickets as $t): ?>
            <tr>
                <td class="text-mono"><a href="index.php?page=tickets&action=show&id=<?= $t['id_ticket'] ?>"><?= $t['folio'] ?></a></td>
                <td><?= htmlspecialchars(mb_substr($t['titulo'],0,40)) ?>...</td>
                <td><span class="badge badge-gray"><?= $t['estatus'] ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </div>

    <!-- Mantenimientos historial + programados -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-wrench"></i> Mantenimientos</span>
            <div style="display:flex;gap:6px">
                <a href="index.php?page=mant_programado" class="btn btn-sm btn-secondary" title="Ver programas anuales"><i class="fa-solid fa-calendar-check"></i></a>
                <a href="index.php?page=mantenimiento&action=create&id_activo=<?= $e['id_activo'] ?>" class="btn btn-sm btn-secondary">+ Nuevo</a>
            </div>
        </div>

        <?php if(!empty($programas_mant)): ?>
        <!-- Programas anuales asignados -->
        <div style="padding:10px 16px;background:rgba(0,212,255,.05);border-bottom:1px solid var(--border)">
            <div style="font-size:11px;color:var(--accent);font-weight:600;margin-bottom:8px;text-transform:uppercase;letter-spacing:.06em">
                <i class="fa-solid fa-calendar-check"></i> Programas anuales asignados
            </div>
            <div style="display:flex;flex-direction:column;gap:6px">
            <?php
            $meses_n=['','Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
            $sCls2=['Pendiente'=>'badge-yellow','En Proceso'=>'badge-blue','Completado'=>'badge-green','Omitido'=>'badge-gray'];
            foreach($programas_mant as $pm):
                $ejEstatus = $pm['ejec_estatus'] ?? 'Pendiente';
            ?>
            <div style="display:flex;align-items:center;justify-content:space-between;font-size:12px;padding:6px 8px;background:var(--bg-3);border-radius:6px;border-left:3px solid var(--accent)">
                <div>
                    <span style="font-weight:600"><?=htmlspecialchars($pm['nombre'])?></span>
                    <span class="text-muted" style="margin-left:8px"><?=$pm['frecuencia']?> · <?=$meses_n[$pm['mes_programado']]?><?=$pm['dia_programado']?' día '.$pm['dia_programado']:'' ?></span>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <?php if($pm['ejec_anio']): ?>
                    <span class="text-muted" style="font-size:11px"><?=$meses_n[$pm['ejec_mes']] ?? ''?> <?=$pm['ejec_anio']?></span>
                    <?php endif; ?>
                    <span class="badge <?=$sCls2[$ejEstatus]??'badge-gray'?>" style="font-size:10px"><?=$ejEstatus?></span>
                    <a href="index.php?page=mant_programado" class="btn btn-sm btn-secondary" style="padding:3px 8px;font-size:10px">Ver</a>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Historial de mantenimientos ejecutados -->
        <?php if (empty($mantenimientos)): ?>
        <div class="empty-state"><i class="fa-solid fa-wrench"></i> Sin mantenimientos ejecutados</div>
        <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Folio</th><th>Tipo</th><th>Fecha</th><th>Técnico</th><th>Estatus</th><th>Costo</th></tr></thead>
            <tbody>
            <?php foreach ($mantenimientos as $m): ?>
            <tr>
                <td><span class="chip text-mono" style="font-size:11px"><?= $m['folio'] ?></span></td>
                <td><span class="badge badge-<?= $m['tipo']==='Correctivo'?'red':'green' ?>" style="font-size:10px"><?= $m['tipo'] ?></span></td>
                <td class="text-muted text-mono" style="font-size:11px"><?= $m['fecha_inicio'] ?></td>
                <td style="font-size:12px"><?= htmlspecialchars($m['tecnico']??$m['proveedor_servicio']??'—') ?></td>
                <td><span class="badge badge-<?= $m['estatus']==='Completado' ? 'green' : ($m['estatus']==='En Proceso'?'yellow':'gray') ?>" style="font-size:10px"><?= $m['estatus'] ?></span></td>
                <td style="font-size:12px">$<?= number_format($m['costo'],0) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </div>

    <!-- Timeline completo -->
    <div class="card span-2">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Historial Completo del Equipo</span></div>
        <div class="card-body">
            <?php if (empty($timeline)): ?>
            <div class="empty-state"><i class="fa-solid fa-clock-rotate-left"></i> Sin historial disponible</div>
            <?php else: ?>
            <div class="timeline">
                <?php foreach ($timeline as $tl): ?>
                <div class="tl-item">
                    <div class="tl-dot"></div>
                    <div class="tl-date"><?= $tl['fecha_cambio'] ?></div>
                    <div class="tl-body">
                        <strong><?= htmlspecialchars($tl['tipo_evento']) ?></strong> —
                        <?= htmlspecialchars($tl['descripcion']) ?>
                    </div>
                    <?php if (!empty($tl['responsable'])): ?>
                    <div class="tl-sub"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($tl['responsable']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($tl['motivo'])): ?>
                    <div class="tl-sub"><i class="fa-solid fa-comment"></i> <?= htmlspecialchars($tl['motivo']) ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
require SRC_PATH . '/views/layouts/main.php';
