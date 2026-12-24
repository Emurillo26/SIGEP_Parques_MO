<?php
// =====================================================================
//  Formulario para registrar una inspección
// =====================================================================

$titulo = 'Registrar inspección';
$activo = 'inspecciones';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();
$parqueSel = (int)($_GET['parque'] ?? 0);
$parques = $db->query("SELECT numero, nombre FROM parques ORDER BY nombre")->fetchAll();
?>

<a href="inspecciones.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver</a>
<h1 class="h4 my-3">Registrar inspección</h1>

<div class="card"><div class="card-body">
<form method="post" action="inspeccion_guardar.php">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small">Parque <span class="text-danger">*</span></label>
            <select name="parque_numero" class="form-select" required>
                <option value="">— Seleccionar —</option>
                <?php foreach ($parques as $p): ?>
                    <option value="<?= (int)$p['numero'] ?>" <?= $parqueSel == $p['numero'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small">Tipo de inspección <span class="text-danger">*</span></label>
            <select name="tipo" id="tipo" class="form-select" required onchange="cambiarTipo()">
                <option value="plagas">Control de plagas</option>
                <option value="agua">Descarga de aguas</option>
                <option value="vegetacion">Especies vegetales</option>
            </select>
        </div>

        <!-- Campos de PLAGAS -->
        <div class="col-12 grupo grupo-plagas">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label small">Estado</label>
                    <input type="text" name="estado_plaga" class="form-control" placeholder="Seguimiento, Inactivo en garantía…"></div>
                <div class="col-md-4"><label class="form-label small">Plaga</label>
                    <select name="plaga_activa" class="form-select"><option value="">—</option><option>Activo</option><option>Inactivo</option></select></div>
                <div class="col-md-4"><label class="form-label small">Ubicación</label>
                    <input type="text" name="ubicacion" class="form-control"></div>
                <div class="col-md-4"><label class="form-label small">Monto (₡)</label>
                    <input type="number" step="0.01" name="monto" class="form-control"></div>
                <div class="col-md-4"><label class="form-label small">Medición</label>
                    <input type="text" name="medicion" class="form-control" placeholder="48m2"></div>
                <div class="col-md-4"><label class="form-label small">Fecha de reporte</label>
                    <input type="date" name="fecha_plaga" class="form-control"></div>
            </div>
        </div>

        <!-- Campos de AGUA -->
        <div class="col-12 grupo grupo-agua d-none">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label small">Zona de intervención</label>
                    <input type="text" name="zona_intervencion" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small">Finca privada</label>
                    <input type="text" name="finca_privada" class="form-control"></div>
                <div class="col-md-4"><label class="form-label small">Medio de comunicación</label>
                    <input type="text" name="medio_comunicacion" class="form-control" placeholder="Correo, reporte ciudadano…"></div>
                <div class="col-md-4"><label class="form-label small">Fecha de reporte</label>
                    <input type="date" name="fecha_agua" class="form-control"></div>
                <div class="col-md-4"><label class="form-label small">Estado</label>
                    <select name="estado_agua" class="form-select"><option>Abierto</option><option>En proceso</option><option>Terminado</option></select></div>
                <div class="col-12"><label class="form-label small">Motivo</label>
                    <input type="text" name="motivo" class="form-control"></div>
            </div>
        </div>

        <!-- Campos de VEGETACIÓN -->
        <div class="col-12 grupo grupo-vegetacion d-none">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label small">Fecha de inspección</label>
                    <input type="date" name="fecha_veg" class="form-control"></div>
                <div class="col-12"><label class="form-label small">Detalle del reporte (personas usuarias)</label>
                    <textarea name="detalle_reporte" class="form-control" rows="2"></textarea></div>
                <div class="col-12"><label class="form-label small">Detalle del mantenimiento (GPEP)</label>
                    <textarea name="detalle_mantenim" class="form-control" rows="2"></textarea></div>
            </div>
        </div>

        <div class="col-12"><label class="form-label small">Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="2"></textarea></div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="inspecciones.php" class="btn btn-light">Cancelar</a>
        <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
    </div>
</form>
</div></div>

<script>
function cambiarTipo() {
    var t = document.getElementById('tipo').value;
    document.querySelector('.grupo-plagas').classList.toggle('d-none', t !== 'plagas');
    document.querySelector('.grupo-agua').classList.toggle('d-none', t !== 'agua');
    document.querySelector('.grupo-vegetacion').classList.toggle('d-none', t !== 'vegetacion');
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
