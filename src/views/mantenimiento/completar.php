<?php
$pageTitle  = 'Reporte de Cierre — '.$mant['folio'];
$breadcrumb = 'Mantenimiento / Reporte de Cierre';
$tipo       = $mant['tipo'] ?? 'Correctivo';

$tipoConfig = [
    'Correctivo'    => ['color'=>'var(--red)',    'icono'=>'fa-triangle-exclamation', 'badge'=>'badge-red'],
    'Actualización' => ['color'=>'var(--accent)',  'icono'=>'fa-arrow-up-right-dots',  'badge'=>'badge-blue'],
    'Limpieza'      => ['color'=>'var(--green)',   'icono'=>'fa-broom',                'badge'=>'badge-green'],
    'Garantía'      => ['color'=>'var(--purple)',  'icono'=>'fa-shield-halved',        'badge'=>'badge-purple'],
    'Predictivo'    => ['color'=>'var(--yellow)',  'icono'=>'fa-chart-line',           'badge'=>'badge-yellow'],
];
$cfg = $tipoConfig[$tipo] ?? $tipoConfig['Correctivo'];

ob_start();
?>

<div class="page-header">
    <div>
        <h1>
            <i class="fa-solid fa-clipboard-check" style="color:var(--green);font-size:19px;margin-right:8px"></i>
            Reporte de Cierre
        </h1>
        <div style="display:flex;align-items:center;gap:10px;margin-top:6px;flex-wrap:wrap">
            <span class="chip"><?= htmlspecialchars($mant['folio']) ?></span>
            <span class="badge <?= $cfg['badge'] ?>">
                <i class="fa-solid <?= $cfg['icono'] ?>" style="font-size:9px"></i>
                <?= $tipo ?>
            </span>
            <span class="text-muted" style="font-size:13px">
                <?= htmlspecialchars(($mant['marca']??'').' '.($mant['modelo']??'')) ?>
                <span class="chip" style="margin-left:4px"><?= $mant['id_activo'] ?></span>
            </span>
        </div>
    </div>
    <a href="index.php?page=mantenimiento" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Cancelar
    </a>
</div>

<!-- Resumen del servicio -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:10px;margin-bottom:20px">
    <?php foreach([
        ['fa-user-gear', 'Técnico',    $mant['tecnico'] ?? '—'],
        ['fa-calendar',  'Programado', $mant['fecha_inicio'] ?? '—'],
        ['fa-align-left','Motivo',     mb_substr($mant['descripcion']??'—', 0, 55)],
    ] as [$ico, $lbl, $val]): ?>
    <div style="background:var(--bg-2);border:1px solid var(--border);border-radius:var(--radius-lg);padding:12px 14px">
        <div style="font-size:10px;color:var(--text-dim);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px">
            <i class="fa-solid <?= $ico ?>" style="color:<?= $cfg['color'] ?>;margin-right:4px"></i><?= $lbl ?>
        </div>
        <div style="font-size:12px;font-weight:500;color:var(--text);line-height:1.4"><?= htmlspecialchars($val) ?></div>
    </div>
    <?php endforeach; ?>
</div>

<form method="POST" action="index.php?page=mantenimiento&action=guardarReporte&id=<?= $mant['id_mantenimiento'] ?>" enctype="multipart/form-data">

<!-- ════════════════════════════════════════════════════════
     CAMPOS COMUNES (todos los tipos)
════════════════════════════════════════════════════════ -->
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-circle-info" style="color:<?= $cfg['color'] ?>"></i>
            Datos generales del servicio
        </span>
    </div>
    <div class="card-body">
        <div class="form-grid">

            <div class="form-group">
                <label>Fecha de finalización *</label>
                <input type="date" name="fecha_fin"
                       value="<?= date('Y-m-d') ?>"
                       max="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label>Costo final del servicio</label>
                <div style="position:relative">
                    <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-dim)">$</span>
                    <input type="number" name="costo" step="0.01" min="0"
                           value="<?= $mant['costo'] ?? 0 ?>" style="padding-left:24px">
                </div>
            </div>

            <div class="form-group">
                <label>N° de Ticket relacionado</label>
                <input type="text" name="numero_orden_servicio"
                       value="<?= htmlspecialchars($mant['numero_orden_servicio'] ?? '') ?>"
                       placeholder="Ej: TKT-0009">
            </div>

            <div class="form-group">
                <label>Resultado del servicio *</label>
                <select name="resultado_servicio" required>
                    <option value="Exitoso">✅ Exitoso — Equipo operativo</option>
                    <option value="Parcial">⚠️ Parcial — Requiere seguimiento</option>
                    <option value="Pendiente">🔄 Pendiente — Segunda visita necesaria</option>
                    <option value="Derivado">📦 Derivado — Enviado a garantía/proveedor</option>
                </select>
            </div>

            <div class="form-group">
                <label>Próximo mantenimiento sugerido</label>
                <input type="date" name="proximo_mant"
                       value="<?= $mant['proximo_mant'] ?? '' ?>"
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
            </div>

        </div>
    </div>
