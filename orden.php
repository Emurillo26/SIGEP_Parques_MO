<?php
// =====================================================================
//  Ficha de una orden de pedido (presupuesto, gastado, saldo calculado)
// =====================================================================

$activo = 'facturas';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);

$st = $db->prepare("SELECT * FROM facturas WHERE id = ?");
$st->execute([$id]);
$o = $st->fetch();

if (!$o) {
    $titulo = 'Orden no encontrada';
    require __DIR__ . '/includes/header.php';
    echo '<div class="text-center text-muted py-5">Esa orden no existe. <a href="facturas.php">Volver</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$titulo = $o['proveedor'] ?: 'Orden';

$facs = $db->prepare("SELECT numero, monto FROM factura_numeros WHERE factura_id = ? ORDER BY id");
$facs->execute([$id]);
$facs = $facs->fetchAll();

$presupuesto = (float)$o['monto_total'];
$gastado = 0;
foreach ($facs as $x) $gastado += (float)$x['monto'];
$saldo = $presupuesto - $gastado;
$pct = $presupuesto > 0 ? min(100, round($gastado / $presupuesto * 100)) : 0;

require __DIR__ . '/includes/header.php';
?>

<a href="facturas.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver a órdenes</a>

<div class="d-flex justify-content-between align-items-start my-3 flex-wrap gap-2">
    <div class="d-flex gap-3 align-items-center">
        <span class="login-logo"><i class="bi bi-receipt"></i></span>
        <div>
            <h1 class="h4 mb-1"><?= htmlspecialchars($o['proveedor'] ?: 'Sin empresa') ?></h1>
            <p class="text-muted small mb-0">
                <?= htmlspecialchars($o['anio'] ?: 'Sin año') ?>
                <?php if ($o['oc']): ?> · OC <?= htmlspecialchars($o['oc']) ?><?php endif; ?>
            </p>
        </div>
    </div>
    <a href="factura_form.php?id=<?= (int)$o['id'] ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-pencil me-1"></i>Editar</a>
</div>

<!-- Resumen -->
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-4">
        <div class="card stat-card acento-verde h-100"><div class="card-body">
            <div class="small">Presupuesto</div>
            <div class="fs-4 fw-medium">₡<?= number_format($presupuesto) ?></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="small text-muted">Gastado (<?= count($facs) ?> factura<?= count($facs) == 1 ? '' : 's' ?>)</div>
            <div class="fs-4 fw-medium">₡<?= number_format($gastado) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="small text-muted">Saldo restante</div>
            <div class="fs-4 fw-medium" style="color:<?= $saldo < 0 ? '#b00' : 'var(--verde-osc)' ?>">₡<?= number_format($saldo) ?></div>
        </div></div>
    </div>
</div>

<!-- Barra de uso del presupuesto -->
<div class="card mb-4"><div class="card-body">
    <div class="d-flex justify-content-between small mb-2">
        <span class="text-muted">Uso del presupuesto</span>
        <span class="fw-medium"><?= $pct ?>%</span>
    </div>
    <div style="height:12px;background:var(--surface-1);border-radius:6px;overflow:hidden;">
        <div style="width:<?= $pct ?>%;height:100%;background:<?= $saldo < 0 ? '#b00' : 'var(--verde)' ?>;"></div>
    </div>
    <?php if ($saldo < 0): ?>
        <p class="small mb-0 mt-2" style="color:#b00"><i class="bi bi-exclamation-triangle me-1"></i>El gasto supera el presupuesto.</p>
    <?php endif; ?>
</div></div>

<!-- Desglose de facturas -->
<div class="card"><div class="card-body">
    <h2 class="h6 mb-3">Desglose de facturas gastadas</h2>
    <?php if ($facs): ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="text-muted small">
                    <tr><th>N° de factura</th><th class="text-end">Monto gastado</th></tr>
                </thead>
                <tbody>
                <?php foreach ($facs as $x): ?>
                    <tr>
                        <td><?= htmlspecialchars($x['numero'] ?: '—') ?></td>
                        <td class="text-end"><?= $x['monto'] !== null ? '₡' . number_format((float)$x['monto']) : '<span class="text-muted">—</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-medium"><td class="text-end">Total gastado</td><td class="text-end">₡<?= number_format($gastado) ?></td></tr>
                </tfoot>
            </table>
        </div>
    <?php else: ?>
        <p class="text-muted small mb-0">Esta orden todavía no tiene facturas gastadas.</p>
    <?php endif; ?>
</div></div>

<?php if ($o['observaciones']): ?>
    <div class="card mt-3"><div class="card-body">
        <h2 class="h6 mb-2">Observaciones</h2>
        <p class="mb-0 small"><?= nl2br(htmlspecialchars($o['observaciones'])) ?></p>
    </div></div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
