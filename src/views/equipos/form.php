<?php
$isEdit     = isset($equipo);
$pageTitle  = $isEdit ? 'Editar Equipo' : 'Nuevo Equipo';
$breadcrumb = 'Equipos / ' . $pageTitle;
ob_start();
$e = $equipo ?? [];
?>

<div class="page-header">
    <div>
        <h1><?= $isEdit ? 'Editar Equipo <span class="chip">'.htmlspecialchars($e['id_activo']).'</span>' : 'Registrar Nuevo Equipo' ?></h1>
    </div>
    <a href="index.php?page=equipos" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
</div>

<form method="POST" action="index.php?page=equipos&action=<?= $isEdit ? 'update&id='.$e['id_activo'] : 'store' ?>">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-tag"></i> Identificación</span></div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>ID Activo *</label>
                <input type="text" name="id_activo" value="<?= htmlspecialchars($e['id_activo'] ?? '') ?>"
                       placeholder="ACT-001" required <?= $isEdit ? 'readonly' : '' ?>>
            </div>
            <div class="form-group">
                <label>Tipo de Equipo *</label>
                <select name="id_tipo" required>
                    <option value="">Seleccionar...</option>
                    <?php foreach ($this->tipos as $t): ?>
                    <option value="<?= $t['id_tipo'] ?>" <?= ($e['id_tipo'] ?? '') == $t['id_tipo'] ? 'selected' : '' ?>><?= $t['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Marca *</label>
                <input type="text" name="marca" value="<?= htmlspecialchars($e['marca'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Modelo *</label>
                <input type="text" name="modelo" value="<?= htmlspecialchars($e['modelo'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Número de Serie *</label>
                <input type="text" name="numero_serie" value="<?= htmlspecialchars($e['numero_serie'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Etiqueta Física</label>
                <input type="text" name="etiqueta_activo" value="<?= htmlspecialchars($e['etiqueta_activo'] ?? '') ?>">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-microchip"></i> Especificaciones Técnicas</span></div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Procesador</label>
                <input type="text" name="procesador" value="<?= htmlspecialchars($e['procesador'] ?? '') ?>" placeholder="Intel Core i7-12th">
            </div>
            <div class="form-group">
                <label>RAM (GB)</label>
                <input type="number" name="ram_gb" value="<?= htmlspecialchars($e['ram_gb'] ?? '') ?>" min="1">
            </div>
            <div class="form-group">
                <label>Almacenamiento</label>
                <input type="text" name="almacenamiento" value="<?= htmlspecialchars($e['almacenamiento'] ?? '') ?>" placeholder="SSD 512GB">
            </div>
            <div class="form-group">
                <label>Sistema Operativo</label>
                <input type="text" name="sistema_operativo" value="<?= htmlspecialchars($e['sistema_operativo'] ?? '') ?>" placeholder="Windows 11 Pro">
            </div>
            <div class="form-group">
                <label>Monitor</label>
                <input type="text" name="monitor" value="<?= htmlspecialchars($e['monitor'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Periféricos</label>
                <input type="text" name="perifericos" value="<?= htmlspecialchars($e['perifericos'] ?? '') ?>" placeholder="Mouse, Teclado, Webcam">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-user"></i> Asignación y Estado</span></div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Usuario Asignado</label>
                <input type="text" name="usuario_asignado" value="<?= htmlspecialchars($e['usuario_asignado'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Área / Depto.</label>
                <select name="id_area">
                    <option value="">Sin área</option>
                    <?php foreach ($this->areas as $a): ?>
                    <option value="<?= $a['id_area'] ?>" <?= ($e['id_area'] ?? '') == $a['id_area'] ? 'selected' : '' ?>><?= $a['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Ubicación Física</label>
                <input type="text" name="ubicacion_fisica" value="<?= htmlspecialchars($e['ubicacion_fisica'] ?? '') ?>" placeholder="Piso 2 - Oficina TI">
            </div>
            <div class="form-group">
                <label>Estado *</label>
                <select name="id_estado" required>
                    <?php foreach ($this->estados as $s): ?>
                    <option value="<?= $s['id_estado'] ?>" <?= ($e['id_estado'] ?? 1) == $s['id_estado'] ? 'selected' : '' ?>><?= $s['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-receipt"></i> Compra y Garantía</span></div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Fecha de Compra</label>
                <input type="date" name="fecha_compra" value="<?= htmlspecialchars($e['fecha_compra'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Garantía hasta</label>
                <input type="date" name="garantia_hasta" value="<?= htmlspecialchars($e['garantia_hasta'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Proveedor</label>
                <select name="id_proveedor">
                    <option value="">Sin proveedor</option>
                    <?php foreach ($this->proveedores as $p): ?>
                    <option value="<?= $p['id_proveedor'] ?>" <?= ($e['id_proveedor'] ?? '') == $p['id_proveedor'] ? 'selected' : '' ?>><?= $p['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Costo ($)</label>
                <input type="number" name="costo" value="<?= htmlspecialchars($e['costo'] ?? '') ?>" step="0.01" min="0">
            </div>
            <div class="form-group full">
                <label>Observaciones</label>
                <textarea name="observaciones"><?= htmlspecialchars($e['observaciones'] ?? '') ?></textarea>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-8" style="justify-content:flex-end; margin-bottom: 24px;">
    <a href="index.php?page=equipos" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-floppy-disk"></i> <?= $isEdit ? 'Guardar cambios' : 'Registrar equipo' ?>
    </button>
</div>
</form>

<?php
$content = ob_get_clean();
require SRC_PATH . '/views/layouts/main.php';