</div>

<?php if($tipo === 'Correctivo'): ?>
<!-- ════ CORRECTIVO ════ -->
<div class="card" style="border-top:3px solid var(--red)">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-triangle-exclamation" style="color:var(--red)"></i>
            Reporte correctivo
        </span>
    </div>
    <div class="card-body"><div class="form-grid">

        <div class="form-group full">
            <label>Diagnóstico — descripción de la falla encontrada *</label>
            <?= seccionHint('fa-magnifying-glass','var(--red)','Describe con precisión qué síntoma presentaba el equipo al momento de la revisión.') ?>
            <textarea name="diagnostico" rows="3" required
                placeholder="Ej: El equipo presenta BSOD código 0x0000007E al iniciar Windows. El disco duro reporta sectores dañados en diagnóstico inicial..."></textarea>
        </div>

        <div class="form-group full">
            <label>Causa raíz — por qué falló *</label>
            <?= seccionHint('fa-circle-exclamation','var(--orange)','Explica el origen técnico del problema: desgaste, sobrevoltaje, mal uso, humedad, etc.') ?>
            <textarea name="causa_raiz" rows="3" required
                placeholder="Ej: Desgaste natural del disco después de 5 años de uso. Los sectores dañados se concentran en la zona de arranque del sistema operativo..."></textarea>
        </div>

        <div class="form-group full">
            <label>Acción correctiva — qué se hizo *</label>
            <?= seccionHint('fa-screwdriver-wrench','var(--green)','Detalla la reparación o cambio de piezas realizado, paso a paso.') ?>
            <textarea name="acciones_realizadas" rows="4" required
                placeholder="Ej: 1. Clonación del disco dañado a SSD Kingston 480GB. 2. Reinstalación de Windows 11 Pro. 3. Restauración de perfil de usuario desde backup..."></textarea>
        </div>

        <div class="form-group full">
            <label>Refacciones / piezas utilizadas</label>
            <textarea name="refacciones_usadas" rows="2"
                placeholder="Ej: SSD Kingston A400 480GB, Cable SATA, Tornillos M.2..."></textarea>
        </div>

        <div class="form-group full">
            <label>Recomendaciones al usuario</label>
            <?= seccionHint('fa-lightbulb','var(--yellow)','Sugerencias para evitar que la falla se repita o para mejorar el manejo del equipo.') ?>
            <textarea name="observaciones" rows="2"
                placeholder="Ej: Se recomienda realizar respaldos semanales. Evitar apagados abruptos del equipo..."></textarea>
        </div>

    </div></div>
</div>

<?php elseif($tipo === 'Actualización'): ?>
<!-- ════ ACTUALIZACIÓN ════ -->
<div class="card" style="border-top:3px solid var(--accent)">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-arrow-up-right-dots" style="color:var(--accent)"></i>
            Reporte de actualización
        </span>
    </div>
    <div class="card-body"><div class="form-grid">

        <div class="form-group full">
            <label>Estado previo — especificaciones antes de la mejora *</label>
            <?= seccionHint('fa-computer','var(--text-muted)','Documenta las especificaciones técnicas originales del equipo antes de intervenir.') ?>
            <textarea name="diagnostico" rows="3" required
                placeholder="Ej: RAM: 8GB DDR4 2400MHz (1 módulo). Disco: HDD 500GB 5400RPM. SO: Windows 10 Pro 21H2. BIOS: v1.8.0 (2019)..."></textarea>
        </div>

        <div class="form-group full">
            <label>Cambios implementados *</label>
            <?= seccionHint('fa-arrow-up-right-dots','var(--accent)','Detalla los nuevos componentes instalados o actualizaciones de software/firmware aplicadas.') ?>
            <textarea name="acciones_realizadas" rows="4" required
                placeholder="Ej: 1. Instalación de módulo RAM Kingston 8GB DDR4 3200MHz (total: 16GB en dual channel). 2. Actualización de BIOS a v2.4.1. 3. Migración de HDD a SSD NVMe 512GB..."></textarea>
        </div>

        <div class="form-group full">
            <label>Pruebas de compatibilidad realizadas *</label>
            <?= seccionHint('fa-vial','var(--green)','Confirma que el nuevo hardware/software funciona correctamente con el resto del sistema.') ?>
            <textarea name="causa_raiz" rows="3" required
                placeholder="Ej: MemTest86: 0 errores en 2 pasadas. CrystalDiskMark: 3200MB/s lectura. Sistema operativo detecta 16GB correctamente. Todas las aplicaciones del usuario iniciaron sin errores..."></textarea>
        </div>

        <div class="form-group full">
            <label>Refacciones / componentes instalados</label>
            <textarea name="refacciones_usadas" rows="2"
                placeholder="Ej: RAM Kingston 8GB DDR4 3200 KVR32N22S8/8, SSD WD Blue SN570 512GB..."></textarea>
        </div>

        <div class="form-group full">
            <label>Observaciones finales</label>
            <textarea name="observaciones" rows="2"
                placeholder="Ej: Se recomienda actualizar drivers de tarjeta gráfica. El equipo quedó notablemente más rápido en arranque y multitarea..."></textarea>
        </div>

    </div></div>
