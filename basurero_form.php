<?php
// =====================================================================
//  Formulario de ubicación de basureros (agregar o editar)
// =====================================================================

$titulo = 'Basureros';
$activo = 'basureros';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM basureros WHERE id = ?");
    $st->execute([$id]);
    $b = $st->fetch();
    if (!$b) { header('Location: basureros.php'); exit; }
    $titulo = 'Editar ubicación';
} else {
    $b = ['id'=>0,'numero'=>'','parque_numero'=>'','ubicacion'=>'','distrito_id'=>'','cantidad'=>'','periodicidad'=>'','observaciones'=>''];
    $titulo = 'Nueva ubicación';
}

$distritos = $db->query("SELECT id, nombre FROM distritos ORDER BY nombre")->fetchAll();
$parques   = $db->query("SELECT numero, nombre FROM parques ORDER BY nombre")->fetchAll();

// Días marcados
$diasSel = array_map('trim', explode(',', $b['periodicidad'] ?? ''));

require __DIR__ . '/includes/header.php';
?>

<a href="basureros.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?></h1>

<div class="card"><div class="card-body">
<form method="post" action="basurero_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label small">Ubicación / descripción <span class="text-danger">*</span></label>
            <input type="text" name="ubicacion" class="form-control" value="<?= htmlspecialchars($b['ubicacion']) ?>" required placeholder="Parque Kennedy, Urb. Alhambra…">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Distrito</label>
            <select name="distrito_id" class="form-select">
                <option value="">—</option>
                <?php foreach ($distritos as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= $b['distrito_id'] == $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label small">Cantidad de basureros</label>
            <input type="number" name="cantidad" class="form-control" value="<?= htmlspecialchars($b['cantidad'] !== '' ? $b['cantidad'] : 0) ?>" min="0">
        </div>
        <div class="col-md-3">
            <label class="form-label small">N° (del listado)</label>
            <input type="number" name="numero" class="form-control" value="<?= htmlspecialchars($b['numero'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label small">Parque asociado <span class="text-muted">(si aplica)</span></label>
            <select name="parque_numero" class="form-select">
                <option value="">— No es un parque —</option>
                <?php foreach ($parques as $p): ?>
                    <option value="<?= (int)$p['numero'] ?>" <?= $b['parque_numero'] == $p['numero'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label small d-block">Días de recolección</label>
            <?php
            $todosDias = ['L'=>'Lunes','M'=>'Martes','J'=>'Jueves','V'=>'Viernes'];
            foreach ($todosDias as $k => $nom): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="dias[]" value="<?= $k ?>" id="dia<?= $k ?>" <?= in_array($k, $diasSel) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="dia<?= $k ?>"><?= $nom ?></label>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-12">
            <label class="form-label small">Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($b['observaciones'] ?? '') ?></textarea>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar esta ubicación?')) document.getElementById('formEliminar').submit();">
                    <i class="bi bi-trash me-1"></i>Eliminar</button>
            <?php endif; ?>
        </div>
        <div>
            <a href="basureros.php" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        </div>
    </div>
</form>
<?php if ($edicion): ?>
    <form id="formEliminar" method="post" action="basurero_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
