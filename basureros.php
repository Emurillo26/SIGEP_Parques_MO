<?php
// =====================================================================
//  Módulo de Basureros — lista, gráficos y filtros
// =====================================================================

$titulo = 'Basureros';
$activo = 'basureros';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

// --- Filtros ---
$q = trim($_GET['q'] ?? '');
$distritoFiltro = (int)($_GET['distrito'] ?? 0);
$listaDistritos = $db->query("SELECT id, nombre FROM distritos ORDER BY nombre")->fetchAll();

$conds = []; $params = [];
if ($q !== '') { $conds[] = "b.ubicacion LIKE ?"; $params[] = "%$q%"; }
if ($distritoFiltro > 0) { $conds[] = "b.distrito_id = ?"; $params[] = $distritoFiltro; }
$where = $conds ? ' WHERE ' . implode(' AND ', $conds) : '';

$st = $db->prepare(
    "SELECT b.*, d.nombre AS distrito, p.nombre AS parque
       FROM basureros b
       LEFT JOIN distritos d ON d.id = b.distrito_id
       LEFT JOIN parques   p ON p.numero = b.parque_numero"
    . $where . " ORDER BY d.nombre, b.ubicacion"
);
$st->execute($params);
$lista = $st->fetchAll();

// --- Indicadores (siempre sobre el total, no el filtro) ---
$totalBas   = (int)$db->query("SELECT COALESCE(SUM(cantidad),0) FROM basureros")->fetchColumn();
$totalUbic  = (int)$db->query("SELECT COUNT(*) FROM basureros")->fetchColumn();
$sinBasurero= (int)$db->query("SELECT COUNT(*) FROM basureros WHERE cantidad = 0")->fetchColumn();

// --- Gráfico 1: basureros por distrito ---
$porDistrito = $db->query(
    "SELECT COALESCE(d.nombre,'Sin distrito') AS distrito,
            COALESCE(SUM(b.cantidad),0) AS total
       FROM basureros b LEFT JOIN distritos d ON d.id = b.distrito_id
      GROUP BY COALESCE(d.nombre,'Sin distrito') ORDER BY total DESC"
)->fetchAll();

