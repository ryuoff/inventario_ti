<?php
$isEdit    = !empty($mant['id_mantenimiento']);
$pageTitle = $isEdit ? 'Editar Mantenimiento' : 'Nuevo Mantenimiento';
$breadcrumb= 'Mantenimiento / ' . $pageTitle;

// Detectar si el técnico guardado es interno (existe en $tecnicos)
$tecnicoGuardado = $mant['tecnico'] ?? '';
$esInterno       = in_array($tecnicoGuardado, $tecnicos ?? []);
$tipoServicio    = $isEdit ? ($esInterno ? 'interno' : 'externo') : 'interno';

ob_start();
?>

<div class="page-header">
    <div><h1><?= $pageTitle ?></h1></div>
    <a href="index.php?page=mantenimiento" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

<form method="POST" action="index.php?page=mantenimiento&action=<?= $isEdit ? 'update&id='.$mant['id_mantenimiento'] : 'store' ?>">
<div class="card"><div class="card-body"><div class="form-grid">

  <!-- Equipo -->
  <div class="form-group">
    <label>Equipo *</label>
    <select name="id_activo" required>
      <option value="">Seleccionar...</option>
      <?php foreach($equipos as $e): ?>
      <option value="<?= $e['id_activo'] ?>" <?= ($mant['id_activo']??'')===$e['id_activo']?'selected':'' ?>>
        <?= htmlspecialchars($e['id_activo'].' — '.$e['nombre']) ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- Tipo -->
  <div class="form-group">
    <label>Tipo *</label>
    <select name="tipo" id="tipoSelect">
      <?php foreach(['Correctivo','Actualización','Limpieza','Garantía','Predictivo'] as $t): ?>
      <option value="<?= $t ?>" <?= ($mant['tipo']??'')===$t?'selected':'' ?>><?= $t ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <!-- Tipo de servicio: Interno / Externo -->
  <div class="form-group" style="grid-column:1/-1">
    <label>Tipo de servicio *</label>
    <div style="display:flex;gap:10px;margin-top:2px">

      <label id="btnInterno" style="
          flex:1;display:flex;align-items:center;gap:10px;
          padding:12px 16px;border-radius:var(--radius-lg);cursor:pointer;
          border:2px solid <?= $tipoServicio==='interno' ? 'var(--accent)' : 'var(--border)' ?>;
          background:<?= $tipoServicio==='interno' ? 'rgba(0,212,255,.07)' : 'var(--bg-3)' ?>;
          transition:all .2s">
        <input type="radio" name="tipo_servicio" value="interno" id="radioInterno"
               <?= $tipoServicio==='interno' ? 'checked' : '' ?>
               style="accent-color:var(--accent);width:16px;height:16px;flex-shrink:0">
        <div>
          <div style="font-size:13px;font-weight:600;color:var(--text)">
            <i class="fa-solid fa-user-gear" style="color:var(--accent);margin-right:6px"></i>
            Técnico interno
          </div>
          <div style="font-size:11px;color:var(--text-muted);margin-top:2px">
            Personal propio del equipo TI
          </div>
        </div>
      </label>

      <label id="btnExterno" style="
          flex:1;display:flex;align-items:center;gap:10px;
          padding:12px 16px;border-radius:var(--radius-lg);cursor:pointer;
          border:2px solid <?= $tipoServicio==='externo' ? 'var(--orange)' : 'var(--border)' ?>;
          background:<?= $tipoServicio==='externo' ? 'rgba(227,179,65,.07)' : 'var(--bg-3)' ?>;
          transition:all .2s">
        <input type="radio" name="tipo_servicio" value="externo" id="radioExterno"
               <?= $tipoServicio==='externo' ? 'checked' : '' ?>
               style="accent-color:var(--orange);width:16px;height:16px;flex-shrink:0">
        <div>
          <div style="font-size:13px;font-weight:600;color:var(--text)">
            <i class="fa-solid fa-truck-ramp-box" style="color:var(--orange);margin-right:6px"></i>
            Proveedor externo
          </div>
          <div style="font-size:11px;color:var(--text-muted);margin-top:2px">
            Empresa o técnico tercero
          </div>
        </div>
      </label>

    </div>
  </div>

  <!-- BLOQUE INTERNO -->
  <div id="bloqueInterno" style="display:<?= $tipoServicio==='interno' ? 'contents' : 'none' ?>">
    <div class="form-group">
      <label>Técnico *</label>
      <select name="tecnico" id="selectTecnicoInterno">
        <option value="">Seleccionar técnico...</option>
        <?php foreach($tecnicos ?? [] as $tec): ?>
        <option value="<?= htmlspecialchars($tec) ?>"
                <?= $tecnicoGuardado===$tec && $esInterno ? 'selected' : '' ?>>
          <?= htmlspecialchars($tec) ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <!-- Hidden para enviar el valor del técnico interno -->
    <input type="hidden" name="tecnico_hidden_interno" id="hiddenTecnicoInterno"
           value="<?= $esInterno ? htmlspecialchars($tecnicoGuardado) : '' ?>">
  </div>

  <!-- BLOQUE EXTERNO -->
  <div id="bloqueExterno" style="display:<?= $tipoServicio==='externo' ? 'contents' : 'none' ?>">
    <div class="form-group">
      <label>Nombre del técnico / contacto</label>
      <input type="text" name="tecnico_externo" id="inputTecnicoExterno"
             value="<?= !$esInterno ? htmlspecialchars($tecnicoGuardado) : '' ?>"
             placeholder="Ej: Juan Pérez — TechServ S.A.">
    </div>
    <div class="form-group">
      <label>Proveedor de servicio</label>
      <input type="text" name="proveedor_servicio"
             value="<?= htmlspecialchars($mant['proveedor_servicio']??'') ?>"
             placeholder="Ej: Dell México, HP Direct...">
    </div>
    <div class="form-group">
      <label>Costo</label>
      <div style="position:relative">
        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-dim);font-size:13px">$</span>
        <input type="number" name="costo"
               value="<?= $mant['costo']??0 ?>" step="0.01" min="0"
               style="padding-left:24px">
      </div>
    </div>
  </div>

  <!-- Fecha inicio -->
  <div class="form-group">
    <label>Fecha Programada *</label>
    <input type="date" name="fecha_inicio"
           value="<?= $mant['fecha_inicio']??date('Y-m-d') ?>"
           min="<?= date('Y-m-d') ?>" required>
  </div>

  <?php if($isEdit): ?>
  <div class="form-group">
    <label>Fecha Fin</label>
    <input type="date" name="fecha_fin" value="<?= $mant['fecha_fin']??'' ?>">
  </div>
  <?php endif; ?>

  <!-- Estatus calculado automáticamente por el semáforo - solo informativo en edición -->
  <?php if($isEdit && !empty($mant['estatus'])): ?>
  <div class="form-group">
    <label>Estatus actual</label>
    <div style="padding:8px 12px;background:var(--bg-3);border-radius:var(--radius);border:1px solid var(--border);font-size:13px;color:var(--text-muted)">
      <i class="fa-solid fa-circle-info" style="color:var(--accent);margin-right:6px"></i>
      <strong style="color:var(--text)"><?= htmlspecialchars($mant['estatus']) ?></strong>
      &nbsp;— Se recalcula automáticamente al guardar según la fecha programada.
    </div>
  </div>
  <?php endif; ?>

  <!-- Motivo / Descripción — span full -->
  <div class="form-group full">
    <label>Motivo *</label>
    <div id="tipoContexto" style="
        display:flex;align-items:center;gap:8px;
        margin-bottom:8px;padding:8px 12px;
        background:var(--bg-3);border-radius:var(--radius);
        border-left:3px solid var(--accent);
        font-size:12px;color:var(--text-muted);transition:border-color .2s,opacity .2s">
      <i id="tipoIcono" class="fa-solid fa-wrench" style="color:var(--accent);font-size:13px;flex-shrink:0"></i>
      <span id="tipoEnfoque"></span>
    </div>
    <textarea name="descripcion" id="motivoTextarea" rows="4" required
              style="resize:vertical"><?= htmlspecialchars($mant['descripcion']??'') ?></textarea>
  </div>

