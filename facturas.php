<?php
// =====================================================================
//  Órdenes de pedido (tarjetas) — presupuesto, gastado y saldo
// =====================================================================

$titulo = 'Facturas';
$activo = 'facturas';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

$ordenes = $db->query(
    "SELECT f.*,
            COUNT(fn.id) AS num_fac,
            COALESCE(SUM(fn.monto),0) AS gastado
       FROM facturas f
       LEFT JOIN factura_numeros fn ON fn.factura_id = f.id
      GROUP BY f.id
      ORDER BY f.anio DESC, f.proveedor"
)->fetchAll();

$totalPresupuesto = $db->query("SELECT COALESCE(SUM(monto_total),0) FROM facturas")->fetchColumn();
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Órdenes de pedido</h1>
        <p class="text-muted small mb-0"><?= count($ordenes) ?> órdenes · Presupuesto total: <b>₡<?= number_format($totalPresupuesto) ?></b></p>
    </div>
    <a href="factura_form.php" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i>Nueva orden</a>
</div>

<?php if ($ordenes): ?>
    <div class="row g-3">
        <?php foreach ($ordenes as $o): ?>
            <?php
                $pres = (float)$o['monto_total'];
                $gastado = (float)$o['gastado'];
                $saldo = $pres - $gastado;
                $pct = $pres > 0 ? min(100, round($gastado / $pres * 100)) : 0;
            ?>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="orden.php?id=<?= (int)$o['id'] ?>" class="text-decoration-none text-body">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="brand-logo acento-verde" style="background:var(--verde-claro);color:var(--verde-osc)">
                                    <i class="bi bi-receipt"></i>
                                </span>
                                <span class="badge rounded-pill text-bg-light">
                                    <i class="bi bi-file-earmark-text me-1"></i><?= (int)$o['num_fac'] ?> factura<?= $o['num_fac'] == 1 ? '' : 's' ?>
                                </span>
                            </div>
                            <div class="fw-medium mb-1"><?= htmlspecialchars($o['proveedor'] ?: 'Sin empresa') ?></div>
                            <div class="small text-muted mb-3">
                                <?= htmlspecialchars($o['anio'] ?: '—') ?>
                                <?php if ($o['oc']): ?> · <?= htmlspecialchars($o['oc']) ?><?php endif; ?>
                            </div>

                            <!-- Barra de uso del presupuesto -->
                            <div class="mb-1" style="height:8px;background:var(--surface-1);border-radius:4px;overflow:hidden;">
                                <div style="width:<?= $pct ?>%;height:100%;background:<?= $saldo < 0 ? '#b00' : 'var(--verde)' ?>;"></div>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-muted">Gastado ₡<?= number_format($gastado) ?></span>
                                <span style="color:<?= $saldo < 0 ? '#b00' : 'var(--verde-osc)' ?>">Saldo ₡<?= number_format($saldo) ?></span>
                            </div>
                            <div class="small text-muted mt-2">Presupuesto: ₡<?= number_format($pres) ?></div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="text-center text-muted py-5"><i class="bi bi-receipt fs-1 d-block mb-2"></i>Todavía no hay órdenes registradas.</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
