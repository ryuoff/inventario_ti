<?php
$pageTitle  = 'Ticket '.$ticket['folio'];
$breadcrumb = 'Tickets / '.$ticket['folio'];
ob_start();

$pCls = ['Crítica'=>'badge-red','Alta'=>'badge-orange','Media'=>'badge-yellow','Baja'=>'badge-gray'];
$sCls = ['Nuevo'=>'badge-blue','Asignado'=>'badge-blue','En Proceso'=>'badge-yellow','Resuelto'=>'badge-green','Cerrado'=>'badge-gray','Cancelado'=>'badge-gray'];
$abierto = !in_array($ticket['estatus'], ['Cerrado','Cancelado']);
?>

<?php $flash=Auth::getFlash(); if($flash): ?>
<div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px">
  <i class="fa-solid <?=$flash['type']==='success'?'fa-circle-check':'fa-circle-xmark'?>"></i>
  <?=htmlspecialchars($flash['message'])?>
</div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h1>
      <span class="chip" style="font-size:16px"><?=htmlspecialchars($ticket['folio'])?></span>
      &nbsp;<?=htmlspecialchars($ticket['titulo'])?>
    </h1>
    <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;align-items:center">
      <span class="badge <?=$sCls[$ticket['estatus']]??'badge-gray'?>"><?=$ticket['estatus']?></span>
      <span class="badge <?=$pCls[$ticket['prioridad']]??'badge-gray'?>"><?=$ticket['prioridad']?></span>
      <span class="text-muted" style="font-size:12px"><i class="fa-solid fa-clock"></i> <?=htmlspecialchars($ticket['fecha_apertura']??'')?></span>
    </div>
  </div>
  <a href="index.php?page=tickets" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start">

  <!-- Columna principal -->
  <div style="display:flex;flex-direction:column;gap:16px">

    <!-- Descripción -->
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-align-left"></i> Descripción</span>
        <span class="text-muted" style="font-size:12px">Solicitante: <strong><?=htmlspecialchars($ticket['solicitante']??'')?></strong></span>
      </div>
      <div class="card-body">
        <div style="background:var(--bg-3);border-radius:8px;padding:16px;white-space:pre-wrap;line-height:1.7;font-size:13px"><?=htmlspecialchars($ticket['descripcion']??'')?></div>
        <?php if($ticket['solucion']??''): ?>
        <div style="margin-top:16px;padding:16px;background:rgba(63,185,80,.08);border:1px solid var(--green);border-radius:8px">
          <strong style="font-size:11px;color:var(--green);display:block;margin-bottom:8px"><i class="fa-solid fa-circle-check"></i> SOLUCIÓN APLICADA</strong>
          <p style="white-space:pre-wrap;font-size:13px;line-height:1.7"><?=htmlspecialchars($ticket['solucion'])?></p>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Comentarios -->
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-comments"></i> Seguimiento (<?=count($comentarios)?>)</span>
      </div>
      <div class="card-body">
        <?php if(empty($comentarios)): ?>
        <div class="empty-state" style="padding:30px"><i class="fa-solid fa-comment-slash"></i><br>Sin comentarios aún</div>
        <?php else: foreach($comentarios as $c):
          $esTecnico = $c['autor'] !== ($ticket['solicitante']??'');
        ?>
        <div style="border:1px solid var(--border);border-radius:8px;padding:14px;margin-bottom:10px;<?=$esTecnico?'border-left:3px solid var(--accent)':''?>">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
            <div style="display:flex;align-items:center;gap:8px">
              <div style="width:28px;height:28px;border-radius:50%;background:<?=$esTecnico?'var(--accent)':'var(--bg-3)'?>;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">
                <?=strtoupper(substr($c['autor'],0,1))?>
              </div>
              <strong style="font-size:13px"><?=htmlspecialchars($c['autor'])?></strong>
              <?php if($esTecnico): ?><span class="chip" style="font-size:10px">Técnico</span><?php endif; ?>
              <?php if(($c['tipo']??'')==='Solución'): ?><span class="badge badge-green" style="font-size:10px">Solución</span><?php endif; ?>
            </div>
            <span class="text-mono text-muted" style="font-size:10px"><?=htmlspecialchars($c['fecha']??'')?></span>
          </div>
          <p style="font-size:13px;white-space:pre-wrap;line-height:1.6;margin:0"><?=htmlspecialchars($c['comentario'])?></p>
        </div>
        <?php endforeach; endif; ?>

        <?php if($abierto): ?>
        <form method="POST" action="index.php?page=tickets&action=agregarComentario" style="margin-top:12px">
          <input type="hidden" name="id_ticket" value="<?=$ticket['id_ticket']?>">
          <div class="form-group" style="margin-bottom:10px">
            <textarea name="comentario" placeholder="Agregar comentario de seguimiento..." required rows="3"></textarea>
          </div>
          <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-paper-plane"></i> Agregar comentario</button>
        </form>
        <?php endif; ?>
      </div>
    </div>

    <!-- Cambiar estatus (solo admin/tecnico, ticket abierto) -->
    <?php if(Auth::hasRole([ROL_ADMIN,ROL_TECNICO]) && $abierto): ?>
    <div class="card" style="border-top:3px solid var(--yellow)">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-rotate"></i> Actualizar Estatus</span>
      </div>
      <div class="card-body">
        <form method="POST" action="index.php?page=tickets&action=cambiarEstatus">
          <input type="hidden" name="id_ticket" value="<?=$ticket['id_ticket']?>">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
            <div class="form-group" style="margin:0">
              <label>Nuevo Estatus</label>
              <select name="estatus">
                <?php foreach(['En Proceso','Asignado','Resuelto','Cerrado','Cancelado'] as $s): ?>
                <option value="<?=$s?>" <?=$ticket['estatus']===$s?'selected':''?>><?=$s?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-group" style="margin-bottom:12px">
            <label>Solución / Notas de cierre</label>
            <textarea name="solucion" placeholder="Describe la solución aplicada o el motivo del cambio..." rows="3"><?=htmlspecialchars($ticket['solucion']??'')?></textarea>
          </div>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Guardar cambios</button>
        </form>
      </div>
    </div>
    <?php endif; ?>

  </div>

  <!-- Columna lateral -->
  <div style="display:flex;flex-direction:column;gap:16px">

    <!-- Info del ticket -->
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fa-solid fa-info-circle"></i> Información</span></div>
      <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:14px;font-size:13px">
          <div>
            <div style="color:var(--text-dim);font-size:11px;text-transform:uppercase;margin-bottom:3px">Categoría</div>
            <strong><?=htmlspecialchars($ticket['categoria']??'—')?></strong>
          </div>
          <div>
            <div style="color:var(--text-dim);font-size:11px;text-transform:uppercase;margin-bottom:3px">Área</div>
            <strong><?=htmlspecialchars($ticket['area']??'—')?></strong>
          </div>
          <?php if($ticket['id_activo']??''): ?>
          <div>
            <div style="color:var(--text-dim);font-size:11px;text-transform:uppercase;margin-bottom:3px">Equipo relacionado</div>
            <span class="chip"><?=htmlspecialchars($ticket['id_activo'])?></span>
          </div>
          <?php endif; ?>
          <div>
            <div style="color:var(--text-dim);font-size:11px;text-transform:uppercase;margin-bottom:6px">SLA</div>
            <?php
            $slaRespuesta = ['Crítica'=>'< 30 min','Alta'=>'< 1 hora','Media'=>'< 4 horas','Baja'=>'< 8 horas'];
            $slaResolucion= ['Crítica'=>'4 horas',  'Alta'=>'8–12 horas','Media'=>'24–48 horas','Baja'=>'3–5 días'];
            $prio = $ticket['prioridad']??'Media';
            ?>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px">
              <div style="background:var(--bg-3);border-radius:6px;padding:8px;text-align:center">
                <div style="font-size:9px;color:var(--text-dim);text-transform:uppercase;margin-bottom:3px">Respuesta</div>
                <div style="font-size:13px;font-weight:700;color:var(--accent)"><?=$slaRespuesta[$prio]??'—'?></div>
              </div>
              <div style="background:var(--bg-3);border-radius:6px;padding:8px;text-align:center">
                <div style="font-size:9px;color:var(--text-dim);text-transform:uppercase;margin-bottom:3px">Resolución</div>
                <div style="font-size:13px;font-weight:700;color:var(--green)"><?=$slaResolucion[$prio]??'—'?></div>
              </div>
            </div>
          </div>
          <?php if($ticket['fecha_resolucion']??''): ?>
          <div>
            <div style="color:var(--text-dim);font-size:11px;text-transform:uppercase;margin-bottom:3px">Resuelto el</div>
            <strong><?=substr($ticket['fecha_resolucion'],0,10)?></strong>
          </div>
          <?php endif; ?>
          <?php if($ticket['tiempo_resolucion_min']??''): ?>
          <div>
            <div style="color:var(--text-dim);font-size:11px;text-transform:uppercase;margin-bottom:3px">Tiempo de resolución</div>
            <strong><?= $ticket['tiempo_resolucion_min']>60 ? round($ticket['tiempo_resolucion_min']/60,1).'h' : $ticket['tiempo_resolucion_min'].'min' ?></strong>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- ASIGNAR TÉCNICO -->
    <?php if(Auth::hasRole([ROL_ADMIN,ROL_TECNICO]) && $abierto): ?>
    <div class="card" style="border-top:3px solid var(--accent)">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-user-gear"></i> Técnico Asignado</span>
      </div>
      <div class="card-body">
        <?php if($ticket['tecnico_asignado']??''): ?>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;padding:10px;background:var(--bg-3);border-radius:8px">
          <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px">
            <?=strtoupper(substr($ticket['tecnico_asignado'],0,1))?>
          </div>
          <div>
            <div style="font-weight:600;font-size:13px"><?=htmlspecialchars($ticket['tecnico_asignado'])?></div>
            <div style="font-size:11px;color:var(--green)"><i class="fa-solid fa-circle" style="font-size:8px"></i> Asignado</div>
          </div>
        </div>
        <?php else: ?>
        <div style="text-align:center;padding:12px;color:var(--text-dim);font-size:12px;margin-bottom:12px">
          <i class="fa-solid fa-user-slash" style="font-size:24px;display:block;margin-bottom:6px;opacity:.4"></i>
          Sin técnico asignado
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=tickets&action=asignarTecnico">
          <input type="hidden" name="id_ticket" value="<?=$ticket['id_ticket']?>">
          <div class="form-group" style="margin-bottom:10px">
            <label style="font-size:12px">Asignar a</label>
            <select name="tecnico" required>
              <option value="">— Seleccionar técnico —</option>
              <?php foreach($tecnicos??[] as $t): ?>
              <option value="<?=htmlspecialchars($t)?>" <?=($ticket['tecnico_asignado']??'')===$t?'selected':''?>><?=htmlspecialchars($t)?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%">
            <i class="fa-solid fa-user-check"></i>
            <?=($ticket['tecnico_asignado']??'')?'Reasignar':'Asignar técnico'?>
          </button>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <!-- Línea de tiempo -->
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fa-solid fa-timeline"></i> Historial</span></div>
      <div class="card-body" style="font-size:12px">
        <?php
        $estados = ['Nuevo','Asignado','En Proceso','Resuelto','Cerrado'];
        $idx = array_search($ticket['estatus'], $estados);
        foreach($estados as $i=>$est):
          $pasado = $idx !== false && $i <= $idx;
          $actual  = $i === $idx;
        ?>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:<?=$i<count($estados)-1?'0':'0'?>px">
          <div style="display:flex;flex-direction:column;align-items:center">
            <div style="width:18px;height:18px;border-radius:50%;background:<?=$pasado?'var(--green)':'var(--bg-3)'?>;border:2px solid <?=$actual?'var(--green)':'var(--border)'?>;display:flex;align-items:center;justify-content:center">
              <?php if($pasado): ?><i class="fa-solid fa-check" style="font-size:8px;color:#000"></i><?php endif; ?>
            </div>
            <?php if($i<count($estados)-1): ?><div style="width:2px;height:18px;background:<?=$pasado&&$idx>$i?'var(--green)':'var(--bg-3)'?>"></div><?php endif; ?>
          </div>
          <span style="color:<?=$actual?'var(--green)':'var(--text-dim)'?>;font-weight:<?=$actual?700:400?>"><?=$est?></span>
          <?php if($actual): ?><span style="margin-left:auto;background:var(--green);color:#000;font-size:9px;padding:2px 6px;border-radius:4px">Actual</span><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</div>

<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
