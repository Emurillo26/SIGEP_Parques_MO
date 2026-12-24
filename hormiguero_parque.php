<?php
// =====================================================================
//  Ficha de hormigueros de un lugar: todas sus zonas / controles
// =====================================================================

$activo = 'hormigueros';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$numero = isset($_GET['numero']) ? (int)$_GET['numero'] : 0;
$nombre = trim($_GET['nombre'] ?? '');

if ($numero > 0) {
    $np = $db->prepare("SELECT nombre FROM parques WHERE numero = ?");
    $np->execute([$numero]);
    $lugar = $np->fetchColumn();
    $esParque = true;
    $st = $db->prepare("SELECT * FROM control_plagas WHERE parque_numero = ? ORDER BY id");
    $st->execute([$numero]);
} else {
    $lugar = $nombre;
    $esParque = false;
    $st = $db->prepare("SELECT * FROM control_plagas WHERE parque_numero IS NULL AND parque_nombre = ? ORDER BY id");
    $st->execute([$nombre]);
}
$controles = $st->fetchAll();

if (!$controles && !$lugar) { header('Location: hormigueros.php'); exit; }

$titulo = $lugar ?: 'Lugar';

// Totales basados en la nueva lógica independiente
$totMonto = 0; $totInterv = 0; $activosPago = 0; $saldoPagar = 0;
foreach ($controles as $c) {
    $totMonto += (float)$c['monto'];
    if ($c['estado_pago'] === 'Pendiente') {
        $saldoPagar += (float)$c['monto'];
        $activosPago++;
    }
}

$fechasPorControl = [];
$facturasPorControl = [];
foreach ($controles as $c) {
    $fi = $db->prepare("SELECT fecha FROM intervenciones WHERE control_plaga_id = ? ORDER BY fecha");
    $fi->execute([$c['id']]);
    $fechasPorControl[$c['id']] = $fi->fetchAll(PDO::FETCH_COLUMN);
    $totInterv += count($fechasPorControl[$c['id']]);

    $ff = $db->prepare("SELECT numero, monto FROM plaga_facturas WHERE control_plaga_id = ? ORDER BY id");
    $ff->execute([$c['id']]);
    $facturasPorControl[$c['id']] = $ff->fetchAll();
}

$paramLugar = $numero > 0 ? 'parque=' . $numero : '';

require __DIR__ . '/includes/header.php';
?>

<a href="hormigueros.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver a hormigueros</a>

<div class="d-flex justify-content-between align-items-start my-3 flex-wrap gap-2">
    <div class="d-flex gap-3 align-items-center">
        <span class="login-logo"><i class="bi bi-bug"></i></span>
        <div>
            <h1 class="h4 mb-1"><?= htmlspecialchars($lugar ?: 'Sin nombre') ?>
                <?php if (!$esParque): ?><span class="badge text-bg-light fs-6">otro lugar</span><?php endif; ?>
            </h1>
            <p class="text-muted small mb-0"><?= count($controles) ?> zona<?= count($controles) == 1 ? '' : 's' ?> / control<?= count($controles) == 1 ? '' : 'es' ?></p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <?php if ($esParque): ?>
            <a href="parque.php?numero=<?= $numero ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-tree me-1"></i>Ver parque</a>
        <?php endif; ?>
        <a href="hormiguero_form.php?<?= $paramLugar ?>" class="btn btn-verde btn-sm rounded-pill"><i class="bi bi-plus-lg me-1"></i>Nuevo control</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card stat-card acento-verde h-100"><div class="card-body">
        <div class="small">Monto total</div><div class="fs-5 fw-medium">₡<?= number_format($totMonto) ?></div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body">
        <div class="small text-muted">Intervenciones</div><div class="fs-5 fw-medium"><?= $totInterv ?></div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body">
        <div class="small text-muted">Controles sin pagar</div><div class="fs-5 fw-medium" style="color:<?= $activosPago > 0 ? '#b00' : 'var(--verde-osc)' ?>"><?= $activosPago ?></div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card h-100" style="border-left:4px solid <?= $saldoPagar > 0 ? '#b00' : 'var(--verde)' ?>"><div class="card-body">
        <div class="small text-muted">Saldo a pagar</div><div class="fs-5 fw-medium" style="color:<?= $saldoPagar > 0 ? '#b00' : 'var(--verde-osc)' ?>">₡<?= number_format($saldoPagar) ?></div>
    </div></div></div>
</div>

<?php foreach ($controles as $c): ?>
    <div class="card mb-3"><div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h2 class="h6 mb-1"><?= htmlspecialchars($c['ubicacion'] ?: 'Zona sin nombre') ?></h2>
                <div class="small text-muted"><?= htmlspecialchars($c['estado'] ?: '—') ?></div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <?php if ($c['estado_pago'] === 'Pendiente'): ?>
                    <span class="pill" style="background:#FDECEC;color:#b00"><i class="bi bi-clock me-1"></i>Pendiente de pago</span>
                <?php else: ?>
                    <span class="pill acento-verde"><i class="bi bi-check-circle me-1"></i>Atendido</span>
                <?php endif; ?>

                <?php if ($c['plaga_activa'] === 'Activo'): ?>
                    <span class="badge text-bg-danger">Hormiguero Activo</span>
                <?php elseif ($c['plaga_activa'] === 'Inactivo'): ?>
                    <span class="badge text-bg-light">Hormiguero Inactivo</span>
                <?php endif; ?>
                
                <a href="hormiguero_form.php?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
            </div>
        </div>

        <div class="row small text-muted g-2 mb-2">
            <div class="col-md-3">Monto: <span class="text-body">₡<?= number_format((float)$c['monto']) ?></span></div>
            <div class="col-md-3">Medición: <span class="text-body"><?= htmlspecialchars($c['medicion'] ?: '—') ?></span></div>
            <div class="col-md-3">Reporte: <span class="text-body"><?= $c['fecha_reporte'] ? date('d/m/Y', strtotime($c['fecha_reporte'])) : '—' ?></span></div>
            <div class="col-md-3">Medición: <span class="text-body"><?= $c['fecha_medicion'] ? date('d/m/Y', strtotime($c['fecha_medicion'])) : '—' ?></span></div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="small text-muted mb-1"><i class="bi bi-calendar-check me-1"></i>Intervenciones (<?= count($fechasPorControl[$c['id']]) ?>)</div>
                <?php if ($fechasPorControl[$c['id']]): ?>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($fechasPorControl[$c['id']] as $f): ?>
                            <span class="badge text-bg-light"><?= date('d/m/Y', strtotime($f)) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?><span class="small text-muted">Sin fechas</span><?php endif; ?>
            </div>
            <div class="col-md-6">
                <div class="small text-muted mb-1"><i class="bi bi-receipt me-1"></i>Facturas (<?= count($facturasPorControl[$c['id']]) ?>)</div>
                <?php if ($facturasPorControl[$c['id']]): ?>
                    <ul class="list-unstyled small mb-0">
                        <?php foreach ($facturasPorControl[$c['id']] as $ft): ?>
                            <li><?= htmlspecialchars($ft['numero'] ?: '—') ?><?php if ($ft['monto'] !== null): ?> · ₡<?= number_format((float)$ft['monto']) ?><?php endif; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?><span class="small text-muted">Sin facturas</span><?php endif; ?>
            </div>
        </div>

        <?php if ($c['observaciones']): ?>
            <div class="small text-muted mt-2">Obs: <span class="text-body"><?= htmlspecialchars($c['observaciones']) ?></span></div>
        <?php endif; ?>
    </div></div>
<?php endforeach; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
