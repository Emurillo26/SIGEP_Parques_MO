<?php
// =====================================================================
//  Lista de parques (tarjetas)
// =====================================================================

$titulo = 'Parques';
$activo = 'parques';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

// --- Búsqueda y filtro ---
$q = trim($_GET['q'] ?? '');
$distritoFiltro = (int)($_GET['distrito'] ?? 0);
$listaDistritos = $db->query("SELECT id, nombre FROM distritos ORDER BY nombre")->fetchAll();

$where = '';
$params = [];
$conds = [];
if ($q !== '') {
    $conds[] = "(p.nombre LIKE ? OR p.numero_finca LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($distritoFiltro > 0) {
    $conds[] = "p.distrito_id = ?";
    $params[] = $distritoFiltro;
}
if ($conds) {
    $where = " WHERE " . implode(' AND ', $conds);
}

// --- Total y paginación ---
$porPagina = 24;
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$stTot = $db->prepare("SELECT COUNT(*) FROM parques p" . $where);
$stTot->execute($params);
$total = (int)$stTot->fetchColumn();
$totalPaginas = max(1, (int)ceil($total / $porPagina));
$pagina = min($pagina, $totalPaginas);
$offset = ($pagina - 1) * $porPagina;

$sql = "SELECT p.numero, p.nombre, p.numero_finca, p.barrio,
               d.nombre AS distrito,
               inv.accesos_total, inv.acera_externa
          FROM parques p
          LEFT JOIN distritos d              ON d.id = p.distrito_id
          LEFT JOIN inventario_levantamiento inv ON inv.parque_numero = p.numero"
      . $where
      . " ORDER BY p.nombre LIMIT $porPagina OFFSET $offset";

$st = $db->prepare($sql);
$st->execute($params);
$parques = $st->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Parques</h1>
        <p class="text-muted small mb-0"><?= $total ?> parque<?= $total == 1 ? '' : 's' ?><?= $q !== '' ? ' encontrados' : ' registrados' ?></p>
    </div>
    <a href="parque_form.php" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i>Nuevo parque</a>
</div>

<!-- Buscador -->
<form method="get" action="parques.php" class="mb-3">
    <?php if ($distritoFiltro > 0): ?><input type="hidden" name="distrito" value="<?= $distritoFiltro ?>"><?php endif; ?>
    <div class="input-group">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control border-start-0"
               placeholder="Buscar parque por nombre o finca…">
        <?php if ($q !== ''): ?>
            <a href="parques.php<?= $distritoFiltro ? '?distrito='.$distritoFiltro : '' ?>" class="btn btn-outline-secondary">Limpiar</a>
        <?php endif; ?>
    </div>
</form>

<!-- Filtro por distrito -->
<?php $qDist = $q !== '' ? '&q=' . urlencode($q) : ''; ?>
<div class="d-flex gap-2 mb-3 flex-wrap">
    <a href="?<?= ltrim($qDist, '&') ?>" class="chip <?= $distritoFiltro === 0 ? 'activo' : '' ?>">Todos</a>
    <?php foreach ($listaDistritos as $d): ?>
        <a href="?distrito=<?= $d['id'] ?><?= $qDist ?>" class="chip <?= $distritoFiltro === (int)$d['id'] ? 'activo' : '' ?>"><?= htmlspecialchars($d['nombre']) ?></a>
    <?php endforeach; ?>
</div>

<!-- Tarjetas -->
<?php if ($parques): ?>
    <div class="row g-3">
        <?php foreach ($parques as $p): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="parque.php?numero=<?= (int)$p['numero'] ?>" class="text-decoration-none text-body">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="brand-logo acento-verde" style="background:var(--verde-claro);color:var(--verde-osc)">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </span>
                                <span class="small text-muted">#<?= (int)$p['numero'] ?></span>
                            </div>
                            <div class="fw-medium mb-1"><?= htmlspecialchars($p['nombre']) ?></div>
                            <div class="small text-muted mb-2">
                                <?php
                                $ubic = array_filter([$p['distrito'], $p['barrio']]);
                                echo $ubic ? htmlspecialchars(implode(' · ', $ubic))
                                           : 'Finca ' . htmlspecialchars($p['numero_finca'] ?: '—');
                                ?>
                            </div>
                            <div class="d-flex gap-2 text-muted small">
                                <?php if ($p['accesos_total'] !== null): ?>
                                    <span title="Accesos"><i class="bi bi-door-open"></i> <?= (int)$p['accesos_total'] ?></span>
                                <?php endif; ?>
                                <?php if ($p['acera_externa'] === 'Si'): ?>
                                    <span title="Tiene aceras" style="color:var(--verde)"><i class="bi bi-signpost"></i> Aceras</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="text-center text-muted py-5">
        <i class="bi bi-search fs-1 d-block mb-2"></i>
        No se encontraron parques<?= $q !== '' ? ' para "' . htmlspecialchars($q) . '"' : '' ?>.
    </div>
<?php endif; ?>

<?php if ($totalPaginas > 1): ?>
    <?php $qs = ($q !== '' ? '&q=' . urlencode($q) : '') . ($distritoFiltro ? '&distrito=' . $distritoFiltro : ''); ?>
    <nav class="d-flex justify-content-center mt-4">
        <ul class="pagination">
            <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $pagina - 1 ?><?= $qs ?>">Anterior</a>
            </li>
            <?php
            // Muestra un rango de páginas alrededor de la actual
            $ini = max(1, $pagina - 2);
            $fin = min($totalPaginas, $pagina + 2);
            for ($i = $ini; $i <= $fin; $i++): ?>
                <li class="page-item <?= $i === $pagina ? 'active' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $i ?><?= $qs ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $pagina + 1 ?><?= $qs ?>">Siguiente</a>
            </li>
        </ul>
    </nav>
    <p class="text-center text-muted small">Página <?= $pagina ?> de <?= $totalPaginas ?></p>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
