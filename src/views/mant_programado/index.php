<?php $pageTitle='Mantenimientos Programados'; $breadcrumb='Mantenimiento / Programados'; ob_start();
$meses_nom = ['','Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
$meses_full= ['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$mesActual = (int)date('n');
$sCls=['Pendiente'=>'badge-yellow','En Proceso'=>'badge-blue','Completado'=>'badge-green','Omitido'=>'badge-gray'];
$tCls=['Preventivo'=>'badge-green','Correctivo'=>'badge-red','Actualización'=>'badge-blue','Limpieza'=>'badge-yellow','Predictivo'=>'badge-blue'];
?>

<?php $flash=Auth::getFlash(); if($flash): ?>
<div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px">
  <i class="fa-solid <?=$flash['type']==='success'?'fa-circle-check':'fa-circle-xmark'?>"></i>
  <?=htmlspecialchars($flash['message'])?>
  <button onclick="this.parentElement.remove()" class="alert-close">&times;</button>
</div>
<?php endif; ?>
<?php if(!empty($error_db)): ?>
<div class="alert alert-error" style="margin-bottom:16px"><i class="fa-solid fa-triangle-exclamation"></i> <?=htmlspecialchars($error_db)?></div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h1><i class="fa-solid fa-calendar-check" style="color:var(--accent)"></i> Mantenimientos Programados</h1>
    <p style="color:var(--text-dim)"><?=count($programas??[])?> programas activos — Año <?=$anio?></p>
  </div>
  <div class="page-actions" style="display:flex;gap:8px;align-items:center">
    <a href="index.php?page=mant_programado&anio=<?=$anio-1?>" class="btn btn-secondary"><i class="fa-solid fa-chevron-left"></i></a>
    <span style="font-weight:600;min-width:60px;text-align:center"><?=$anio?></span>
    <a href="index.php?page=mant_programado&anio=<?=$anio+1?>" class="btn btn-secondary"><i class="fa-solid fa-chevron-right"></i></a>
    <a href="index.php?page=mantenimiento" class="btn btn-secondary"><i class="fa-solid fa-list"></i> Historial</a>
    <a href="index.php?page=mant_programado&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo programa</a>
  </div>
</div>

<!-- Calendario anual -->
<div class="card" style="margin-bottom:16px">
  <div class="card-header">
    <span class="card-title"><i class="fa-solid fa-calendar-days"></i> Calendario <?=$anio?></span>
    <span class="text-muted" style="font-size:12px">Haz clic en un evento para actualizar su estado</span>
  </div>
  <div style="display:grid;grid-template-columns:repeat(12,1fr);gap:1px;background:var(--border)">
    <?php for($m=1;$m<=12;$m++):
      $esActual = ($m===$mesActual && $anio==(int)date('Y'));
      $eventos = $por_mes[$m] ?? [];
      $completados = count(array_filter($eventos, fn($e)=>$e['estatus']==='Completado'));
      $total_mes = count($eventos);
    ?>
    <div style="background:var(--bg-2);padding:10px 8px;min-height:120px">
      <div style="font-size:11px;font-weight:700;margin-bottom:8px;padding-bottom:6px;border-bottom:1px solid var(--border);
           color:<?=$esActual?'var(--accent)':'var(--text-dim)'?>;
           display:flex;justify-content:space-between;align-items:center">
        <span><?=$meses_nom[$m]?></span>
        <?php if($total_mes>0): ?>
        <span style="font-size:10px;color:<?=$completados===$total_mes?'var(--green)':'var(--yellow)'?>"><?=$completados?>/<?=$total_mes?></span>
        <?php endif; ?>
      </div>
      <?php foreach($eventos as $e):
        $bg = match($e['estatus']) {
          'Completado' => 'rgba(63,185,80,.15)',
          'En Proceso' => 'rgba(0,212,255,.1)',
          'Omitido'    => 'rgba(139,148,158,.1)',
          default      => 'rgba(240,165,0,.1)',
        };
        $border = match($e['estatus']) {
          'Completado' => 'var(--green)', 'En Proceso' => 'var(--accent)',
          'Omitido'    => 'var(--text-dim)', default => 'var(--yellow)',
        };
      ?>
      <div onclick="openEjecucion(<?=$e['id']?>,<?=$e['id_programa']?>,'<?=htmlspecialchars($e['programa'],ENT_QUOTES)?>','<?=$e['estatus']?>','<?=$meses_full[$m]?> <?=$anio?>')"
           style="background:<?=$bg?>;border-left:2px solid <?=$border?>;padding:4px 6px;margin-bottom:4px;border-radius:3px;cursor:pointer;transition:.15s"
           title="<?=htmlspecialchars($e['programa'])?> — <?=$e['estatus']?>">
        <div style="font-size:10px;font-weight:600;line-height:1.3;color:var(--text)"><?=htmlspecialchars(mb_substr($e['programa'],0,26))?></div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:2px">
          <?php if($e['dia_programado']??''): ?>
          <span style="font-size:9px;color:var(--accent);font-weight:700">Día <?=$e['dia_programado']?></span>
          <?php endif; ?>
          <span style="font-size:9px;color:<?=$border?>"><?=$e['estatus']?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endfor; ?>
  </div>
</div>

<!-- Próximas ejecuciones -->
<?php if(!empty($proximas)): ?>
<div class="card" style="margin-bottom:16px">
  <div class="card-header">
    <span class="card-title"><i class="fa-solid fa-clock"></i> Próximas pendientes</span>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>Programa</th><th>Tipo</th><th>Fecha programada</th><th>Técnico</th><th>Estatus</th><th></th></tr></thead>
    <tbody>
    <?php foreach($proximas as $p): ?>
    <tr>
      <td style="font-weight:500"><?=htmlspecialchars($p['programa'])?></td>
      <td><span class="badge <?=$tCls[$p['tipo']]??'badge-gray'?>" style="font-size:10px"><?=$p['tipo']?></span></td>
      <td style="font-size:12px">
        <?php if($p['dia_programado']??''): ?>
        <span style="font-weight:700;color:var(--accent);font-size:14px"><?=$p['dia_programado']?></span>
        <span class="text-muted"> de </span>
        <?php endif; ?>
        <span><?=$meses_full[$p['mes']]?> <?=$p['anio']?></span>
      </td>
      <td class="text-muted" style="font-size:12px"><?=htmlspecialchars($p['tecnico_responsable']??'—')?></td>
      <td><span class="badge <?=$sCls[$p['estatus']]??'badge-gray'?>" style="font-size:10px"><?=$p['estatus']?></span></td>
      <td>
        <button onclick="openEjecucion(<?=$p['id']?>,<?=$p['id_programa']?>,'<?=htmlspecialchars($p['programa'],ENT_QUOTES)?>','<?=$p['estatus']?>','<?=$meses_full[$p['mes']]?> <?=$p['anio']?>')"
                class="btn btn-sm btn-secondary">Actualizar</button>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>

<!-- Tabla de programas -->
<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="fa-solid fa-list-check"></i> Programas configurados</span>
  </div>
  <?php if(empty($programas)): ?>
  <div class="empty-state" style="padding:60px">
    <i class="fa-solid fa-calendar-plus" style="font-size:48px;color:var(--text-dim);display:block;margin-bottom:16px"></i>
    <p style="font-size:15px;margin-bottom:8px">No hay programas configurados</p>
    <p style="color:var(--text-dim);margin-bottom:20px">Crea un programa para planificar mantenimientos recurrentes</p>
    <a href="index.php?page=mant_programado&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Crear primer programa</a>
  </div>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead>
      <tr><th>Nombre</th><th>Tipo</th><th>Frecuencia</th><th>Mes</th><th>Técnico</th><th>Equipos</th><th>Avance <?=$anio?></th><th>Costo est.</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php foreach($programas as $p):
      $avance = $p['total_ejecuciones_anio']>0 ? round($p['completados_anio']/$p['total_ejecuciones_anio']*100) : 0;
    ?>
    <tr style="<?=!$p['activo']?'opacity:.5':''?>">
      <td>
        <div style="font-weight:600"><?=htmlspecialchars($p['nombre'])?></div>
        <?php if($p['descripcion']): ?><div style="font-size:11px;color:var(--text-dim)"><?=htmlspecialchars(mb_substr($p['descripcion'],0,50))?></div><?php endif; ?>
      </td>
      <td><span class="badge <?=$tCls[$p['tipo']]??'badge-gray'?>" style="font-size:10px"><?=$p['tipo']?></span></td>
      <td><span class="chip" style="font-size:11px"><?=$p['frecuencia']?></span></td>
      <td class="text-muted" style="font-size:12px">
        <?php if($p['dia_programado']): ?>
        <strong style="color:var(--text)"><?=$p['dia_programado']?></strong> de
        <?php endif; ?>
        <?=$meses_full[$p['mes_programado']]?>
      </td>
      <td style="font-size:12px"><?=htmlspecialchars($p['tecnico_responsable']??'—')?></td>
      <td>
        <span class="badge badge-blue" style="font-size:10px"><?=$p['total_equipos']?> equipo<?=$p['total_equipos']!=1?'s':''?></span>
      </td>
      <td style="min-width:120px">
        <div style="display:flex;align-items:center;gap:8px">
          <div style="flex:1;background:var(--bg-3);border-radius:4px;height:6px;overflow:hidden">
            <div style="width:<?=$avance?>%;height:100%;background:<?=$avance===100?'var(--green)':'var(--accent)'?>;border-radius:4px;transition:.3s"></div>
          </div>
          <span style="font-size:11px;font-weight:600;min-width:32px;color:<?=$avance===100?'var(--green)':'var(--text)'?>"><?=$avance?>%</span>
        </div>
        <div style="font-size:10px;color:var(--text-dim);margin-top:2px"><?=$p['completados_anio']?>/<?=$p['total_ejecuciones_anio']?> completados</div>
      </td>
      <td style="font-size:13px;font-weight:600">$<?=number_format($p['costo_estimado'],0)?></td>
      <td>
        <div style="display:flex;gap:6px">
          <a href="index.php?page=mant_programado&action=edit&id=<?=$p['id']?>" class="btn btn-sm btn-secondary" title="Editar"><i class="fa-solid fa-pen"></i></a>
          <form method="POST" action="index.php?page=mant_programado&action=delete&id=<?=$p['id']?>"
                onsubmit="return confirm('¿Eliminar este programa y todas sus ejecuciones?')">
            <button class="btn btn-sm btn-danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
          </form>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>

<!-- Modal actualizar ejecución -->
<div id="ejecModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9999;align-items:center;justify-content:center">
  <div style="background:var(--bg-2);border:1px solid var(--border);border-radius:12px;padding:24px;width:440px;max-width:95vw">
    <div style="display:flex;justify-content:space-between;margin-bottom:4px">
      <h3 style="font-size:15px;margin:0"><i class="fa-solid fa-calendar-check" style="color:var(--accent)"></i> Actualizar ejecución</h3>
      <button onclick="closeEjecModal()" style="background:none;border:none;color:var(--text-dim);font-size:20px;cursor:pointer">&times;</button>
    </div>
    <p id="ejecTitulo" style="color:var(--text-dim);font-size:13px;margin-bottom:20px"></p>
    <form method="POST" action="index.php?page=mant_programado&action=actualizarEjecucion">
      <input type="hidden" name="id_ejecucion" id="ejecId">
      <input type="hidden" name="anio" value="<?=$anio?>">
      <div class="form-group" style="margin-bottom:14px">
        <label style="font-size:13px;font-weight:600">Estatus</label>
        <select name="estatus" id="ejecEstatus" style="margin-top:6px">
          <option value="Pendiente">Pendiente</option>
          <option value="En Proceso">En Proceso</option>
          <option value="Completado">Completado</option>
          <option value="Omitido">Omitido</option>
        </select>
      </div>
      <div class="form-group" style="margin-bottom:20px">
        <label style="font-size:13px;font-weight:600">Notas</label>
        <textarea name="notas" rows="3" placeholder="Observaciones del mantenimiento..." style="margin-top:6px"></textarea>
      </div>
      <div style="display:flex;gap:8px;justify-content:flex-end">
        <button type="button" onclick="closeEjecModal()" class="btn btn-secondary">Cancelar</button>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Guardar</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEjecucion(id, idProg, nombre, estatus, fecha) {
  document.getElementById('ejecId').value = id;
  document.getElementById('ejecEstatus').value = estatus;
  document.getElementById('ejecTitulo').textContent = nombre + ' — ' + fecha;
  document.getElementById('ejecModal').style.display = 'flex';
}
function closeEjecModal() { document.getElementById('ejecModal').style.display = 'none'; }
document.getElementById('ejecModal').addEventListener('click', e => { if(e.target===document.getElementById('ejecModal')) closeEjecModal(); });
</script>

<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
