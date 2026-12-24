<?php
// =====================================================================
//  Formulario de predio - iluminación (agregar o editar)
// =====================================================================

$titulo = 'Iluminación';
$activo = 'iluminacion';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;
$parqueNum = (int)($_GET['parque'] ?? 0);  // viene desde la ficha del parque

if ($edicion) {
    $st = $db->prepare("SELECT * FROM iluminacion WHERE id = ?");
    $st->execute([$id]);
    $x = $st->fetch();
    if (!$x) { header('Location: iluminacion.php'); exit; }
    $titulo = 'Editar predio';
} else {
    $x = ['id'=>0,'id_predio'=>'','sector'=>'','tipo'=>'Parque','numero_finca'=>'','distrito_id'=>'','barrio'=>'',
          'nombre'=>'','con_postes'=>'','postes_2lum'=>0,'postes_1lum'=>0,'lum_funcionan'=>0,'lum_no_funcionan'=>0,
          'num_medidor'=>'','est_ing_cnfl'=>'','plano_electro'=>'','solicitud_cnfl'=>'','pct_oscuridad'=>'',
          'obs_visita_noct'=>'','puntuacion_total'=>'','observaciones'=>''];
    $titulo = 'Nuevo predio';
    // Si viene desde un parque, pre-llenamos nombre, finca y distrito
    if ($parqueNum > 0) {
        $pp = $db->prepare("SELECT numero, nombre, numero_finca, distrito_id FROM parques WHERE numero = ?");
        $pp->execute([$parqueNum]);
        if ($pk = $pp->fetch()) {
            $x['nombre']       = $pk['nombre'];
            $x['numero_finca'] = $pk['numero_finca'];
            $x['distrito_id']  = $pk['distrito_id'];
            $titulo = 'Iluminación de ' . $pk['nombre'];
        }
    }
}

$distritos = $db->query("SELECT id, nombre FROM distritos ORDER BY nombre")->fetchAll();

require __DIR__ . '/includes/header.php';

function opt($v, $actual) { return "<option " . ($v === $actual ? 'selected' : '') . ">$v</option>"; }
?>

<a href="iluminacion.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?></h1>

<div class="card"><div class="card-body">
<form method="post" action="iluminacion_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
    <input type="hidden" name="parque_numero" value="<?= (int)($x['parque_numero'] ?? $parqueNum) ?>">
    <?php $volverA = $parqueNum > 0 ? 'parque.php?numero=' . $parqueNum . '#tab-inv' : 'iluminacion.php'; ?>
    <input type="hidden" name="volver" value="<?= htmlspecialchars($volverA) ?>">

    <h2 class="h6 mb-3">Identificación</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label small">Nombre del predio <span class="text-danger">*</span></label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($x['nombre']) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Tipo</label>
            <select name="tipo" class="form-select"><?= opt('Parque',$x['tipo']) ?><?= opt('Zona Verde',$x['tipo']) ?></select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Distrito</label>
            <select name="distrito_id" class="form-select">
                <option value="">—</option>
                <?php foreach ($distritos as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= $x['distrito_id'] == $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Sector</label>
            <input type="text" name="sector" class="form-control" value="<?= htmlspecialchars($x['sector'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">N° Finca</label>
            <input type="text" name="numero_finca" class="form-control" value="<?= htmlspecialchars($x['numero_finca'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label small">Urbanización / Barrio</label>
            <input type="text" name="barrio" class="form-control" value="<?= htmlspecialchars($x['barrio'] ?? '') ?>">
        </div>
    </div>

    <h2 class="h6 mb-3">Infraestructura</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <label class="form-label small">¿Con postes?</label>
            <select name="con_postes" class="form-select"><option value="">—</option><?= opt('Si',$x['con_postes']) ?><?= opt('No',$x['con_postes']) ?></select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Postes 2 lum.</label>
            <input type="number" name="postes_2lum" class="form-control" value="<?= (int)$x['postes_2lum'] ?>" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Postes 1 lum.</label>
            <input type="number" name="postes_1lum" class="form-control" value="<?= (int)$x['postes_1lum'] ?>" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Lum. funcionan</label>
            <input type="number" name="lum_funcionan" class="form-control" value="<?= (int)$x['lum_funcionan'] ?>" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Lum. dañadas</label>
            <input type="number" name="lum_no_funcionan" class="form-control" value="<?= (int)$x['lum_no_funcionan'] ?>" min="0">
        </div>
        <div class="col-md-3">
            <label class="form-label small">N° de medidor</label>
            <input type="text" name="num_medidor" class="form-control" value="<?= htmlspecialchars($x['num_medidor'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">% de oscuridad <span class="text-muted">(0 a 1)</span></label>
            <input type="number" step="0.01" min="0" max="1" name="pct_oscuridad" class="form-control" value="<?= htmlspecialchars($x['pct_oscuridad'] ?? '') ?>" placeholder="0.90">
        </div>
        <div class="col-12">
            <label class="form-label small">Observaciones de visita nocturna</label>
            <textarea name="obs_visita_noct" class="form-control" rows="2"><?= htmlspecialchars($x['obs_visita_noct'] ?? '') ?></textarea>
        </div>
    </div>

    <h2 class="h6 mb-1">Trámite ante la CNFL</h2>
    <p class="text-muted small mb-3">Son pasos consecutivos: primero el estudio, luego el plano, luego la solicitud.</p>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label small">1. Estudio de ingeniería CNFL</label>
            <input type="text" name="est_ing_cnfl" class="form-control" value="<?= htmlspecialchars($x['est_ing_cnfl'] ?? '') ?>" placeholder="Si / Si Listo / Si Parcial">
        </div>
        <div class="col-md-4">
            <label class="form-label small">2. Plano electromecánico</label>
            <input type="text" name="plano_electro" class="form-control" value="<?= htmlspecialchars($x['plano_electro'] ?? '') ?>" placeholder="23-04-00000691">
        </div>
        <div class="col-md-4">
            <label class="form-label small">3. Solicitud a CNFL</label>
            <input type="text" name="solicitud_cnfl" class="form-control" value="<?= htmlspecialchars($x['solicitud_cnfl'] ?? '') ?>" placeholder="GPEP-SP-015-2026, 04/02/2026">
        </div>
    </div>

    <h2 class="h6 mb-3">Priorización</h2>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">Puntuación total</label>
            <input type="number" step="0.01" name="puntuacion_total" class="form-control" value="<?= htmlspecialchars($x['puntuacion_total'] ?? '') ?>">
            <div class="form-text">Se anota tal cual del FSP-23.</div>
        </div>
        <div class="col-md-9">
            <label class="form-label small">Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($x['observaciones'] ?? '') ?></textarea>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar este predio?')) document.getElementById('formEliminar').submit();">
                    <i class="bi bi-trash me-1"></i>Eliminar</button>
            <?php endif; ?>
        </div>
        <div>
            <a href="iluminacion.php" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        </div>
    </div>
</form>
<?php if ($edicion): ?>
    <form id="formEliminar" method="post" action="iluminacion_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
