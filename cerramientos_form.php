<?php
// =====================================================================
//  Formulario de cerramientos (agregar o editar) para un parque
// =====================================================================

$activo = 'parques';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM cerramientos WHERE id = ?");
    $st->execute([$id]);
    $c = $st->fetch();
    if (!$c) { header('Location: parques.php'); exit; }
    $parque = (int)$c['parque_numero'];
    $titulo = 'Editar cerramiento';
} else {
    $parque = (int)($_GET['parque'] ?? 0);
    $c = ['id' => 0, 'parque_numero' => $parque, 'existe' => 'Si', 'tipo' => '',
          'estado' => '', 'altura_m' => '', 'extension_m' => '', 'observaciones' => ''];
    $titulo = 'Agregar cerramiento';
}

$np = $db->prepare("SELECT nombre FROM parques WHERE numero = ?");
$np->execute([$parque]);
$nombreParque = $np->fetchColumn();
if (!$nombreParque) { header('Location: parques.php'); exit; }

require __DIR__ . '/includes/header.php';

function opt($val, $actual) { return "<option " . ($val === $actual ? 'selected' : '') . ">$val</option>"; }
?>

<a href="parque.php?numero=<?= $parque ?>" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver a la ficha</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?> <span class="text-muted fs-6">· <?= htmlspecialchars($nombreParque) ?></span></h1>

<div class="card"><div class="card-body">
<form method="post" action="cerramientos_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
    <input type="hidden" name="parque_numero" value="<?= $parque ?>">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">¿Existe?</label>
            <select name="existe" class="form-select"><?= opt('Si', $c['existe']) ?><?= opt('No', $c['existe']) ?></select>
        </div>
        <div class="col-md-5">
            <label class="form-label small">Tipo</label>
            <input type="text" name="tipo" class="form-control" list="tiposCerr" value="<?= htmlspecialchars($c['tipo'] ?? '') ?>" placeholder="Malla, Tapia, Pared…">
            <datalist id="tiposCerr"><option>Malla</option><option>Tapia</option><option>Pared</option><option>Verja</option></datalist>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Estado</label>
            <select name="estado" class="form-select"><option value="">—</option><?= opt('Bueno', $c['estado']) ?><?= opt('Regular', $c['estado']) ?><?= opt('Malo', $c['estado']) ?></select>
        </div>

        <div class="col-md-3">
            <label class="form-label small">Altura (m)</label>
            <input type="text" name="altura_m" class="form-control" value="<?= htmlspecialchars($c['altura_m'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Extensión (m)</label>
            <input type="text" name="extension_m" class="form-control" value="<?= htmlspecialchars($c['extension_m'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label small">Observaciones</label>
            <input type="text" name="observaciones" class="form-control" value="<?= htmlspecialchars($c['observaciones'] ?? '') ?>">
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar este cerramiento?')) document.getElementById('formEliminar').submit();">
                    <i class="bi bi-trash me-1"></i>Eliminar</button>
            <?php endif; ?>
        </div>
        <div>
            <a href="parque.php?numero=<?= $parque ?>" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        </div>
    </div>
</form>
<?php if ($edicion): ?>
    <form id="formEliminar" method="post" action="cerramientos_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
