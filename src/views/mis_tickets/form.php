<?php $pageTitle='Nueva Solicitud de Soporte'; $breadcrumb='Mis Tickets / Nueva Solicitud'; ob_start(); ?>

<div class="page-header">
  <div><h1><i class="fa-solid fa-headset" style="color:var(--accent)"></i> Solicitar Soporte</h1>
    <p style="color:var(--text-dim)">El equipo de TI atenderá tu solicitud según prioridad</p>
  </div>
  <a href="index.php?page=mis_tickets" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
</div>

<form method="POST" action="index.php?page=mis_tickets&action=store">
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start">

  <!-- Formulario principal -->
  <div class="card">
    <div class="card-body" style="padding:24px">
      <div class="form-group" style="margin-bottom:20px">
        <label style="font-size:14px;font-weight:600">¿Cuál es el problema? *</label>
        <input type="text" name="titulo" required maxlength="200"
               placeholder="Ej: Mi laptop no enciende, No tengo acceso a internet..."
               style="font-size:15px;padding:12px 16px">
        <small style="color:var(--text-dim)">Describe brevemente el problema en una línea</small>
      </div>

      <div class="form-group" style="margin-bottom:20px">
        <label style="font-size:14px;font-weight:600">Describe con detalle *</label>
        <textarea name="descripcion" required rows="6"
                  placeholder="Explica qué pasó, desde cuándo ocurre, qué intentaste hacer para solucionarlo, si hay mensajes de error, etc."
                  style="resize:vertical;padding:12px 16px;font-size:14px"></textarea>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="form-group">
          <label style="font-size:14px;font-weight:600">Tipo de problema *</label>
          <select name="id_categoria" required>
            <option value="">Seleccionar...</option>
            <?php foreach($categorias as $c): ?>
            <option value="<?=$c['id_categoria']?>"><?=htmlspecialchars($c['nombre'])?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label style="font-size:14px;font-weight:600">Área / Departamento</label>
          <select name="id_area">
            <option value="">Sin especificar</option>
            <?php foreach($areas as $a): ?>
            <option value="<?=$a['id_area']?>"><?=htmlspecialchars($a['nombre'])?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>
  </div>

  <!-- Panel derecho: prioridad + info -->
  <div style="display:flex;flex-direction:column;gap:16px">
    <div class="card">
      <div style="padding:20px">
        <label style="font-size:14px;font-weight:600;display:block;margin-bottom:12px">¿Qué tan urgente es?</label>
        <div style="display:flex;flex-direction:column;gap:10px">
          <?php
          $prioridades=[
            'Baja'   =>['color'=>'#8b949e','icon'=>'fa-clock',             'resp'=>'< 8 horas',  'resol'=>'3–5 días',   'desc'=>'Dudas, cambios o nuevos accesos'],
            'Media'  =>['color'=>'#e3b341','icon'=>'fa-circle-exclamation','resp'=>'< 4 horas',  'resol'=>'24–48 h',    'desc'=>'Problema que afecta tu flujo de trabajo'],
            'Alta'   =>['color'=>'#ff7b00','icon'=>'fa-triangle-exclamation','resp'=>'< 1 hora', 'resol'=>'8–12 horas', 'desc'=>'Tu departamento no puede trabajar'],
            'Crítica'=>['color'=>'#f85149','icon'=>'fa-fire',              'resp'=>'< 30 min',   'resol'=>'4 horas',    'desc'=>'Sistema caído, nadie puede trabajar'],
          ];
          foreach($prioridades as $val=>$cfg):
          ?>
          <label style="display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:8px;border:1px solid var(--border);cursor:pointer;transition:.15s"
                 onmouseover="this.style.borderColor='<?=$cfg['color']?>'" onmouseout="this.style.borderColor='var(--border)'">
            <input type="radio" name="prioridad" value="<?=$val?>" <?=$val==='Media'?'checked':''?> style="accent-color:<?=$cfg['color']?>">
            <i class="fa-solid <?=$cfg['icon']?>" style="color:<?=$cfg['color']?>;width:16px;text-align:center"></i>
            <div>
              <div style="font-size:13px;font-weight:600;color:<?=$cfg['color']?>"><?=$val?></div>
              <div style="font-size:11px;color:var(--text-dim)"><?=$cfg['desc']?></div>
            </div>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="card" style="border-left:3px solid var(--accent)">
      <div style="padding:16px;font-size:12px;color:var(--text-dim);line-height:1.8">
        <strong style="color:var(--text);display:block;margin-bottom:8px"><i class="fa-solid fa-lightbulb" style="color:var(--yellow)"></i> Tips para una respuesta rápida</strong>
        ✅ Incluye el número de tu equipo (etiqueta física)<br>
        ✅ Menciona si hay mensajes de error<br>
        ✅ Di desde cuándo ocurre<br>
        ✅ Indica si afecta a más personas
      </div>
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;font-size:15px;font-weight:600">
      <i class="fa-solid fa-paper-plane"></i> Enviar solicitud
    </button>
    <a href="index.php?page=mis_tickets" class="btn btn-secondary" style="width:100%;text-align:center">Cancelar</a>
  </div>

</div>
</form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
