<?php
// =====================================================================
//  Formulario de rótulos (registrar o editar)
// =====================================================================

$activo = 'rotulos';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM rotulos WHERE id = ?");
    $st->execute([$id]);
    $r = $st->fetch();
    if (!$r) { header('Location: rotulos.php'); exit; }
    $titulo = 'Editar rótulo';
} else {
    $r = ['id' => 0, 'parque_numero' => (int)($_GET['parque'] ?? 0),
          'rot_no_fumado' => '', 'rot_tenencia' => '', 'rot_nombre_normas' => '',
          'fecha_inspeccion' => '', 'observaciones' => ''];
    $titulo = 'Registrar rótulo';
}

$parques = $db->query("SELECT numero, nombre FROM parques ORDER BY nombre")->fetchAll();

require __DIR__ . '/includes/header.php';

// Select Si/No con valor preseleccionado
function selSiNo($name, $val) {
    $opts = '<option value="">—</option>';
    foreach (['Si', 'No'] as $o) {
        $sel = $val === $o ? 'selected' : '';
        $opts .= "<option $sel>$o</option>";
    }
    return "<select name=\"$name\" class=\"form-select\">$opts</select>";
}
?>

<a href="rotulos.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?></h1>

<div class="card"><div class="card-body">
<form method="post" action="rotulo_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label small">Parque <span class="text-danger">*</span></label>
            <select name="parque_numero" class="form-select" required>
                <option value="">— Seleccionar —</option>
                <?php foreach ($parques as $p): ?>
                    <option value="<?= (int)$p['numero'] ?>" <?= $r['parque_numero'] == $p['numero'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Fecha de inspección</label>
            <input type="date" name="fecha_inspeccion" class="form-control" value="<?= htmlspecialchars($r['fecha_inspeccion'] ?? '') ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label small">Rótulo "No fumado"</label>
            <?= selSiNo('rot_no_fumado', $r['rot_no_fumado']) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Tenencia responsable</label>
            <?= selSiNo('rot_tenencia', $r['rot_tenencia']) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Nombre y normas</label>
            <?= selSiNo('rot_nombre_normas', $r['rot_nombre_normas']) ?>
        </div>

        <div class="col-12">
            <label class="form-label small">Observaciones</label>
            <input type="text" name="observaciones" class="form-control" value="<?= htmlspecialchars($r['observaciones'] ?? '') ?>">
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar esta inspección de rótulos?')) document.getElementById('formEliminar').submit();">
                    <i class="bi bi-trash me-1"></i>Eliminar</button>
            <?php endif; ?>
        </div>
        <div>
            <a href="rotulos.php" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        </div>
    </div>
</form>
<?php if ($edicion): ?>
    <form id="formEliminar" method="post" action="rotulo_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
