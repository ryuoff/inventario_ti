<?php $pageTitle='Mi Portal'; $breadcrumb='Mi Portal'; ob_start(); ?>

<div class="page-header">
  <div>
    <h1>Bienvenido, <?=htmlspecialchars(explode(' ',Auth::user()['nombre'])[0])?> 👋</h1>
    <p style="color:var(--text-dim)">Portal de soporte de TI</p>
  </div>
  <div class="page-actions">
    <a href="index.php?page=mis_tickets&action=create" class="btn btn-primary" style="font-size:15px;padding:12px 24px">
      <i class="fa-solid fa-headset"></i> Solicitar soporte
    </a>
  </div>
</div>

<!-- Stats -->
<div class="dash-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
  <div class="card" style="border-top:3px solid var(--accent)">
    <div style="padding:20px;text-align:center">
      <div style="font-size:36px;font-weight:700;color:var(--accent)"><?=$stats['total']?></div>
      <div style="color:var(--text-dim);font-size:13px;margin-top:4px">TICKETS TOTALES</div>
    </div>
  </div>
  <div class="card" style="border-top:3px solid var(--yellow)">
    <div style="padding:20px;text-align:center">
      <div style="font-size:36px;font-weight:700;color:var(--yellow)"><?=$stats['abiertos']?></div>
      <div style="color:var(--text-dim);font-size:13px;margin-top:4px">EN PROCESO</div>
    </div>
  </div>
  <div class="card" style="border-top:3px solid var(--green)">
    <div style="padding:20px;text-align:center">
      <div style="font-size:36px;font-weight:700;color:var(--green)"><?=$stats['resueltos']?></div>
      <div style="color:var(--text-dim);font-size:13px;margin-top:4px">RESUELTOS</div>
    </div>
  </div>
</div>

<!-- Mis tickets recientes -->
<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="fa-solid fa-ticket"></i> Mis tickets recientes</span>
    <a href="index.php?page=mis_tickets" class="btn btn-sm btn-secondary">Ver todos</a>
  </div>
  <?php if(empty($mis_tickets)): ?>
  <div class="empty-state" style="padding:60px">
    <i class="fa-solid fa-headset" style="font-size:48px;color:var(--text-dim);margin-bottom:16px;display:block"></i>
    <p style="font-size:16px;margin-bottom:8px">¿Tienes algún problema técnico?</p>
    <p style="color:var(--text-dim);margin-bottom:20px">El equipo de TI está aquí para ayudarte</p>
    <a href="index.php?page=mis_tickets&action=create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Crear mi primer ticket</a>
  </div>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Folio</th><th>Asunto</th><th>Prioridad</th><th>Estatus</th><th>Fecha</th><th></th></tr></thead>
    <tbody>
    <?php
    $sCls=['Abierto'=>'badge-blue','Nuevo'=>'badge-blue','En Proceso'=>'badge-yellow','Asignado'=>'badge-yellow','Resuelto'=>'badge-green','Cerrado'=>'badge-gray','Cancelado'=>'badge-gray'];
    $pCls=['Crítica'=>'badge-red','Alta'=>'badge-orange','Media'=>'badge-yellow','Baja'=>'badge-gray'];
    foreach($mis_tickets as $t): ?>
    <tr>
      <td><span class="chip"><?=htmlspecialchars($t['folio'])?></span></td>
      <td style="max-width:300px"><?=htmlspecialchars(mb_substr($t['titulo'],0,60))?></td>
      <td><span class="badge <?=$pCls[$t['prioridad']]??'badge-gray'?>"><?=$t['prioridad']?></span></td>
      <td><span class="badge <?=$sCls[$t['estatus']]??'badge-gray'?>"><?=$t['estatus']?></span></td>
      <td class="text-mono text-muted" style="font-size:11px"><?=substr($t['fecha_apertura'],0,10)?></td>
      <td><a href="index.php?page=mis_tickets&action=ver&id=<?=$t['id_ticket']?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-eye"></i></a></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>

<!-- Información de ayuda -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:0">
  <div class="card" style="border-left:3px solid var(--accent)">
    <div style="padding:20px">
      <h3 style="font-size:14px;margin-bottom:12px;color:var(--accent)"><i class="fa-solid fa-circle-question"></i> ¿Cuándo crear un ticket?</h3>
      <ul style="color:var(--text-dim);font-size:13px;line-height:1.8;list-style:none;padding:0">
        <li>🖥️ Mi equipo no enciende o tiene fallas</li>
        <li>🌐 No tengo acceso a internet o sistemas</li>
        <li>🖨️ La impresora no funciona</li>
        <li>🔑 Olvidé mi contraseña o no puedo entrar</li>
        <li>📧 Problemas con el correo corporativo</li>
        <li>💾 Necesito instalar un programa</li>
      </ul>
    </div>
  </div>
  <div class="card" style="border-left:3px solid var(--green)">
    <div style="padding:20px">
      <h3 style="font-size:14px;margin-bottom:12px;color:var(--green)"><i class="fa-solid fa-gauge"></i> Niveles de servicio</h3>
      <table style="font-size:11px;width:100%;border-collapse:collapse">
        <thead><tr>
          <th style="text-align:left;color:var(--text-dim);padding:3px 0;border-bottom:1px solid var(--border)">Prioridad</th>
          <th style="text-align:center;color:var(--text-dim);padding:3px 0;border-bottom:1px solid var(--border)">Respuesta</th>
          <th style="text-align:center;color:var(--text-dim);padding:3px 0;border-bottom:1px solid var(--border)">Resolución</th>
        </tr></thead>
        <tbody>
          <tr><td style="padding:5px 0"><span class="badge badge-red" style="font-size:9px">P1 Crítica</span></td><td style="text-align:center;color:var(--red);font-weight:600">&lt;30 min</td><td style="text-align:center">4 horas</td></tr>
          <tr><td style="padding:5px 0"><span class="badge badge-orange" style="font-size:9px">P2 Alta</span></td><td style="text-align:center;color:var(--orange);font-weight:600">&lt;1 hora</td><td style="text-align:center">8–12 h</td></tr>
          <tr><td style="padding:5px 0"><span class="badge badge-yellow" style="font-size:9px">P3 Media</span></td><td style="text-align:center;color:var(--yellow);font-weight:600">&lt;4 horas</td><td style="text-align:center">24–48 h</td></tr>
          <tr><td style="padding:5px 0"><span class="badge badge-gray" style="font-size:9px">P4 Baja</span></td><td style="text-align:center;color:var(--text-dim);font-weight:600">&lt;8 horas</td><td style="text-align:center">3–5 días</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