</div>

<?php elseif($tipo === 'Limpieza'): ?>
<!-- ════ LIMPIEZA ════ -->
<div class="card" style="border-top:3px solid var(--green)">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-broom" style="color:var(--green)"></i>
            Reporte de limpieza
        </span>
    </div>
    <div class="card-body"><div class="form-grid">

        <div class="form-group full">
            <label>Estado estético inicial *</label>
            <?= seccionHint('fa-eye','var(--yellow)','Describe la acumulación de polvo, óxido, suciedad o daño físico encontrado antes de intervenir.') ?>
            <textarea name="diagnostico" rows="3" required
                placeholder="Ej: Acumulación severa de polvo en ventiladores y disipador (aprox. 3mm de capa). Rejillas de ventilación 80% obstruidas. Temperatura en reposo: 78°C. Pasta térmica reseca y agrietada..."></textarea>
        </div>

        <div class="form-group full">
            <label>Métodos y productos utilizados *</label>
            <?= seccionHint('fa-broom','var(--green)','Lista los métodos de limpieza y productos aplicados.') ?>
            <textarea name="acciones_realizadas" rows="4" required
                placeholder="Ej: 1. Soplado con aire comprimido en ventiladores y ranuras. 2. Limpieza de contactos RAM con alcohol isopropílico 99%. 3. Reemplazo de pasta térmica (Arctic MX-4). 4. Limpieza de pantalla con paño de microfibra y cleaner neutro..."></textarea>
        </div>

        <div class="form-group full">
            <label>Resultado posterior — temperatura y estado tras el servicio *</label>
            <?= seccionHint('fa-temperature-half','var(--accent)','Documenta las mediciones después de la limpieza para demostrar el valor del servicio.') ?>
            <textarea name="causa_raiz" rows="2" required
                placeholder="Ej: Temperatura en reposo: 42°C (reducción de 36°C). Ventiladores girando libremente. Equipo silencioso. Temperatura bajo carga: 68°C..."></textarea>
        </div>

        <div class="form-group full">
            <label>Consumibles utilizados</label>
            <textarea name="refacciones_usadas" rows="2"
                placeholder="Ej: Pasta térmica Arctic MX-4 (1 jeringa), Paño de microfibra, Aire comprimido 400ml..."></textarea>
        </div>

        <div class="form-group full">
            <label>Observaciones / Evidencia fotográfica</label>
            <?= seccionHint('fa-camera','var(--text-muted)','Menciona si se tomaron fotos del antes/después y cualquier observación relevante.') ?>
            <textarea name="observaciones" rows="2"
                placeholder="Ej: Se tomaron fotos del ventilador antes y después. Se recomienda limpieza cada 6 meses dadas las condiciones del área..."></textarea>
        </div>

    </div></div>
</div>

