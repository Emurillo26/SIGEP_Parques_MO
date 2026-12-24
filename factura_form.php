<?php
// =====================================================================
//  Formulario de orden de pedido (presupuesto + facturas gastadas)
// =====================================================================

$activo = 'facturas';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM facturas WHERE id = ?");
    $st->execute([$id]);
    $f = $st->fetch();
    if (!$f) { header('Location: facturas.php'); exit; }
    $nums = $db->prepare("SELECT numero, monto FROM factura_numeros WHERE factura_id = ? ORDER BY id");
    $nums->execute([$id]);
    $nums = $nums->fetchAll();
    $titulo = 'Editar orden de pedido';
} else {
    $f = ['id' => 0, 'anio' => '', 'proveedor' => '', 'oc' => '', 'monto_total' => '', 'observaciones' => ''];
    $nums = [];
    $titulo = 'Nueva orden de pedido';
}

require __DIR__ . '/includes/header.php';
?>

<style>.fila-num { border:1px solid var(--borde); border-radius:10px; padding:10px; margin-bottom:10px; }</style>

<a href="facturas.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?></h1>

<div class="card"><div class="card-body">
<form method="post" action="factura_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">

    <div class="row g-3">
        <div class="col-md-2">
            <label class="form-label small">Año</label>
            <input type="text" name="anio" class="form-control" value="<?= htmlspecialchars($f['anio'] ?? '') ?>" placeholder="2025">
        </div>
        <div class="col-md-6">
            <label class="form-label small">Empresa</label>
            <input type="text" name="proveedor" class="form-control" value="<?= htmlspecialchars($f['proveedor'] ?? '') ?>" placeholder="Cerramientos, IBT…">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Orden de compra (OC)</label>
            <input type="text" name="oc" class="form-control" value="<?= htmlspecialchars($f['oc'] ?? '') ?>" placeholder="No. 26215">
        </div>

        <div class="col-md-4">
            <label class="form-label small">Monto Total / Presupuesto (₡)</label>
            <input type="number" step="0.01" name="monto_total" class="form-control" value="<?= htmlspecialchars($f['monto_total'] ?? '') ?>">
        </div>
    </div>

    <hr class="my-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label small mb-0"><b>Facturas gastadas</b> <span class="text-muted">(cada compra hecha del presupuesto)</span></label>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="agregarNumero()"><i class="bi bi-plus-lg me-1"></i>Agregar factura</button>
    </div>

    <div id="numeros">
        <?php if ($nums): foreach ($nums as $n): ?>
            <div class="fila-num row g-2 align-items-end">
                <div class="col-md-7"><label class="form-label small">N° de factura</label>
                    <input type="text" name="numero[]" class="form-control" value="<?= htmlspecialchars($n['numero'] ?? '') ?>"></div>
                <div class="col-md-4"><label class="form-label small">Monto gastado (₡)</label>
                    <input type="number" step="0.01" name="monto[]" class="form-control monto-fac" value="<?= htmlspecialchars($n['monto'] ?? '') ?>" oninput="calcular()"></div>
                <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.fila-num').remove(); calcular();"><i class="bi bi-trash"></i></button></div>
            </div>
        <?php endforeach; endif; ?>
    </div>

    <!-- Resumen calculado en vivo -->
    <div class="d-flex gap-4 flex-wrap mt-2 p-3 rounded" style="background:var(--surface-1)">
        <div><div class="small text-muted">Presupuesto</div><div class="fw-medium" id="rPresupuesto">₡0</div></div>
        <div><div class="small text-muted">Gastado</div><div class="fw-medium" id="rGastado">₡0</div></div>
        <div><div class="small text-muted">Saldo restante</div><div class="fw-medium" id="rSaldo">₡0</div></div>
    </div>

    <div class="mt-3">
        <label class="form-label small">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($f['observaciones'] ?? '') ?></textarea>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar esta orden de pedido?')) document.getElementById('formEliminar').submit();">
                    <i class="bi bi-trash me-1"></i>Eliminar</button>
            <?php endif; ?>
        </div>
        <div>
            <a href="facturas.php" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        </div>
    </div>
</form>
<?php if ($edicion): ?>
    <form id="formEliminar" method="post" action="factura_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<script>
function fmt(n) { return '₡' + (n || 0).toLocaleString('es-CR'); }

function calcular() {
    const pres = parseFloat(document.querySelector('[name="monto_total"]').value) || 0;
    let gastado = 0;
    document.querySelectorAll('.monto-fac').forEach(i => gastado += parseFloat(i.value) || 0);
    document.getElementById('rPresupuesto').textContent = fmt(pres);
    document.getElementById('rGastado').textContent = fmt(gastado);
    const saldo = pres - gastado;
    const el = document.getElementById('rSaldo');
    el.textContent = fmt(saldo);
    el.style.color = saldo < 0 ? '#b00' : 'var(--verde-osc)';
}

function agregarNumero() {
    const html = `
    <div class="fila-num row g-2 align-items-end">
        <div class="col-md-7"><label class="form-label small">N° de factura</label>
            <input type="text" name="numero[]" class="form-control"></div>
        <div class="col-md-4"><label class="form-label small">Monto gastado (₡)</label>
            <input type="number" step="0.01" name="monto[]" class="form-control monto-fac" oninput="calcular()"></div>
        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.fila-num').remove(); calcular();"><i class="bi bi-trash"></i></button></div>
    </div>`;
    document.getElementById('numeros').insertAdjacentHTML('beforeend', html);
}

document.querySelector('[name="monto_total"]').addEventListener('input', calcular);
if (!document.querySelector('#numeros .fila-num')) agregarNumero();
calcular();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