</div></div></div>

<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=mantenimiento" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary">
    <i class="fa-solid fa-floppy-disk"></i> <?= $isEdit ? 'Guardar' : 'Registrar' ?>
  </button>
</div>
</form>

<script>
// ── Datos por tipo ───────────────────────────────────────────
var TIPOS = {
  'Correctivo':    { icono:'fa-triangle-exclamation', color:'var(--red)',    enfoque:'Falla activa — Diagnóstico inmediato',                   ejemplos:['El equipo presenta pantalla azul (BSOD) tras 10 minutos de uso.','Falla física: puerto USB roto por impacto.','El sistema no enciende al presionar el botón de encendido.'] },
  'Actualización': { icono:'fa-arrow-up-right-dots',  color:'var(--accent)', enfoque:'Obsolescencia o requerimiento técnico — Mejora de rendimiento', ejemplos:['Capacidad de disco insuficiente para la nueva base de datos.','Requerimiento: aumentar RAM a 16GB para correr entorno de desarrollo.','Actualización de firmware a la versión más reciente.'] },
  'Limpieza':      { icono:'fa-broom',                color:'var(--green)',  enfoque:'Mantenimiento físico — Higiene y flujo de aire',           ejemplos:['Acumulación excesiva de polvo en rejillas de ventilación.','Limpieza semestral para evitar sobrecalentamiento.','Pasta térmica degradada, temperatura elevada en reposo.'] },
  'Garantía':      { icono:'fa-shield-halved',        color:'var(--purple)', enfoque:'Defecto de origen — Reclamación al proveedor',             ejemplos:['Píxeles muertos detectados a los 15 días de compra.','Batería no retiene carga tras primer ciclo de uso.','Teclado con teclas que no responden desde la entrega.'] },
  'Predictivo':    { icono:'fa-chart-line',           color:'var(--yellow)', enfoque:'Alerta de salud del sistema — Prevención basada en datos', ejemplos:['S.M.A.R.T.: disco duro reporta sectores dañados en aumento.','Procesador alcanzó 95°C bajo carga normal.','Batería al 71% de capacidad original tras 18 meses de uso.'] }
};

