<?php
// =====================================================================
//  Formulario de mobiliario (agregar o editar) para un parque
// =====================================================================

$activo = 'parques';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM mobiliario WHERE id = ?");
    $st->execute([$id]);
    $m = $st->fetch();
    if (!$m) { header('Location: parques.php'); exit; }
    $parque = (int)$m['parque_numero'];
    $titulo = 'Editar mobiliario';
} else {
    $parque = (int)($_GET['parque'] ?? 0);
    $m = ['id' => 0, 'parque_numero' => $parque, 'tipo' => '', 'material' => '', 'estado' => '',
          'accesible' => '', 'tamano_basurero' => '', 'texto_rotulo' => '', 'tamano' => '', 'observaciones' => ''];
    $titulo = 'Agregar mobiliario';
}

// Nombre del parque para mostrarlo
$np = $db->prepare("SELECT nombre FROM parques WHERE numero = ?");
$np->execute([$parque]);
$nombreParque = $np->fetchColumn();
if (!$nombreParque) { header('Location: parques.php'); exit; }

require __DIR__ . '/includes/header.php';

function opt($val, $actual) {
    $sel = $val === $actual ? 'selected' : '';
    return "<option $sel>$val</option>";
}
?>

<a href="parque.php?numero=<?= $parque ?>" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver a la ficha</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?> <span class="text-muted fs-6">· <?= htmlspecialchars($nombreParque) ?></span></h1>

<div class="card"><div class="card-body">
<form method="post" action="mobiliario_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
    <input type="hidden" name="parque_numero" value="<?= $parque ?>">
    <div class="row g-3">
        <div class="col-md-5">
            <label class="form-label small">Tipo <span class="text-danger">*</span></label>
            <input type="text" name="tipo" class="form-control" list="tiposMob" value="<?= htmlspecialchars($m['tipo']) ?>" required>
            <datalist id="tiposMob">
                <option>Banca</option><option>Set de mesa</option><option>Basurero</option>
                <option>Rótulo</option><option>Juego infantil</option><option>Máquina de ejercicio</option>
            </datalist>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Material</label>
            <input type="text" name="material" class="form-control" value="<?= htmlspecialchars($m['material'] ?? '') ?>" placeholder="Concreto, Metal, Madera…">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Estado</label>
            <select name="estado" class="form-select">
                <option value="">—</option>
                <?= opt('Bueno', $m['estado']) ?><?= opt('Regular', $m['estado']) ?><?= opt('Malo', $m['estado']) ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label small">Accesible</label>
            <select name="accesible" class="form-select">
                <option value="">—</option>
                <?= opt('Si', $m['accesible']) ?><?= opt('No', $m['accesible']) ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Tamaño basurero</label>
            <input type="text" name="tamano_basurero" class="form-control" value="<?= htmlspecialchars($m['tamano_basurero'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label small">Texto del rótulo</label>
            <input type="text" name="texto_rotulo" class="form-control" value="<?= htmlspecialchars($m['texto_rotulo'] ?? '') ?>">
        </div>

        <div class="col-12">
            <label class="form-label small">Observaciones</label>
            <input type="text" name="observaciones" class="form-control" value="<?= htmlspecialchars($m['observaciones'] ?? '') ?>">
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar este mobiliario?')) document.getElementById('formEliminar').submit();">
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
    <form id="formEliminar" method="post" action="mobiliario_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