// --- Gráfico 2: ubicaciones por día de recolección ---
$dias = ['L' => 0, 'M' => 0, 'J' => 0, 'V' => 0];
$todas = $db->query("SELECT periodicidad FROM basureros WHERE periodicidad IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
foreach ($todas as $p) {
    foreach (explode(',', $p) as $d) {
        $d = trim($d);
        if (isset($dias[$d])) $dias[$d]++;
    }
}
$nombreDias = ['L' => 'Lunes', 'M' => 'Martes', 'J' => 'Jueves', 'V' => 'Viernes'];

// Muestra los días como pastillas
function pillsDias($p) {
    if (!$p) return '<span class="text-muted">—</span>';
    $out = '';
    foreach (explode(',', $p) as $d) {
        $d = trim($d);
        if ($d !== '') $out .= '<span class="badge rounded-pill text-bg-light me-1">' . htmlspecialchars($d) . '</span>';
    }
    return $out ?: '<span class="text-muted">—</span>';
}
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-0">Basureros</h1>
    </div>
    <div class="d-flex gap-2">
        <button onclick="exportarExcel()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Excel</button>
        <button onclick="imprimir(false)" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i>PDF completo</button>
        <button onclick="imprimir(true)" class="btn btn-sm btn-outline-secondary"><i class="bi bi-bar-chart me-1"></i>PDF gráficos</button>
        <a href="basurero_form.php" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i>Nueva ubicación</a>
    </div>
</div>

<!-- Encabezado que solo sale al imprimir -->
<div class="titulo-print mb-3">
    <h1 style="margin:0;font-size:1.4rem">Basureros · Parques MO</h1>
    <p style="color:#666;margin:2px 0 0;font-size:.9rem">Municipalidad de Montes de Oca · <?= date('d/m/Y') ?></p>
    <hr>
</div>

<!-- Indicadores -->
<div class="row g-3 mb-4 ocultar-en-graficos">
    <div class="col-6 col-lg-4">
        <div class="card stat-card acento-verde h-100"><div class="card-body">
            <i class="bi bi-trash3-fill fs-4"></i>
            <div class="fs-3 fw-medium mt-2"><?= number_format($totalBas) ?></div>
            <div class="small">Basureros en total</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card stat-card h-100"><div class="card-body">
            <i class="bi bi-geo-alt fs-4 text-secondary"></i>
            <div class="fs-3 fw-medium mt-2"><?= number_format($totalUbic) ?></div>
            <div class="small text-muted">Ubicaciones</div>
        </div></div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card stat-card h-100"><div class="card-body">
            <i class="bi bi-exclamation-triangle fs-4 text-warning"></i>
            <div class="fs-3 fw-medium mt-2" style="color:<?= $sinBasurero > 0 ? '#b00' : 'inherit' ?>"><?= number_format($sinBasurero) ?></div>
            <div class="small text-muted">Ubicaciones sin basurero</div>
        </div></div>
    </div>
</div>

<!-- Gráficos -->
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 mb-3">Basureros por distrito</h2>
            <canvas id="chBasDistrito" height="150"></canvas>
        </div></div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 mb-3">Ubicaciones por día de recolección</h2>
            <canvas id="chBasDias" height="150"></canvas>
        </div></div>
    </div>
</div>

<!-- Buscador y filtro -->
<form method="get" action="basureros.php" class="mb-3">
    <?php if ($distritoFiltro > 0): ?><input type="hidden" name="distrito" value="<?= $distritoFiltro ?>"><?php endif; ?>
    <div class="input-group">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control border-start-0" placeholder="Buscar ubicación…">
        <?php if ($q !== ''): ?><a href="basureros.php<?= $distritoFiltro ? '?distrito='.$distritoFiltro : '' ?>" class="btn btn-outline-secondary">Limpiar</a><?php endif; ?>
    </div>
</form>

<?php $qDist = $q !== '' ? '&q=' . urlencode($q) : ''; ?>
<div class="d-flex gap-2 mb-3 flex-wrap">
    <a href="?<?= ltrim($qDist,'&') ?>" class="chip <?= $distritoFiltro === 0 ? 'activo' : '' ?>">Todos</a>
    <?php foreach ($listaDistritos as $d): ?>
        <a href="?distrito=<?= $d['id'] ?><?= $qDist ?>" class="chip <?= $distritoFiltro === (int)$d['id'] ? 'activo' : '' ?>"><?= htmlspecialchars($d['nombre']) ?></a>
    <?php endforeach; ?>
</div>

<!-- Tabla -->
<div class="card ocultar-en-graficos"><div class="card-body">
<?php if ($lista): ?>
    <p class="text-muted small mb-2"><?= count($lista) ?> ubicación<?= count($lista) == 1 ? '' : 'es' ?></p>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="text-muted small">
                <tr><th>Ubicación</th><th>Distrito</th><th class="text-center">Cantidad</th><th>Recolección</th><th>Observaciones</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($lista as $b): ?>
                <tr>
                    <td>
                        <?php if ($b['parque_numero']): ?>
                            <a href="parque.php?numero=<?= (int)$b['parque_numero'] ?>" class="text-decoration-none"><?= htmlspecialchars($b['ubicacion']) ?></a>
                        <?php else: ?>
                            <?= htmlspecialchars($b['ubicacion']) ?>
                        <?php endif; ?>
                    </td>
                    <td class="small text-muted"><?= htmlspecialchars($b['distrito'] ?: '—') ?></td>
                    <td class="text-center">
                        <?php if ((int)$b['cantidad'] === 0): ?>
                            <span class="pill" style="background:#FDECEC;color:#b00">0</span>
                        <?php else: ?>
                            <span class="pill acento-verde"><?= (int)$b['cantidad'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= pillsDias($b['periodicidad']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($b['observaciones'] ?: '—') ?></td>
                    <td class="text-end"><a href="basurero_form.php?id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p class="text-muted small mb-0 text-center py-4">No se encontraron ubicaciones.</p>
<?php endif; ?>
</div></div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
const VERDE = '#639922', AZUL = '#378ADD';
new Chart(document.getElementById('chBasDistrito'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($porDistrito, 'distrito')) ?>,
        datasets: [{ label: 'Basureros', data: <?= json_encode(array_map('intval', array_column($porDistrito, 'total'))) ?>, backgroundColor: VERDE, borderRadius: 4 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
new Chart(document.getElementById('chBasDias'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_values($nombreDias)) ?>,
        datasets: [{ label: 'Ubicaciones', data: <?= json_encode(array_values($dias)) ?>, backgroundColor: AZUL, borderRadius: 4 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

// Exportar a Excel (con anchos de columna y filtros)
function exportarExcel() {
    const datos = <?= json_encode(array_map(fn($b) => [
        'N°'                  => $b['numero'] ?? '',
        'Ubicación'           => $b['ubicacion'],
        'Distrito'            => $b['distrito'] ?? '',
        'Cantidad'            => (int)$b['cantidad'],
        'Días de recolección' => $b['periodicidad'] ?? '',
        'Observaciones'       => $b['observaciones'] ?? '',
    ], $lista), JSON_UNESCAPED_UNICODE) ?>;

    const ws = XLSX.utils.json_to_sheet(datos);
    ws['!cols'] = [ {wch:6}, {wch:42}, {wch:14}, {wch:10}, {wch:20}, {wch:40} ];
    ws['!autofilter'] = { ref: ws['!ref'] };

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Basureros');
    XLSX.writeFile(wb, 'basureros.xlsx');
}

// Imprimir / PDF. soloGraficos = true esconde indicadores y tabla.
function imprimir(soloGraficos) {
    if (soloGraficos) document.body.classList.add('solo-graficos');
    window.print();
    setTimeout(() => document.body.classList.remove('solo-graficos'), 500);
}
</script>

<script>
// --- Descarga individual de cada gráfico como PNG ---
document.querySelectorAll('.card').forEach(function (card) {
    const canvas = card.querySelector('canvas');
    if (!canvas) return;
    const titulo = card.querySelector('h2, h3');
    if (!titulo) return;
    const nombre = titulo.textContent.trim().toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
    const fila = document.createElement('div');
    fila.className = 'd-flex justify-content-between align-items-center mb-3';
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'btn btn-sm btn-light no-print';
    btn.title = 'Descargar este gráfico';
    btn.innerHTML = '<i class="bi bi-download"></i>';
    btn.onclick = function () {
        const temp = document.createElement('canvas');
        temp.width = canvas.width; temp.height = canvas.height;
        const ctx = temp.getContext('2d');
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, temp.width, temp.height);
        ctx.drawImage(canvas, 0, 0);
        const a = document.createElement('a');
        a.href = temp.toDataURL('image/png', 1.0);
        a.download = nombre + '.png';
        a.click();
    };
    titulo.parentNode.insertBefore(fila, titulo);
    titulo.classList.remove('mb-3');
    titulo.classList.add('mb-0');
    fila.appendChild(titulo);
    fila.appendChild(btn);
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