<?php elseif($tipo === 'Garantía'): ?>
<!-- ════ GARANTÍA ════ -->
<div class="card" style="border-top:3px solid var(--purple)">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-shield-halved" style="color:var(--purple)"></i>
            Reporte de garantía
        </span>
    </div>
    <div class="card-body"><div class="form-grid">

        <div class="form-group full">
            <label>Diagnóstico — descripción del defecto *</label>
            <?= seccionHint('fa-magnifying-glass','var(--purple)','Describe el fallo observado y confirma que se trata de un defecto de fábrica.') ?>
            <textarea name="diagnostico" rows="3" required
                placeholder="Ej: Pantalla presenta 3 píxeles muertos en zona central, visibles sobre fondos claros. El defecto no es causado por impacto (sin marcas externas). Número de serie dentro del periodo de garantía (compra: 15/01/2026, garantía hasta: 15/01/2027)..."></textarea>
        </div>

        <div class="form-group full">
            <label>Verificación de sellos e integridad *</label>
            <?= seccionHint('fa-seal','var(--accent)','Confirma que el equipo no fue manipulado previamente y que los sellos están intactos.') ?>
            <textarea name="causa_raiz" rows="3" required
                placeholder="Ej: Sellos de garantía intactos (tornillos sin marcas de herramienta). Equipo sin evidencia de golpes o líquidos. Defecto presente desde los primeros días de uso según reporte del usuario..."></textarea>
        </div>

        <div class="form-group full">
            <label>Cumplimiento de términos — por qué aplica garantía *</label>
            <?= seccionHint('fa-file-contract','var(--purple)','Explica por qué el daño califica como defecto de fábrica y no por negligencia o mal uso.') ?>
            <textarea name="acciones_realizadas" rows="3" required
                placeholder="Ej: Defecto clasificado como 'Dead pixels' bajo política de garantía del fabricante (mínimo 3 píxeles muertos en zona activa). Dentro de los 12 meses de garantía. Se procede a RMA con folio RMA-2026-0041..."></textarea>
        </div>

        <div class="form-group full">
            <label>Resolución obtenida *</label>
            <?= seccionHint('fa-gavel','var(--green)','Indica si se procedió al cambio del equipo, reparación, o reembolso.') ?>
            <textarea name="refacciones_usadas" rows="2" required
                placeholder="Ej: Proveedor aprobó cambio total de pantalla sin costo. Tiempo estimado de resolución: 5-7 días hábiles. Equipo entregado con acuse de recibo al proveedor HP Direct..."></textarea>
        </div>

        <div class="form-group full">
            <label>Observaciones</label>
            <textarea name="observaciones" rows="2"
                placeholder="Ej: Se entregó equipo de préstamo al usuario durante el proceso de garantía (ACT-006)..."></textarea>
        </div>

    </div></div>
</div>

<?php elseif($tipo === 'Predictivo'): ?>
<!-- ════ PREDICTIVO ════ -->
<div class="card" style="border-top:3px solid var(--yellow)">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-chart-line" style="color:var(--yellow)"></i>
            Reporte predictivo
        </span>
    </div>
    <div class="card-body"><div class="form-grid">

        <div class="form-group full">
            <label>Mediciones técnicas actuales *</label>
            <?= seccionHint('fa-gauge','var(--yellow)','Registra los valores medidos: temperaturas, voltajes, errores S.M.A.R.T., vibraciones, etc.') ?>
            <textarea name="diagnostico" rows="4" required
                placeholder="Ej: S.M.A.R.T. ID 05 (Reallocated Sectors): 47 sectores (umbral: 36 — CRÍTICO). Temperatura disco: 51°C. CPU temp promedio bajo carga: 89°C (umbral fabricante: 95°C). CrystalDiskInfo: estado 'Precaución'..."></textarea>
        </div>

        <div class="form-group full">
            <label>Tendencia — comparativa con medición anterior *</label>
            <?= seccionHint('fa-arrow-trend-up','var(--orange)','Compara los datos actuales con los del mes anterior para evidenciar la degradación.') ?>
            <textarea name="causa_raiz" rows="3" required
                placeholder="Ej: Mes anterior: 12 sectores dañados. Mes actual: 47 sectores (+35 en 30 días). Velocidad de degradación: ~1.2 sectores/día. A este ritmo, fallo total estimado en 25-30 días..."></textarea>
        </div>

        <div class="form-group full">
            <label>Acciones preventivas realizadas *</label>
            <?= seccionHint('fa-shield-halved','var(--green)','Describe qué se hizo en esta intervención para retrasar o prevenir el fallo.') ?>
            <textarea name="acciones_realizadas" rows="3" required
                placeholder="Ej: 1. Backup completo realizado (147GB a NAS nas01/backups). 2. Chequeo y reparación de sectores con badblocks. 3. Se ordenó SSD de reemplazo (llegada estimada: 3 días)..."></textarea>
        </div>

        <div class="form-group">
            <label>Alerta de intervención — fecha límite estimada *</label>
            <?= seccionHint('fa-calendar-xmark','var(--red)','Fecha antes de la cual SE DEBE realizar el reemplazo de la pieza para evitar colapso.') ?>
            <input type="date" name="proximo_mant"
                   value="<?= date('Y-m-d', strtotime('+14 days')) ?>"
                   min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
        </div>

        <div class="form-group full">
            <label>Materiales a reemplazar / refacciones requeridas</label>
            <textarea name="refacciones_usadas" rows="2"
                placeholder="Ej: SSD WD Blue 480GB (pedido realizado, folio compra: OC-2026-112)..."></textarea>
        </div>

        <div class="form-group full">
            <label>Observaciones y recomendaciones al área *</label>
            <?= seccionHint('fa-bullhorn','var(--accent)','Informa al responsable del área sobre la urgencia y las acciones que debe tomar.') ?>
            <textarea name="observaciones" rows="2" required
                placeholder="Ej: URGENTE: El disco fallará en menos de 30 días. El equipo no debe apagarse abruptamente. Backup automático configurado en tarea programada diaria a las 23:00..."></textarea>
        </div>

    </div></div>
