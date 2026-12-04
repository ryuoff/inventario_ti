<?php
$pageTitle = isset($programa['id']) ? 'Editar Programa' : 'Nuevo Programa';
$breadcrumb = 'Mantenimiento / Programados / '.($programa['id']??'Nuevo');
$isEdit = !empty($programa['id']);
ob_start();
$meses=['1'=>'Enero','2'=>'Febrero','3'=>'Marzo','4'=>'Abril','5'=>'Mayo','6'=>'Junio','7'=>'Julio','8'=>'Agosto','9'=>'Septiembre','10'=>'Octubre','11'=>'Noviembre','12'=>'Diciembre'];
?>

<div class="page-header">
  <div>
    <h1><?=$isEdit?'Editar programa':'Nuevo programa de mantenimiento'?></h1>
    <p style="color:var(--text-dim)"><?=$isEdit?'Modifica la configuración del programa':'Define la frecuencia, equipos y responsable'?></p>
  </div>
  <a href="index.php?page=mant_programado" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
</div>

<form method="POST" action="index.php?page=mant_programado&action=<?=$isEdit?'update&id='.$programa['id']:'store'?>">
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start">

  <div style="display:flex;flex-direction:column;gap:16px">

    <!-- Info general -->
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fa-solid fa-info-circle"></i> Información general</span></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:16px">
        <div class="form-group">
          <label>Nombre del programa *</label>
          <input type="text" name="nombre" required maxlength="200"
                 value="<?=htmlspecialchars($programa['nombre']??'')?>"
                 placeholder="Ej: Mantenimiento preventivo anual — Servidores">
        </div>
        <div class="form-group">
          <label>Descripción</label>
          <textarea name="descripcion" rows="3" placeholder="Actividades a realizar, alcance, etc."><?=htmlspecialchars($programa['descripcion']??'')?></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
          <div class="form-group">
            <label>Tipo *</label>
            <select name="tipo">
              <?php foreach(['Preventivo','Correctivo','Actualización','Limpieza','Predictivo'] as $t): ?>
              <option value="<?=$t?>" <?=($programa['tipo']??'Preventivo')===$t?'selected':''?>><?=$t?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Costo estimado ($)</label>
            <input type="number" name="costo_estimado" min="0" step="0.01"
                   value="<?=$programa['costo_estimado']??0?>">
          </div>
        </div>
        <div class="form-group">
          <label>Notas adicionales</label>
          <textarea name="notas" rows="2" placeholder="Proveedores recomendados, herramientas necesarias..."><?=htmlspecialchars($programa['notas']??'')?></textarea>
        </div>
        <?php if($isEdit): ?>
        <div class="form-group" style="display:flex;align-items:center;gap:10px">
          <input type="checkbox" name="activo" id="activo" value="1" style="width:auto" <?=($programa['activo']??1)?'checked':''?>>
          <label for="activo" style="margin:0;font-weight:normal">Programa activo</label>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Equipos -->
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-computer"></i> Equipos incluidos</span>
        <span class="text-muted" style="font-size:12px">Opcional — deja vacío para aplicar a todos</span>
      </div>
      <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:8px;max-height:250px;overflow-y:auto">
          <?php foreach($equipos as $eq):
            $sel = in_array($eq['id_activo'], $equipos_sel??[]);
          ?>
          <label style="display:flex;align-items:center;gap:8px;padding:6px 8px;border:1px solid var(--border);border-radius:6px;cursor:pointer;font-size:12px;<?=$sel?'border-color:var(--accent);background:rgba(0,212,255,.05)':''?>">
            <input type="checkbox" name="equipos[]" value="<?=$eq['id_activo']?>" <?=$sel?'checked':''?> style="width:auto">
            <?=htmlspecialchars($eq['nombre'])?>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>

  <!-- Panel derecho -->
  <div style="display:flex;flex-direction:column;gap:16px">

    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fa-solid fa-rotate"></i> Frecuencia</span></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:14px">
        <div class="form-group">
          <label>Repetición *</label>
          <select name="frecuencia" id="frecSelect">
            <?php foreach(['Mensual','Trimestral','Semestral','Anual'] as $f): ?>
            <option value="<?=$f?>" <?=($programa['frecuencia']??'Anual')===$f?'selected':''?>><?=$f?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label id="mesLabel">Mes de inicio *</label>
          <select name="mes_programado">
            <?php foreach($meses as $num=>$nom): ?>
            <option value="<?=$num?>" <?=($programa['mes_programado']??1)==$num?'selected':''?>><?=$nom?></option>
            <?php endforeach; ?>
          </select>
          <small style="color:var(--text-dim);font-size:11px" id="mesHelper">Para frecuencia anual: mes en que se ejecuta</small>
        </div>
        <div class="form-group">
          <label style="display:block;margin-bottom:8px">Día del mes *</label>
          <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px" id="diaGrid">
            <?php $diaActual=(int)($programa['dia_programado']??1); ?>
            <?php for($d=1;$d<=31;$d++): ?>
            <input type="radio" name="dia_programado" value="<?=$d?>" id="dia<?=$d?>" <?=$diaActual===$d?'checked':'' ?> style="display:none">
            <label for="dia<?=$d?>" class="dia-btn" data-d="<?=$d?>"
                   style="text-align:center;padding:7px 2px;border-radius:6px;font-size:12px;cursor:pointer;
                          border:1px solid var(--border);background:var(--bg-3);display:block;
                          <?=$diaActual===$d?'border-color:var(--accent);background:rgba(0,212,255,.15);color:var(--accent);font-weight:700':'' ?>"><?=$d?></label>
            <?php endfor; ?>
          </div>
          <small style="color:var(--text-dim);font-size:11px;margin-top:6px;display:block">
            Día seleccionado: <strong id="diaTexto"><?=$diaActual?> de cada mes programado</strong>
          </small>
        </div>
        <script>
        document.querySelectorAll('.dia-btn').forEach(btn => {
          btn.addEventListener('click', function() {
            document.querySelectorAll('.dia-btn').forEach(b => {
              b.style.borderColor='var(--border)'; b.style.background='var(--bg-3)';
              b.style.color='var(--text)'; b.style.fontWeight='400';
            });
            this.style.borderColor='var(--accent)';
            this.style.background='rgba(0,212,255,.15)';
            this.style.color='var(--accent)';
            this.style.fontWeight='700';
            document.getElementById('diaTexto').textContent = this.dataset.d + ' de cada mes programado';
          });
        });
        </script>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fa-solid fa-user-gear"></i> Responsable</span></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:12px">
        <div class="form-group">
          <label>Técnico responsable</label>
          <select name="tecnico_responsable">
            <option value="">Sin asignar</option>
            <?php foreach($tecnicos as $t): ?>
            <option value="<?=htmlspecialchars($t)?>" <?=($programa['tecnico_responsable']??'')===$t?'selected':''?>><?=htmlspecialchars($t)?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Proveedor externo</label>
          <input type="text" name="proveedor" placeholder="Nombre del proveedor (si aplica)"
                 value="<?=htmlspecialchars($programa['proveedor']??'')?>">
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;font-size:15px">
      <i class="fa-solid <?=$isEdit?'fa-check':'fa-calendar-plus'?>"></i>
      <?=$isEdit?'Guardar cambios':'Crear programa'?>
    </button>
    <a href="index.php?page=mant_programado" class="btn btn-secondary" style="width:100%;text-align:center">Cancelar</a>

  </div>
</div>
</form>

<script>
const frecSelect = document.getElementById('frecSelect');
const mesHelper  = document.getElementById('mesHelper');
const mesLabel   = document.getElementById('mesLabel');
const helpers = {
  'Mensual':    'Se ejecutará todos los meses',
  'Trimestral': 'Mes de inicio del ciclo trimestral',
  'Semestral':  'Mes de inicio del ciclo semestral',
  'Anual':      'Mes en que se ejecuta cada año',
};
frecSelect.addEventListener('change', ()=> {
  mesHelper.textContent = helpers[frecSelect.value] || '';
});
</script>

<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
