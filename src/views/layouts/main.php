<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Inventario TI' ?> — <?= APP_NAME ?></title>
    <meta name="description" content="Sistema de gestión de inventario TI">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css">
</head>
<body>

<!-- ═══════════════════ SIDEBAR ═══════════════════ -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <span class="logo-icon"><i class="fa-solid fa-server"></i></span>
            <div class="logo-text">
                <span class="logo-title">Inventario</span>
                <span class="logo-sub">TI Dashboard</span>
            </div>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle" data-tip="Colapsar menú">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <nav class="sidebar-nav">

    <?php if(Auth::hasRole([ROL_CONSULTA])): ?>
        <!-- ── Menú usuario final ── -->
        <div class="nav-section">
            <span class="nav-label">Mi Portal</span>
            <a href="index.php?page=dashboard" class="nav-item <?= ($page??'')==='dashboard'?'active':'' ?>" data-label="Inicio">
                <i class="fa-solid fa-house"></i><span>Inicio</span>
            </a>
            <a href="index.php?page=mis_tickets" class="nav-item <?= ($page??'')==='mis_tickets'?'active':'' ?>" data-label="Mis Tickets">
                <i class="fa-solid fa-ticket"></i><span>Mis Tickets</span>
                <?php try {
                    $db = Database::connect();
                    try {
                        $cT = $db->prepare("SELECT COUNT(*) FROM tickets WHERE id_usuario=? AND estatus NOT IN ('Resuelto','Cerrado','Cancelado')");
                        $cT->execute([Auth::id()]); $cT = (int)$cT->fetchColumn();
                    } catch(Exception $e) {
                        $cT = $db->prepare("SELECT COUNT(*) FROM tickets WHERE solicitante=? AND estatus NOT IN ('Resuelto','Cerrado','Cancelado')");
                        $cT->execute([Auth::user()['nombre']]); $cT = (int)$cT->fetchColumn();
                    }
                    if($cT>0) echo "<span class='badge-count'>$cT</span>";
                } catch(Exception $e) {} ?>
            </a>
            <a href="index.php?page=mis_tickets&action=create" class="nav-item" data-label="Solicitar Soporte">
                <i class="fa-solid fa-plus-circle"></i><span>Solicitar Soporte</span>
            </a>
        </div>

    <?php else: ?>
        <!-- ── Menú admin / técnico ── -->
        <div class="nav-section">
            <span class="nav-label">Principal</span>
            <a href="index.php?page=dashboard" class="nav-item <?= ($page??'')==='dashboard'?'active':'' ?>" data-label="Dashboard">
                <i class="fa-solid fa-gauge-high"></i><span>Dashboard</span>
            </a>
        </div>

        <div class="nav-section">
            <span class="nav-label">Inventario</span>
            <a href="index.php?page=equipos"     class="nav-item <?= ($page??'')==='equipos'?'active':'' ?>"     data-label="Equipos"><i class="fa-solid fa-computer"></i><span>Equipos</span></a>
            <a href="index.php?page=moviles"     class="nav-item <?= ($page??'')==='moviles'?'active':'' ?>"     data-label="Dispositivos Móviles"><i class="fa-solid fa-mobile-screen"></i><span>Dispositivos Móviles</span></a>
            <a href="index.php?page=licencias"   class="nav-item <?= ($page??'')==='licencias'?'active':'' ?>"   data-label="Licencias"><i class="fa-solid fa-key"></i><span>Licencias</span></a>
            <a href="index.php?page=consumibles" class="nav-item <?= ($page??'')==='consumibles'?'active':'' ?>" data-label="Consumibles"><i class="fa-solid fa-boxes-stacked"></i><span>Consumibles</span></a>
        </div>

        <div class="nav-section">
            <span class="nav-label">Infraestructura</span>
            <a href="index.php?page=racks"   class="nav-item <?= ($page??'')==='racks'?'active':'' ?>"   data-label="Rack / Data Center"><i class="fa-solid fa-database"></i><span>Rack / Data Center</span></a>
            <a href="index.php?page=red"     class="nav-item <?= ($page??'')==='red'?'active':'' ?>"     data-label="Red / IPs"><i class="fa-solid fa-network-wired"></i><span>Red / IPs</span></a>
            <a href="index.php?page=backups" class="nav-item <?= ($page??'')==='backups'?'active':'' ?>" data-label="Backups"><i class="fa-solid fa-cloud-arrow-up"></i><span>Backups</span></a>
        </div>

        <div class="nav-section">
            <span class="nav-label">Soporte</span>
            <a href="index.php?page=tickets" class="nav-item <?= ($page??'')==='tickets'?'active':'' ?>" data-label="Tickets">
                <i class="fa-solid fa-ticket"></i><span>Tickets</span>
                <?php try {
                    $cT = Database::connect()->query("SELECT COUNT(*) FROM tickets WHERE estatus NOT IN ('Resuelto','Cerrado','Cancelado')")->fetchColumn();
                    if($cT>0) echo "<span class='badge-count'>$cT</span>";
                } catch(Exception $e) {} ?>
            </a>
            <a href="index.php?page=mantenimiento"   class="nav-item <?= ($page??'')==='mantenimiento'?'active':'' ?>"   data-label="Mantenimiento"><i class="fa-solid fa-screwdriver-wrench"></i><span>Mantenimiento</span></a>
            <a href="index.php?page=mant_programado" class="nav-item <?= ($page??'')==='mant_programado'?'active':'' ?>" data-label="Prog. Anual"><i class="fa-solid fa-calendar-check"></i><span>Prog. Anual</span></a>
            <a href="index.php?page=prestamos"       class="nav-item <?= ($page??'')==='prestamos'?'active':'' ?>"       data-label="Préstamos"><i class="fa-solid fa-hand-holding-box"></i><span>Préstamos</span></a>
        </div>

        <?php if(Auth::hasRole([ROL_ADMIN])): ?>
        <div class="nav-section">
            <span class="nav-label">Seguridad</span>
            <a href="index.php?page=usuarios"  class="nav-item <?= ($page??'')=='usuarios'?'active':'' ?>"  data-label="Usuarios Web"><i class="fa-solid fa-users-gear"></i><span>Usuarios Web</span></a>
            <a href="index.php?page=cuentas"   class="nav-item <?= ($page??'')==='cuentas'?'active':'' ?>"  data-label="Cuentas y Accesos"><i class="fa-solid fa-user-shield"></i><span>Cuentas y Accesos</span></a>
            <a href="index.php?page=auditoria" class="nav-item <?= ($page??'')==='auditoria'?'active':'' ?>" data-label="Auditoría"><i class="fa-solid fa-shield-halved"></i><span>Auditoría</span></a>
        </div>
        <?php endif; ?>

        <div class="nav-section">
            <span class="nav-label">Análisis</span>
            <a href="index.php?page=reportes"  class="nav-item <?= ($page??'')==='reportes'?'active':'' ?>"  data-label="Reportes"><i class="fa-solid fa-chart-bar"></i><span>Reportes</span></a>
            <?php if(Auth::hasRole([ROL_ADMIN])): ?>
            <a href="index.php?page=catalogos" class="nav-item <?= ($page??'')==='catalogos'?'active':'' ?>" data-label="Catálogos"><i class="fa-solid fa-sliders"></i><span>Catálogos</span></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    </nav>

    <!-- Footer del sidebar -->
    <div class="sidebar-footer">
        <div class="user-avatar"><?= strtoupper(substr(Auth::user()['nombre']??'U', 0, 1)) ?></div>
        <div class="user-details">
            <span class="user-name"><?= htmlspecialchars(Auth::user()['nombre']??'') ?></span>
            <span class="user-role"><?= Auth::role()==='consulta' ? 'Usuario' : ucfirst(Auth::role()??'') ?></span>
        </div>
        <a href="index.php?page=logout&action=logout" class="btn-logout" title="Cerrar sesión">
            <i class="fa-solid fa-right-from-bracket"></i>
        </a>
    </div>
