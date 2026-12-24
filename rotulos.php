<?php
// =====================================================================
//  Lista de inspecciones de rótulos
// =====================================================================

$titulo = 'Rótulos';
$activo = 'rotulos';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();
$rotulos = $db->query(
    "SELECT r.id, r.parque_numero, p.nombre, r.rot_no_fumado, r.rot_tenencia, r.rot_nombre_normas, r.fecha_inspeccion
       FROM rotulos r JOIN parques p ON p.numero = r.parque_numero
      ORDER BY r.fecha_inspeccion DESC, r.id DESC"
)->fetchAll();

// Helper para el iconito Si/No
function siNo($v) {
    if ($v === 'Si') return '<i class="bi bi-check-circle-fill" style="color:var(--verde)"></i>';
    if ($v === 'No') return '<i class="bi bi-x-circle-fill text-danger"></i>';
    return '<span class="text-muted">—</span>';
}
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Rótulos</h1>
        <p class="text-muted small mb-0"><?= count($rotulos) ?> inspecciones</p>
    </div>
    <a href="rotulo_form.php" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i>Registrar rótulo</a>
</div>

<div class="card"><div class="card-body">
<?php if ($rotulos): ?>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="text-muted small">
                <tr><th>Parque</th><th class="text-center">No fumado</th><th class="text-center">Tenencia</th><th class="text-center">Nombre y normas</th><th>Fecha</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($rotulos as $r): ?>
                <tr>
                    <td><a href="parque.php?numero=<?= (int)$r['parque_numero'] ?>" class="text-decoration-none"><?= htmlspecialchars($r['nombre']) ?></a></td>
                    <td class="text-center"><?= siNo($r['rot_no_fumado']) ?></td>
                    <td class="text-center"><?= siNo($r['rot_tenencia']) ?></td>
                    <td class="text-center"><?= siNo($r['rot_nombre_normas']) ?></td>
                    <td class="small text-muted"><?= $r['fecha_inspeccion'] ? date('d/m/Y', strtotime($r['fecha_inspeccion'])) : '—' ?></td>
                    <td class="text-end"><a href="rotulo_form.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p class="text-muted small mb-0 text-center py-4">Todavía no hay inspecciones de rótulos.</p>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
