<?php
// =====================================================================
//  Hormigueros / control de plagas — agrupado por lugar (parque)
// =====================================================================

$titulo = 'Hormigueros';
$activo = 'hormigueros';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

// Agrupado por lugar, contando cuántos registros están en estado_pago = 'Pendiente'
$grupos = $db->query(
    "SELECT cp.parque_numero,
            COALESCE(p.nombre, cp.parque_nombre) AS lugar,
            COUNT(*) AS n_controles,
            COALESCE(SUM(cp.monto),0) AS monto_total,
            SUM(CASE WHEN cp.estado_pago = 'Pendiente' THEN 1 ELSE 0 END) AS activos_pago
       FROM control_plagas cp
       LEFT JOIN parques p ON p.numero = cp.parque_numero
      GROUP BY cp.parque_numero, COALESCE(p.nombre, cp.parque_nombre)
      ORDER BY lugar"
)->fetchAll();

$totMonto = $db->query("SELECT COALESCE(SUM(monto),0) FROM control_plagas")->fetchColumn();
$saldoPagar = $db->query("SELECT COALESCE(SUM(monto),0) FROM control_plagas WHERE estado_pago = 'Pendiente'")->fetchColumn();
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Hormigueros · Control de plagas</h1>
        <p class="text-muted small mb-0"><?= count($grupos) ?> lugares · Monto total ₡<?= number_format($totMonto) ?></p>
    </div>
    <a href="hormiguero_form.php" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i>Registrar control</a>
</div>

<div class="card mb-3" style="border-left:4px solid <?= $saldoPagar > 0 ? '#b00' : 'var(--verde)' ?>">
    <div class="card-body d-flex justify-content-between align-items-center py-3">
        <span class="fw-medium"><i class="bi bi-cash-coin me-2"></i>Saldo a pagar</span>
        <span class="fs-5 fw-medium" style="color:<?= $saldoPagar > 0 ? '#b00' : 'var(--verde-osc)' ?>">₡<?= number_format($saldoPagar) ?></span>
    </div>
</div>

<div class="card"><div class="card-body">
<?php if ($grupos): ?>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="text-muted small">
                <tr><th>Lugar</th><th class="text-center">Zonas / controles</th><th class="text-center">Estado de pago</th><th class="text-end">Monto total</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($grupos as $g): ?>
                <?php
                    $destino = $g['parque_numero']
                        ? 'hormiguero_parque.php?numero=' . (int)$g['parque_numero']
                        : 'hormiguero_parque.php?nombre=' . urlencode($g['lugar']);
                ?>
                <tr style="cursor:pointer" onclick="location.href='<?= $destino ?>'">
                    <td>
                        <span class="fw-medium"><?= htmlspecialchars($g['lugar'] ?: 'Sin nombre') ?></span>
                        <?php if (!$g['parque_numero']): ?><span class="badge text-bg-light ms-1">otro lugar</span><?php endif; ?>
                    </td>
                    <td class="text-center"><span class="badge rounded-pill text-bg-light"><?= (int)$g['n_controles'] ?></span></td>
                    <td class="text-center">
                        <?php if ($g['activos_pago'] > 0): ?>
                            <span class="pill" style="background:#FDECEC;color:#b00"><i class="bi bi-clock me-1"></i><?= (int)$g['activos_pago'] ?> pendiente<?= $g['activos_pago'] == 1 ? '' : 's' ?> de pago</span>
                        <?php else: ?>
                            <span class="pill acento-verde"><i class="bi bi-check-circle me-1"></i>Atendido</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">₡<?= number_format((float)$g['monto_total']) ?></td>
                    <td class="text-end text-muted"><i class="bi bi-chevron-right"></i></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p class="text-muted small mb-0 text-center py-4">Todavía no hay controles de plagas registrados.</p>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