var tipoSelect  = document.getElementById('tipoSelect');
var textarea    = document.getElementById('motivoTextarea');
var contexto    = document.getElementById('tipoContexto');
var iconoEl     = document.getElementById('tipoIcono');
var enfoqueEl   = document.getElementById('tipoEnfoque');

function actualizarTipo(tipo, animar) {
  var info = TIPOS[tipo]; if(!info) return;
  iconoEl.className = 'fa-solid ' + info.icono;
  iconoEl.style.color = info.color;
  enfoqueEl.textContent = info.enfoque;
  contexto.style.borderLeftColor = info.color;
  var idx = Math.floor(Math.random() * info.ejemplos.length);
  textarea.placeholder = 'Ej: ' + info.ejemplos[idx];
  if (animar) {
    contexto.style.opacity = '0'; contexto.style.transform = 'translateY(-4px)';
    contexto.style.transition = 'opacity .2s,transform .2s';
    setTimeout(function(){ contexto.style.opacity='1'; contexto.style.transform='translateY(0)'; }, 50);
  }
}
actualizarTipo(tipoSelect.value, false);
tipoSelect.addEventListener('change', function(){ actualizarTipo(this.value, true); });

// ── Interno / Externo ────────────────────────────────────────
var radioInterno  = document.getElementById('radioInterno');
var radioExterno  = document.getElementById('radioExterno');
var btnInterno    = document.getElementById('btnInterno');
var btnExterno    = document.getElementById('btnExterno');
var bloqueInterno = document.getElementById('bloqueInterno');
var bloqueExterno = document.getElementById('bloqueExterno');
var selTecInt     = document.getElementById('selectTecnicoInterno');
var inpTecExt     = document.getElementById('inputTecnicoExterno');
var hiddenInt     = document.getElementById('hiddenTecnicoInterno');

function aplicarModo(modo) {
  var esInt = modo === 'interno';

  // Mostrar/ocultar bloques (display:contents para que el grid funcione)
  bloqueInterno.style.display = esInt ? 'contents' : 'none';
  bloqueExterno.style.display = esInt ? 'none' : 'contents';

  // Estilo de los botones radio
  btnInterno.style.borderColor  = esInt ? 'var(--accent)' : 'var(--border)';
  btnInterno.style.background   = esInt ? 'rgba(0,212,255,.07)' : 'var(--bg-3)';
  btnExterno.style.borderColor  = !esInt ? 'var(--orange)' : 'var(--border)';
  btnExterno.style.background   = !esInt ? 'rgba(227,179,65,.07)' : 'var(--bg-3)';

  // Manejo de required para que el form valide correctamente
  if (esInt) {
    selTecInt.required = true;
    inpTecExt.removeAttribute('required');
  } else {
    selTecInt.required = false;
    inpTecExt.removeAttribute('required');
  }
}

// Sincronizar el select interno con el hidden (que es el que realmente se envía como "tecnico")
selTecInt.addEventListener('change', function(){
  hiddenInt.value = this.value;
});

// Antes de submit: copiar el valor correcto al campo "tecnico" real
document.querySelector('form').addEventListener('submit', function(){
  // El controller espera $_POST['tecnico'] — lo ponemos según modo
  var modoActual = radioInterno.checked ? 'interno' : 'externo';
  if (modoActual === 'interno') {
    // renombrar: el select interno tiene name="tecnico"
    selTecInt.name = 'tecnico';
    inpTecExt.name = '_tecnico_ext_unused';
  } else {
    inpTecExt.name = 'tecnico';
    selTecInt.name = '_tecnico_int_unused';
  }
});

radioInterno.addEventListener('change', function(){ if(this.checked) aplicarModo('interno'); });
radioExterno.addEventListener('change', function(){ if(this.checked) aplicarModo('externo'); });

// Inicializar con valor actual
aplicarModo('<?= $tipoServicio ?>');
</script>

<?php $content = ob_get_clean(); require SRC_PATH . '/views/layouts/main.php';
