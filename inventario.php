<?php
// =====================================================================
//  Vista general del inventario (resumen por parque)
// =====================================================================

$titulo = 'Inventario';
$activo = 'inventario';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

// Totales generales
$totMob   = $db->query("SELECT COUNT(*) FROM mobiliario")->fetchColumn();
$totCanch = $db->query("SELECT COUNT(*) FROM canchas WHERE existe = 'Si'")->fetchColumn();
$totZv    = $db->query("SELECT COUNT(*) FROM zonas_verdes WHERE existe = 'Si'")->fetchColumn();
$totCerr  = $db->query("SELECT COUNT(*) FROM cerramientos WHERE existe = 'Si'")->fetchColumn();

// Resumen por parque
$filas = $db->query(
    "SELECT p.numero, p.nombre, inv.accesos_total,
            (SELECT COUNT(*) FROM mobiliario m WHERE m.parque_numero = p.numero) AS mob,
            (SELECT existe FROM canchas c WHERE c.parque_numero = p.numero LIMIT 1) AS cancha,
            (SELECT existe FROM zonas_verdes z WHERE z.parque_numero = p.numero LIMIT 1) AS zverde
       FROM parques p
       LEFT JOIN inventario_levantamiento inv ON inv.parque_numero = p.numero
      ORDER BY p.nombre"
)->fetchAll();

function siNoBadge($v) {
    if ($v === 'Si') return '<i class="bi bi-check-circle-fill" style="color:var(--verde)"></i>';
    if ($v === 'No') return '<i class="bi bi-dash-circle text-muted"></i>';
    return '<span class="text-muted">—</span>';
}
?>

<h1 class="h4 mb-3">Inventario general</h1>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card stat-card acento-verde h-100"><div class="card-body">
        <i class="bi bi-bench fs-4"></i><div class="fs-3 fw-medium mt-2"><?= number_format($totMob) ?></div><div class="small">Mobiliario</div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body">
        <i class="bi bi-dribbble fs-4 text-primary"></i><div class="fs-3 fw-medium mt-2"><?= number_format($totCanch) ?></div><div class="small text-muted">Canchas</div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body">
        <i class="bi bi-tree fs-4 text-success"></i><div class="fs-3 fw-medium mt-2"><?= number_format($totZv) ?></div><div class="small text-muted">Con zonas verdes</div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body">
        <i class="bi bi-bounding-box fs-4 text-secondary"></i><div class="fs-3 fw-medium mt-2"><?= number_format($totCerr) ?></div><div class="small text-muted">Cerramientos</div>
    </div></div></div>
</div>

<div class="card"><div class="card-body">
    <h2 class="h6 mb-3">Resumen por parque</h2>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="text-muted small">
                <tr><th>Parque</th><th class="text-center">Accesos</th><th class="text-center">Mobiliario</th><th class="text-center">Canchas</th><th class="text-center">Zonas verdes</th></tr>
            </thead>
            <tbody>
            <?php foreach ($filas as $f): ?>
                <tr>
                    <td><a href="parque.php?numero=<?= (int)$f['numero'] ?>" class="text-decoration-none"><?= htmlspecialchars($f['nombre']) ?></a></td>
                    <td class="text-center"><?= $f['accesos_total'] !== null ? (int)$f['accesos_total'] : '<span class="text-muted">—</span>' ?></td>
                    <td class="text-center"><?= (int)$f['mob'] ?></td>
                    <td class="text-center"><?= siNoBadge($f['cancha']) ?></td>
                    <td class="text-center"><?= siNoBadge($f['zverde']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