</aside>

<!-- ═══════════════════ MAIN CONTENT ═══════════════════ -->
<main class="main-content" id="mainContent">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <button class="btn-menu-mobile" id="menuMobile"><i class="fa-solid fa-bars"></i></button>
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="index.php?page=dashboard">
                    <i class="fa-solid fa-house" style="font-size:11px"></i>
                </a>
                <?php if(!empty($breadcrumb)): ?>
                <span>/</span>
                <span><?= htmlspecialchars($breadcrumb) ?></span>
                <?php endif; ?>
            </nav>
        </div>
        <div class="topbar-right">
            <!-- Acceso rápido búsqueda -->
            <span class="topbar-date" title="Presiona / para buscar">
                <kbd style="background:var(--bg-3);border:1px solid var(--border);border-radius:3px;padding:1px 5px;font-size:10px;font-family:var(--font-mono);color:var(--text-dim)">/</kbd>
                buscar
            </span>
            <!-- Notificaciones -->
            <?php if(Auth::hasRole([ROL_ADMIN, ROL_TECNICO])): ?>
            <?php
            $notifCount = 0;
            $notifItems = [];
            try {
                $db_n = Database::connect();
                $notifItems = $db_n->query(
                    "SELECT id, tipo, titulo, mensaje, creado_en
                     FROM notificaciones WHERE leida=0
                     ORDER BY creado_en DESC LIMIT 10"
                )->fetchAll(PDO::FETCH_ASSOC);
                $notifCount = count($notifItems);
            } catch(Exception $e) { /* tabla aún no creada */ }
            ?>
            <button id="notifBtn" title="Notificaciones"
                    style="background:none;border:none;color:var(--text-muted);font-size:16px;
                           padding:6px 8px;border-radius:var(--radius);cursor:pointer;
                           position:relative;transition:color .15s;line-height:1">
                <i class="fa-solid fa-bell"></i>
                <?php if($notifCount > 0): ?>
                <span style="position:absolute;top:3px;right:3px;width:8px;height:8px;
                             border-radius:50%;background:var(--red);border:2px solid var(--bg-2)"></span>
                <?php endif; ?>
            </button>
            <?php endif; ?>
            <!-- Fecha -->
            <span class="topbar-date"><?= date('d/m/Y H:i') ?></span>
        </div>
    </div>

    <!-- Flash messages -->
    <?php $flash = Auth::getFlash(); if($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>" id="flashMsg" style="margin:16px 24px 0" role="alert">
        <i class="fa-solid <?= $flash['type']==='success' ? 'fa-circle-check' : ($flash['type']==='warning' ? 'fa-triangle-exclamation' : 'fa-circle-xmark') ?>"></i>
        <?= htmlspecialchars($flash['message']) ?>
        <button onclick="this.parentElement.remove()" class="alert-close" aria-label="Cerrar">&times;</button>
    </div>
    <?php endif; ?>

    <!-- Contenido de la página -->
    <div class="page-content">
        <?= $content ?? '' ?>
    </div>

</main>

<script src="<?= BASE_URL ?>/js/app.js"></script>
<?php
$_nJson  = json_encode(array_values($notifItems ?? []), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE);
$_nCount = (int)($notifCount ?? 0);
?>
<script>
(function(){
  var btn = document.getElementById('notifBtn');
  if(!btn) return;

  var DATA  = <?= $_nJson ?>;
  var COUNT = <?= $_nCount ?>;

  var ICONS = {
    'SLA Vencido':              ['fa-clock','#f85149'],
    'Alerta Stock':             ['fa-boxes-stacked','#d29922'],
    'Garantia por Vencer':      ['fa-shield-halved','#e3b341'],
    'Licencia al Limite':       ['fa-key','#a371f7'],
    'Licencia por Vencer':      ['fa-key','#d29922'],
    'Backup Fallido':           ['fa-cloud-arrow-up','#f85149'],
    'Prestamo Vencido':         ['fa-hand-holding-box','#e3b341'],
    'Mantenimiento Programado': ['fa-calendar-check','#00d4ff']
  };

  function ago(s){
    var d=Math.floor((Date.now()-new Date(s))/1000);
    if(d<3600) return 'Hace '+Math.floor(d/60)+' min';
    if(d<86400) return 'Hace '+Math.floor(d/3600)+'h';
    return new Date(s).toLocaleDateString('es-PE');
  }

  function esc(s){ var d=document.createElement('div'); d.textContent=s; return d.innerHTML; }

  // Construir URL de destino según tipo de notificación
  function notifUrl(tipo, refId, refTipo) {
    var map = {
      'ticket':       'index.php?page=tickets&action=show&id=',
      'equipo':       'index.php?page=equipos&action=show&id=',
      'licencia':     'index.php?page=licencias',
      'consumible':   'index.php?page=consumibles',
      'backup':       'index.php?page=backups',
      'mantenimiento':'index.php?page=mantenimiento',
    };
    // Mapeo por tipo de notificación cuando no hay referencia_tipo
    var tipoMap = {
      'SLA Vencido':              'index.php?page=tickets',
      'Alerta Stock':             'index.php?page=consumibles',
      'Garantia por Vencer':      'index.php?page=equipos',
      'Licencia al Limite':       'index.php?page=licencias',
      'Licencia por Vencer':      'index.php?page=licencias',
      'Backup Fallido':           'index.php?page=backups',
      'Prestamo Vencido':         'index.php?page=prestamos',
      'Mantenimiento Programado': 'index.php?page=mant_programado',
    };
    if (refTipo && map[refTipo]) return refId ? map[refTipo]+refId : map[refTipo];
    return tipoMap[tipo] || '';
  }

  // Marcar como leída via AJAX y redirigir
  function markRead(id, url) {
    var fd = new FormData();
    fd.append('id', id);
    fd.append('url', url || '');
    fetch('index.php?page=notificaciones&action=markRead', {method:'POST', body:fd})
      .then(function(r){ return r.json(); })
      .catch(function(){ return {ok:false}; })
      .then(function(d){
        if(d.ok && d.redirect) { window.location.href = d.redirect; }
        else if(d.ok) { close(); }
      });
  }

  function build(){
    var el=document.createElement('div');
    el.id='notifPanel';
    el.setAttribute('style',
      'position:fixed;top:56px;right:16px;width:320px;'+
      'background:#161b22;border:1px solid #30363d;border-radius:10px;'+
      'box-shadow:0 16px 48px rgba(0,0,0,.8);z-index:99999;overflow:hidden;'+
      'animation:nfIn .18s ease');

    /* header */
    var hdr='<div style="padding:12px 16px;border-bottom:1px solid #30363d;'+
      'display:flex;align-items:center;justify-content:space-between">'+
      '<span style="font-size:13px;font-weight:600;color:#e6edf3">'+
      '<i class="fa-solid fa-bell" style="color:#00d4ff;margin-right:6px"></i>Notificaciones'+
      (COUNT>0 ? '<span style="background:#f85149;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:6px">'+COUNT+'</span>' : '')+
      '</span>'+
      '<button id="notifClose" style="background:none;border:none;color:#8b949e;'+
      'cursor:pointer;font-size:18px;line-height:1;padding:2px 4px">&times;</button>'+
      '</div>';

    /* body */
    var body='';
    if(!DATA||DATA.length===0){
      body='<div style="padding:32px 16px;text-align:center;color:#484f58">'+
        '<i class="fa-solid fa-bell-slash" style="font-size:28px;display:block;margin-bottom:10px"></i>'+
        '<span style="font-size:12px">Sin notificaciones pendientes</span></div>';
    } else {
      body='<div style="max-height:360px;overflow-y:auto">';
      DATA.forEach(function(n){
        var ic=ICONS[n.tipo]||['fa-bell','#8b949e'];
        body+='<div class="nf-row" style="display:flex;gap:12px;padding:12px 16px;'+
          'border-bottom:1px solid #21262d;cursor:default">'+
          '<div style="width:32px;height:32px;border-radius:50%;background:rgba(0,0,0,.4);'+
          'display:flex;align-items:center;justify-content:center;flex-shrink:0;color:'+ic[1]+'">'+
          '<i class="fa-solid '+ic[0]+'" style="font-size:13px"></i></div>'+
          '<div style="flex:1;min-width:0">'+
          '<div style="font-size:12px;font-weight:600;color:#e6edf3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">'+esc(n.titulo)+'</div>'+
          '<div style="font-size:11px;color:#8b949e;margin-top:2px;line-height:1.4">'+esc((n.mensaje||'').substring(0,70))+'</div>'+
          '<div style="font-size:10px;color:#484f58;margin-top:4px;font-family:monospace">'+ago(n.creado_en)+'</div>'+
          '</div></div>';
      });
      body+='</div>';
    }

    /* footer */
    var foot='<div style="padding:10px 16px;border-top:1px solid #30363d;text-align:center">'+
      '<a href="index.php?page=notificaciones" style="font-size:12px;color:#00d4ff">Ver historial completo</a>'+
      '</div>';

    el.innerHTML=hdr+body+foot;

    /* hover y clic en filas */
    setTimeout(function(){
      el.querySelectorAll('.nf-row').forEach(function(r){
        r.addEventListener('mouseenter',function(){ r.style.background='#1c2330'; });
        r.addEventListener('mouseleave',function(){ r.style.background=''; });
        r.addEventListener('click',function(e){
          if(e.target.closest('a,button')) return;
          var nid  = r.dataset.nid;
          var nurl = r.dataset.nurl || '';
          if(nid) markRead(nid, nurl);
        });
      });
      var cls=el.querySelector('#notifClose');
      if(cls) cls.addEventListener('click',close);

      // Marcar todas
      var ma=el.querySelector('#notifMarkAll');
      if(ma) ma.addEventListener('click',function(e){
        e.preventDefault();
        var fd=new FormData();
        fetch('index.php?page=notificaciones&action=markAll',{method:'POST',body:fd})
          .then(function(r){return r.json();})
          .then(function(d){ if(d.ok) close(); });
      });
    },0);

    return el;
  }

  function close(){
    var p=document.getElementById('notifPanel'); if(p) p.remove();
  }

  /* keyframe una sola vez */
  if(!document.getElementById('nfStyle')){
    var s=document.createElement('style'); s.id='nfStyle';
    s.textContent='@keyframes nfIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}';
    document.head.appendChild(s);
  }

  btn.addEventListener('click',function(e){
    e.stopPropagation();
    if(document.getElementById('notifPanel')){ close(); return; }
    document.body.appendChild(build());
  });

  document.addEventListener('click',function(e){
    var p=document.getElementById('notifPanel');
    if(p && !p.contains(e.target) && !btn.contains(e.target)) close();
  });

  document.addEventListener('keydown',function(e){
    if(e.key==='Escape') close();
  });
})();
</script>
</body>
</html>
