<?php
// =====================================================================
//  Formulario de hormiguero / control de plagas (agregar o editar)
// =====================================================================

$titulo = 'Control de plagas';
$activo = 'hormigueros';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM control_plagas WHERE id = ?");
    $st->execute([$id]);
    $c = $st->fetch();
    if (!$c) { header('Location: hormigueros.php'); exit; }
    $fechas = $db->prepare("SELECT fecha FROM intervenciones WHERE control_plaga_id = ? ORDER BY fecha");
    $fechas->execute([$id]);
    $fechas = $fechas->fetchAll(PDO::FETCH_COLUMN);
    $facturas = $db->prepare("SELECT numero, monto FROM plaga_facturas WHERE control_plaga_id = ? ORDER BY id");
    $facturas->execute([$id]);
    $facturas = $facturas->fetchAll();
    $titulo = 'Editar control de plagas';
} else {
    $c = ['id' => 0, 'parque_numero' => (int)($_GET['parque'] ?? 0), 'parque_nombre' => '', 'estado' => '',
          'ubicacion' => '', 'plaga_activa' => '', 'monto' => '', 'medicion' => '',
          'fecha_reporte' => '', 'fecha_medicion' => '', 'pago_factura' => '', 'observaciones' => ''];
    $fechas = [];
    $facturas = [];
    $titulo = 'Registrar control de plagas';
}

$parques = $db->query("SELECT numero, nombre FROM parques ORDER BY nombre")->fetchAll();

require __DIR__ . '/includes/header.php';

function opt($val, $actual) { return "<option " . ($val === $actual ? 'selected' : '') . ">$val</option>"; }
?>

<style>.fila-fecha { display:flex; gap:8px; margin-bottom:8px; align-items:center; }</style>

<a href="hormigueros.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?></h1>

<div class="card"><div class="card-body">
<form method="post" action="hormiguero_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small">Parque</label>
            <select name="parque_numero" class="form-select">
                <option value="">— Otro lugar (no es un parque) —</option>
                <?php foreach ($parques as $p): ?>
                    <option value="<?= (int)$p['numero'] ?>" <?= $c['parque_numero'] == $p['numero'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small">Nombre del lugar <span class="text-muted">(si no es un parque de la lista)</span></label>
            <input type="text" name="parque_nombre" class="form-control" value="<?= htmlspecialchars($c['parque_nombre'] ?? '') ?>" placeholder="Ej. Acera por calle Carmioles">
        </div>

        <div class="col-md-6">
            <label class="form-label small">Estado</label>
            <input type="text" name="estado" class="form-control" list="estadosPlaga" value="<?= htmlspecialchars($c['estado'] ?? '') ?>">
            <datalist id="estadosPlaga"><option>Seguimiento</option><option>Seguimiento, en garantia</option><option>Inactivo, en garantia</option><option>Sin intervenir</option></datalist>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Plaga</label>
            <select name="plaga_activa" class="form-select"><option value="">—</option><?= opt('Activo', $c['plaga_activa']) ?><?= opt('Inactivo', $c['plaga_activa']) ?></select>
            <div class="form-text">Activa = pendiente de pago · Inactiva = atendido/pagado</div>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Monto (₡)</label>
            <input type="number" step="0.01" name="monto" class="form-control" value="<?= htmlspecialchars($c['monto'] ?? '') ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label small">Ubicación</label>
            <input type="text" name="ubicacion" class="form-control" value="<?= htmlspecialchars($c['ubicacion'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Medición</label>
            <input type="text" name="medicion" class="form-control" value="<?= htmlspecialchars($c['medicion'] ?? '') ?>" placeholder="48m2">
        </div>

        <div class="col-md-4">
            <label class="form-label small">Fecha de reporte</label>
            <input type="date" name="fecha_reporte" class="form-control" value="<?= htmlspecialchars($c['fecha_reporte'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Fecha de medición</label>
            <input type="date" name="fecha_medicion" class="form-control" value="<?= htmlspecialchars($c['fecha_medicion'] ?? '') ?>">
        </div>
    </div>

    <hr class="my-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label small mb-0"><b>Fechas de intervención</b> <span class="text-muted">(agregá una por cada visita)</span></label>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="agregarFecha()"><i class="bi bi-plus-lg me-1"></i>Agregar fecha</button>
    </div>
    <div id="fechas">
        <?php foreach ($fechas as $f): ?>
            <div class="fila-fecha">
                <input type="date" name="interv[]" class="form-control" value="<?= htmlspecialchars($f) ?>" style="max-width:220px">
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.fila-fecha').remove()"><i class="bi bi-trash"></i></button>
            </div>
        <?php endforeach; ?>
    </div>

    <hr class="my-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label small mb-0"><b>Facturas / pagos</b> <span class="text-muted">(puede haber varios pagos)</span></label>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="agregarFactura()"><i class="bi bi-plus-lg me-1"></i>Agregar factura</button>
    </div>
    <div id="facturas">
        <?php foreach ($facturas as $ft): ?>
            <div class="fila-fac row g-2 align-items-end">
                <div class="col-md-8"><label class="form-label small">N° de factura</label>
                    <input type="text" name="fac_numero[]" class="form-control" value="<?= htmlspecialchars($ft['numero'] ?? '') ?>"></div>
                <div class="col-md-3"><label class="form-label small">Monto (₡)</label>
                    <input type="number" step="0.01" name="fac_monto[]" class="form-control" value="<?= htmlspecialchars($ft['monto'] ?? '') ?>"></div>
                <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.fila-fac').remove()"><i class="bi bi-trash"></i></button></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-3">
        <label class="form-label small">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($c['observaciones'] ?? '') ?></textarea>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar este control de plagas?')) document.getElementById('formEliminar').submit();">
                    <i class="bi bi-trash me-1"></i>Eliminar</button>
            <?php endif; ?>
        </div>
        <div>
            <a href="hormigueros.php" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        </div>
    </div>
</form>
<?php if ($edicion): ?>
    <form id="formEliminar" method="post" action="hormiguero_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<script>
function agregarFecha() {
    const html = '<div class="fila-fecha"><input type="date" name="interv[]" class="form-control" style="max-width:220px">'
        + '<button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest(\'.fila-fecha\').remove()"><i class="bi bi-trash"></i></button></div>';
    document.getElementById('fechas').insertAdjacentHTML('beforeend', html);
}
if (!document.querySelector('#fechas .fila-fecha')) agregarFecha();

function agregarFactura() {
    const html = `
    <div class="fila-fac row g-2 align-items-end">
        <div class="col-md-8"><label class="form-label small">N° de factura</label>
            <input type="text" name="fac_numero[]" class="form-control"></div>
        <div class="col-md-3"><label class="form-label small">Monto (₡)</label>
            <input type="number" step="0.01" name="fac_monto[]" class="form-control"></div>
        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.fila-fac').remove()"><i class="bi bi-trash"></i></button></div>
    </div>`;
    document.getElementById('facturas').insertAdjacentHTML('beforeend', html);
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
