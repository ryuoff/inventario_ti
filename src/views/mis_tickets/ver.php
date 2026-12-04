<?php $pageTitle='Ticket '.$ticket['folio']; $breadcrumb='Mis Tickets / '.$ticket['folio']; ob_start(); ?>
<?php $flash=Auth::getFlash(); if($flash): ?><div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px"><?=htmlspecialchars($flash['message'])?></div><?php endif; ?>

<?php
$sCls=['Nuevo'=>'badge-blue','Asignado'=>'badge-blue','En Proceso'=>'badge-yellow','Resuelto'=>'badge-green','Cerrado'=>'badge-gray','Cancelado'=>'badge-gray'];
$pCls=['Crítica'=>'badge-red','Alta'=>'badge-orange','Media'=>'badge-yellow','Baja'=>'badge-gray'];
$abierto = !in_array($ticket['estatus'],['Resuelto','Cerrado','Cancelado']);
?>

<div class="page-header">
  <div>
    <h1><span class="chip" style="font-size:18px;padding:6px 14px"><?=htmlspecialchars($ticket['folio'])?></span> <?=htmlspecialchars($ticket['titulo'])?></h1>
    <div style="display:flex;gap:8px;margin-top:8px">
      <span class="badge <?=$sCls[$ticket['estatus']]??'badge-gray'?>" style="font-size:12px"><?=$ticket['estatus']?></span>
      <span class="badge <?=$pCls[$ticket['prioridad']]??'badge-gray'?>" style="font-size:12px"><?=$ticket['prioridad']?></span>
      <span class="text-muted" style="font-size:12px">Creado: <?=substr($ticket['fecha_apertura'],0,10)?></span>
    </div>
  </div>
  <a href="index.php?page=mis_tickets" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Mis tickets</a>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start">

  <!-- Hilo del ticket -->
  <div style="display:flex;flex-direction:column;gap:16px">

    <!-- Descripción original -->
    <div class="card">
      <div style="padding:20px">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
          <div style="width:36px;height:36px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:15px">
            <?=strtoupper(substr(Auth::user()['nombre'],0,1))?>
          </div>
          <div>
            <strong><?=htmlspecialchars(Auth::user()['nombre'])?></strong>
            <span class="chip" style="font-size:10px;margin-left:6px">Solicitante</span>
            <div style="font-size:11px;color:var(--text-dim)"><?=htmlspecialchars($ticket['fecha_apertura'])?></div>
          </div>
        </div>
        <div style="background:var(--bg-3);border-radius:8px;padding:16px;line-height:1.7;color:var(--text);white-space:pre-wrap"><?=htmlspecialchars($ticket['descripcion'])?></div>
      </div>
    </div>

    <!-- Comentarios / seguimiento -->
    <?php foreach($comentarios as $c):
      $esTecnico = $c['autor'] !== Auth::user()['nombre'];
    ?>
    <div class="card" style="<?=$esTecnico?'border-left:3px solid var(--accent)':''?>">
      <div style="padding:20px">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
          <div style="width:32px;height:32px;border-radius:50%;background:<?=$esTecnico?'var(--accent)':'var(--bg-3)'?>;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">
            <?=strtoupper(substr($c['autor'],0,1))?>
          </div>
          <div>
            <strong><?=htmlspecialchars($c['autor'])?></strong>
            <?php if($esTecnico): ?><span class="chip" style="font-size:10px;margin-left:4px;color:var(--accent)">Técnico TI</span><?php endif; ?>
            <div style="font-size:11px;color:var(--text-dim)"><?=htmlspecialchars($c['fecha']??'')?></div>
          </div>
          <?php if($c['tipo']==='Solución'): ?><span class="badge badge-green" style="margin-left:auto;font-size:10px">✓ Solución</span><?php endif; ?>
        </div>
        <div style="line-height:1.7;color:<?=$esTecnico?'var(--text)':'var(--text-dim)'?>;white-space:pre-wrap"><?=htmlspecialchars($c['comentario'])?></div>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Si está resuelto, mostrar solución destacada -->
    <?php if($ticket['solucion']??''): ?>
    <div class="card" style="border:2px solid var(--green)">
      <div style="padding:20px">
        <h3 style="color:var(--green);margin-bottom:12px"><i class="fa-solid fa-circle-check"></i> Solución aplicada por TI</h3>
        <div style="line-height:1.7;white-space:pre-wrap"><?=htmlspecialchars($ticket['solucion'])?></div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Agregar comentario (si está abierto) -->
    <?php if($abierto): ?>
    <div class="card">
      <div style="padding:20px">
        <h3 style="font-size:14px;margin-bottom:12px;color:var(--text-dim)"><i class="fa-solid fa-reply"></i> Agregar información o comentario</h3>
        <form method="POST" action="index.php?page=mis_tickets&action=comentar">
          <input type="hidden" name="id_ticket" value="<?=$ticket['id_ticket']?>">
          <textarea name="comentario" required rows="3" placeholder="¿Tienes información adicional que pueda ayudar al técnico?" style="margin-bottom:12px"></textarea>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Enviar comentario</button>
        </form>
      </div>
    </div>
    <?php endif; ?>

  </div>

  <!-- Panel derecho: info del ticket -->
  <div style="display:flex;flex-direction:column;gap:16px">
    <div class="card">
      <div style="padding:20px">
        <h3 style="font-size:13px;color:var(--text-dim);text-transform:uppercase;letter-spacing:.08em;margin-bottom:16px">Información</h3>
        <div style="display:flex;flex-direction:column;gap:12px;font-size:13px">
          <div><span style="color:var(--text-dim)">Categoría</span><br><strong><?=htmlspecialchars($ticket['categoria']??'')?></strong></div>
          <div><span style="color:var(--text-dim)">Área</span><br><strong><?=htmlspecialchars($ticket['area']??'No especificada')?></strong></div>
          <div><span style="color:var(--text-dim)">Técnico asignado</span><br>
            <?php if($ticket['tecnico_asignado']): ?>
            <strong style="color:var(--accent)"><?=htmlspecialchars($ticket['tecnico_asignado'])?></strong>
            <?php else: ?>
            <span style="color:var(--text-dim)">Pendiente de asignación</span>
            <?php endif; ?>
          </div>
          <?php if($ticket['fecha_resolucion']): ?>
          <div><span style="color:var(--text-dim)">Resuelto el</span><br><strong><?=substr($ticket['fecha_resolucion'],0,10)?></strong></div>
          <?php if($ticket['tiempo_resolucion_min']): ?>
          <div><span style="color:var(--text-dim)">Tiempo de resolución</span><br>
            <strong><?= $ticket['tiempo_resolucion_min']>60 ? round($ticket['tiempo_resolucion_min']/60,1).'h' : $ticket['tiempo_resolucion_min'].'min' ?></strong>
          </div>
          <?php endif; endif; ?>
          <div>
            <span style="color:var(--text-dim);font-size:11px;display:block;margin-bottom:6px">SLA COMPROMETIDO</span>
            <?php
            $slaR=['Crítica'=>'< 30 min','Alta'=>'< 1 hora','Media'=>'< 4 horas','Baja'=>'< 8 horas'];
            $slaS=['Crítica'=>'4 horas','Alta'=>'8–12 h','Media'=>'24–48 h','Baja'=>'3–5 días'];
            $p=$ticket['prioridad']??'Media';
            ?>
            <div style="background:var(--bg-3);border-radius:6px;padding:8px;margin-bottom:4px">
              <div style="font-size:10px;color:var(--text-dim)">Respuesta</div>
              <div style="font-weight:700;color:var(--accent)"><?=$slaR[$p]??'—'?></div>
            </div>
            <div style="background:var(--bg-3);border-radius:6px;padding:8px">
              <div style="font-size:10px;color:var(--text-dim)">Resolución</div>
              <div style="font-weight:700;color:var(--green)"><?=$slaS[$p]??'—'?></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Línea de tiempo del ticket -->
    <div class="card">
      <div style="padding:20px">
        <h3 style="font-size:13px;color:var(--text-dim);text-transform:uppercase;letter-spacing:.08em;margin-bottom:16px">Estado actual</h3>
        <?php
        $estados = ['Nuevo','Asignado','En Proceso','Resuelto','Cerrado'];
        $idx_actual = array_search($ticket['estatus'], $estados);
        $colores = ['badge-blue','badge-blue','badge-yellow','badge-green','badge-gray'];
        foreach($estados as $i=>$est):
          $pasado = $idx_actual !== false && $i <= $idx_actual;
          $actual  = $i === $idx_actual;
        ?>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:<?=$i<count($estados)-1?'0':'0'?>px">
          <div style="display:flex;flex-direction:column;align-items:center">
            <div style="width:20px;height:20px;border-radius:50%;background:<?=$pasado?'var(--green)':'var(--bg-3)'?>;border:2px solid <?=$actual?'var(--green)':'var(--border)'?>;display:flex;align-items:center;justify-content:center">
              <?php if($pasado): ?><i class="fa-solid fa-check" style="font-size:9px;color:#000"></i><?php endif; ?>
            </div>
            <?php if($i<count($estados)-1): ?><div style="width:2px;height:20px;background:<?=$pasado&&$idx_actual>$i?'var(--green)':'var(--bg-3)'?>"></div><?php endif; ?>
          </div>
          <span style="font-size:12px;font-weight:<?=$actual?'700':'400'?>;color:<?=$actual?'var(--green)':'var(--text-dim)'?>"><?=$est?></span>
          <?php if($actual): ?><span style="margin-left:auto;font-size:10px;background:var(--green);color:#000;padding:2px 8px;border-radius:4px">Actual</span><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
