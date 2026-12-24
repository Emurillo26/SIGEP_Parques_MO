<?php
// =====================================================================
//  Lista general de inspecciones (plagas + descargas de agua)
// =====================================================================

$titulo = 'Inspecciones';
$activo = 'inspecciones';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

// Control de plagas
$plagas = $db->query(
    "SELECT p.numero, p.nombre, cp.fecha_reporte AS fecha, cp.estado, 'Control de plagas' AS tipo
       FROM control_plagas cp JOIN parques p ON p.numero = cp.parque_numero"
)->fetchAll();

// Descargas de agua
$aguas = $db->query(
    "SELECT p.numero, p.nombre, ra.fecha_reporte AS fecha, ra.estado, 'Descarga de aguas' AS tipo
       FROM reportes_aguas ra JOIN parques p ON p.numero = ra.parque_numero"
)->fetchAll();

// Especies vegetales
$veg = $db->query(
    "SELECT p.numero, p.nombre, iv.fecha_inspeccion AS fecha, 'Registrado' AS estado, 'Especies vegetales' AS tipo
       FROM inspecciones_vegetacion iv JOIN parques p ON p.numero = iv.parque_numero"
)->fetchAll();

// Unir y ordenar por fecha (más reciente primero)
$todas = array_merge($plagas, $aguas, $veg);
usort($todas, fn($a, $b) => strcmp($b['fecha'] ?? '', $a['fecha'] ?? ''));
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Inspecciones</h1>
        <p class="text-muted small mb-0"><?= count($todas) ?> registros</p>
    </div>
    <a href="inspeccion_form.php" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i>Registrar inspección</a>
</div>

<div class="card"><div class="card-body">
<?php if ($todas): ?>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="text-muted small">
                <tr><th>Parque</th><th>Tipo</th><th>Fecha</th><th>Estado</th></tr>
            </thead>
            <tbody>
            <?php foreach ($todas as $x): ?>
                <tr>
                    <td><a href="parque.php?numero=<?= (int)$x['numero'] ?>" class="text-decoration-none"><?= htmlspecialchars($x['nombre']) ?></a></td>
                    <td class="small text-muted"><?= htmlspecialchars($x['tipo']) ?></td>
                    <td class="small text-muted"><?= $x['fecha'] ? date('d/m/Y', strtotime($x['fecha'])) : '—' ?></td>
                    <td><span class="pill acento-verde"><?= htmlspecialchars($x['estado'] ?: 'Registrado') ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p class="text-muted small mb-0 text-center py-4">Todavía no hay inspecciones registradas.</p>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
