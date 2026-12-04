<?php $pageTitle='Nuevo Préstamo'; $breadcrumb='Préstamos / Nuevo'; ob_start(); ?>
<div class="page-header"><div><h1>Nuevo Préstamo</h1></div><a href="index.php?page=prestamos" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
<form method="POST" action="index.php?page=prestamos&action=store">
<div class="card"><div class="card-body"><div class="form-grid">
  <div class="form-group"><label>Equipo (Disponibles) *</label>
    <select name="id_activo" required><option value="">Seleccionar...</option>
    <?php if(empty($equipos)): ?><option disabled>— Sin equipos disponibles —</option>
    <?php else: foreach($equipos as $e): ?><option value="<?=$e['id_activo']?>"><?=htmlspecialchars($e['id_activo'].' — '.$e['nombre'])?></option><?php endforeach; endif; ?>
    </select>
  </div>
  <div class="form-group"><label>Solicitante *</label><input type="text" name="solicitante" required></div>
  <div class="form-group"><label>Área</label>
    <select name="id_area"><option value="">Sin área</option>
    <?php foreach($areas??[] as $a): ?><option value="<?=$a['id_area']?>"><?=htmlspecialchars($a['nombre'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Fecha Devolución Esperada *</label><input type="date" name="fecha_devolucion_esperada" required></div>
  <div class="form-group full"><label>Propósito</label><textarea name="proposito" placeholder="¿Para qué se solicita el equipo?"></textarea></div>
  <div class="form-group full"><label>Observaciones</label><textarea name="observaciones"></textarea></div>
</div></div></div>
<div class="d-flex gap-8" style="justify-content:flex-end;margin-bottom:24px">
  <a href="index.php?page=prestamos" class="btn btn-secondary">Cancelar</a>
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Registrar préstamo</button>
</div></form>
<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
