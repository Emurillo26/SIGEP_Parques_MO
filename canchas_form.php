<?php
// =====================================================================
//  Formulario de canchas (agregar o editar) para un parque
// =====================================================================

$activo = 'parques';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM canchas WHERE id = ?");
    $st->execute([$id]);
    $c = $st->fetch();
    if (!$c) { header('Location: parques.php'); exit; }
    $parque = (int)$c['parque_numero'];
    $titulo = 'Editar cancha';
} else {
    $parque = (int)($_GET['parque'] ?? 0);
    $c = ['id' => 0, 'parque_numero' => $parque, 'existe' => 'Si', 'cantidad' => '', 'deportes' => '',
          'estado_loza' => '', 'estado_equipo' => '', 'estado_demarc' => '', 'observaciones' => ''];
    $titulo = 'Agregar cancha';
}

$np = $db->prepare("SELECT nombre FROM parques WHERE numero = ?");
$np->execute([$parque]);
$nombreParque = $np->fetchColumn();
if (!$nombreParque) { header('Location: parques.php'); exit; }

require __DIR__ . '/includes/header.php';

function opt($val, $actual) { return "<option " . ($val === $actual ? 'selected' : '') . ">$val</option>"; }
function selEstado($name, $actual) {
    return "<select name=\"$name\" class=\"form-select\"><option value=\"\">—</option>"
         . opt('Bueno', $actual) . opt('Regular', $actual) . opt('Malo', $actual) . "</select>";
}
?>

<a href="parque.php?numero=<?= $parque ?>" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver a la ficha</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?> <span class="text-muted fs-6">· <?= htmlspecialchars($nombreParque) ?></span></h1>

<div class="card"><div class="card-body">
<form method="post" action="canchas_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
    <input type="hidden" name="parque_numero" value="<?= $parque ?>">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">¿Existe?</label>
            <select name="existe" class="form-select"><?= opt('Si', $c['existe']) ?><?= opt('No', $c['existe']) ?></select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" value="<?= htmlspecialchars($c['cantidad'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label small">Deportes</label>
            <input type="text" name="deportes" class="form-control" list="tiposDeporte" value="<?= htmlspecialchars($c['deportes'] ?? '') ?>" placeholder="Elegí o escribí…">
            <datalist id="tiposDeporte">
                <option>Fútbol</option>
                <option>Baloncesto</option>
                <option>Fútbol y Baloncesto</option>
                <option>Voleibol</option>
                <option>Fut5</option>
                <option>Multiuso</option>
            </datalist>
        </div>

        <div class="col-md-4">
            <label class="form-label small">Estado de la loza</label>
            <?= selEstado('estado_loza', $c['estado_loza']) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Estado del equipo</label>
            <?= selEstado('estado_equipo', $c['estado_equipo']) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Estado de la demarcación</label>
            <?= selEstado('estado_demarc', $c['estado_demarc']) ?>
        </div>

        <div class="col-12">
            <label class="form-label small">Observaciones</label>
            <input type="text" name="observaciones" class="form-control" value="<?= htmlspecialchars($c['observaciones'] ?? '') ?>">
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar esta cancha?')) document.getElementById('formEliminar').submit();">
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
    <form id="formEliminar" method="post" action="canchas_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