</div>
<?php endif; ?>

<!-- Evidencia fotográfica -->
<div class="card" style="border-top:3px solid var(--accent)">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-camera" style="color:var(--accent)"></i>
            Evidencia fotográfica
            <span style="font-size:11px;font-weight:400;color:var(--text-dim);margin-left:6px">Opcional — máx. 6 fotos, 5MB cada una</span>
        </span>
    </div>
    <div class="card-body">

        <!-- Input visible como área de clic + drag -->
        <label for="fotoInput" id="dropZone" style="
            display:block;border:2px dashed var(--border);border-radius:var(--radius-lg);
            padding:32px;text-align:center;cursor:pointer;
            transition:border-color .2s,background .2s;background:var(--bg-3)"
            ondragover="event.preventDefault();this.style.borderColor='var(--accent)';this.style.background='rgba(0,212,255,.05)'"
            ondragleave="this.style.borderColor='var(--border)';this.style.background='var(--bg-3)'"
            ondrop="handleDrop(event)">
            <i class="fa-solid fa-cloud-arrow-up" style="font-size:32px;color:var(--text-dim);display:block;margin-bottom:10px"></i>
            <div style="font-size:14px;font-weight:500;color:var(--text)">Arrastra las fotos aquí</div>
            <div style="font-size:12px;color:var(--text-dim);margin-top:4px">o haz clic para seleccionar</div>
            <div style="font-size:11px;color:var(--text-dim);margin-top:6px">JPG, PNG, WEBP — máx. 5MB por foto</div>
        </label>
        <!-- Input real — oculto pero accesible vía label -->
        <input type="file" id="fotoInput" accept="image/jpeg,image/png,image/webp"
               multiple style="position:absolute;opacity:0;width:1px;height:1px;pointer-events:none"
               onchange="agregarFotos(this.files)">

        <!-- Contador -->
        <div id="contadorFotos" style="display:none;font-size:12px;color:var(--text-muted);margin-top:10px;text-align:right"></div>

        <!-- Preview grid con inputs hidden dinámicos -->
        <div id="previewGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(155px,1fr));gap:12px;margin-top:14px"></div>

        <!-- Aquí se inyectan los inputs file individuales para el submit -->
        <div id="inputsContainer"></div>

    </div>
</div>

<!-- Footer de confirmación -->
<div class="card" style="border-top:3px solid var(--green)">
    <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div style="font-size:13px;color:var(--text-muted)">
            <i class="fa-solid fa-circle-info" style="color:var(--accent);margin-right:6px"></i>
            Al guardar, el mantenimiento se marcará como
            <strong style="color:var(--green)">Completado</strong> con todos los datos del reporte.
        </div>
        <div class="d-flex gap-8">
            <a href="index.php?page=mantenimiento" class="btn btn-secondary">
                <i class="fa-solid fa-xmark"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-success" style="font-size:13px;padding:9px 20px">
                <i class="fa-solid fa-circle-check"></i> Guardar reporte y completar
            </button>
        </div>
    </div>
</div>

</form>

<?php
// Helper: renderiza hint de sección
function seccionHint($ico, $color, $texto) {
    return '<div style="display:flex;align-items:flex-start;gap:8px;margin-bottom:6px;padding:7px 12px;
            background:var(--bg-3);border-radius:var(--radius);border-left:3px solid '.$color.';
            font-size:12px;color:var(--text-muted);line-height:1.5">
            <i class="fa-solid '.$ico.'" style="color:'.$color.';margin-top:1px;flex-shrink:0"></i>
            <span>'.$texto.'</span></div>';
}

$content = ob_get_clean();
require SRC_PATH . '/views/layouts/main.php';
