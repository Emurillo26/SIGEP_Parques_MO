<?php
// =====================================================================
//  Bitácora de auditoría — quién hizo qué (solo administradores)
// =====================================================================

$titulo = 'Auditoría';
$activo = 'auditoria';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

// Solo administradores
$u = usuarioActual();
if (($u['rol'] ?? '') !== 'Administrador') {
    require __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-warning mt-3">Esta sección es solo para administradores.</div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$db = getDB();

// Filtros
$q = trim($_GET['q'] ?? '');
$accionF = trim($_GET['accion'] ?? '');
$pagina = max(1, (int)($_GET['p'] ?? 1));
$porPag = 50;
$offset = ($pagina - 1) * $porPag;

$conds = []; $params = [];
if ($q !== '') { $conds[] = "(usuario_nombre LIKE ? OR tabla_afectada LIKE ? OR detalle LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($accionF !== '') { $conds[] = "accion = ?"; $params[] = $accionF; }
$where = $conds ? ' WHERE ' . implode(' AND ', $conds) : '';

$stc = $db->prepare("SELECT COUNT(*) FROM auditoria" . $where);
$stc->execute($params);
$total = (int)$stc->fetchColumn();
$totalPags = max(1, ceil($total / $porPag));

$st = $db->prepare(
    "SELECT * FROM auditoria" . $where . " ORDER BY fecha DESC LIMIT $porPag OFFSET $offset"
);
$st->execute($params);
$registros = $st->fetchAll();

$acciones = $db->query("SELECT DISTINCT accion FROM auditoria ORDER BY accion")->fetchAll(PDO::FETCH_COLUMN);

function colorAccion($a) {
    if (str_contains($a, 'elimin')) return 'background:#FDECEC;color:#b00';
    if (str_contains($a, 'cre'))    return 'background:var(--verde-claro);color:var(--verde-osc)';
    if (str_contains($a, 'edit'))   return 'background:#E8F0FB;color:#1B5DAB';
    return 'background:#F1F1EF;color:#555';
}

require __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Auditoría</h1>
        <p class="text-muted small mb-0"><?= number_format($total) ?> movimientos registrados</p>
    </div>
</div>

<form method="get" action="auditoria.php" class="row g-2 mb-3">
    <div class="col-md-7">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control border-start-0" placeholder="Buscar por usuario, módulo o detalle…">
        </div>
    </div>
    <div class="col-md-3">
        <select name="accion" class="form-select">
            <option value="">Todas las acciones</option>
            <?php foreach ($acciones as $a): ?>
                <option value="<?= htmlspecialchars($a) ?>" <?= $accionF === $a ? 'selected' : '' ?>><?= htmlspecialchars(ucfirst($a)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-verde w-100">Filtrar</button>
    </div>
</form>

<div class="card"><div class="card-body">
<?php if ($registros): ?>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="text-muted small">
                <tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Módulo</th><th>Registro</th><th>Detalle</th></tr>
            </thead>
            <tbody>
            <?php foreach ($registros as $r): ?>
                <tr>
                    <td class="small text-muted" style="white-space:nowrap"><?= date('d/m/Y H:i', strtotime($r['fecha'])) ?></td>
                    <td class="small"><?= htmlspecialchars($r['usuario_nombre'] ?: '—') ?></td>
                    <td><span class="pill" style="<?= colorAccion($r['accion']) ?>"><?= htmlspecialchars($r['accion']) ?></span></td>
                    <td class="small"><?= htmlspecialchars($r['tabla_afectada'] ?: '—') ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($r['registro_id'] ?: '—') ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($r['detalle'] ?: '—') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPags > 1): ?>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="text-muted small">Página <?= $pagina ?> de <?= $totalPags ?></span>
            <div class="btn-group">
                <?php $qs = ($q !== '' ? '&q='.urlencode($q) : '') . ($accionF !== '' ? '&accion='.urlencode($accionF) : ''); ?>
                <?php if ($pagina > 1): ?><a href="?p=<?= $pagina-1 ?><?= $qs ?>" class="btn btn-sm btn-outline-secondary">← Anterior</a><?php endif; ?>
                <?php if ($pagina < $totalPags): ?><a href="?p=<?= $pagina+1 ?><?= $qs ?>" class="btn btn-sm btn-outline-secondary">Siguiente →</a><?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
<?php else: ?>
    <p class="text-muted small mb-0 text-center py-4">No hay movimientos registrados todavía.</p>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
