<?php
// =====================================================================
//  Módulo de Iluminación (FSP-23) — priorización de iluminación
// =====================================================================

$titulo = 'Iluminación';
$activo = 'iluminacion';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

// --- Filtros ---
$q = trim($_GET['q'] ?? '');
$distritoFiltro = (int)($_GET['distrito'] ?? 0);
$listaDistritos = $db->query("SELECT id, nombre FROM distritos ORDER BY nombre")->fetchAll();

$conds = []; $params = [];
if ($q !== '') { $conds[] = "i.nombre LIKE ?"; $params[] = "%$q%"; }
if ($distritoFiltro > 0) { $conds[] = "i.distrito_id = ?"; $params[] = $distritoFiltro; }
$where = $conds ? ' WHERE ' . implode(' AND ', $conds) : '';

// Ordenado por puntuación (los más urgentes primero)
$st = $db->prepare(
    "SELECT i.*, d.nombre AS distrito
       FROM iluminacion i
       LEFT JOIN distritos d ON d.id = i.distrito_id"
    . $where . " ORDER BY i.puntuacion_total DESC, i.nombre"
);
$st->execute($params);
$lista = $st->fetchAll();

// --- Indicadores ---
$totPredios = (int)$db->query("SELECT COUNT(*) FROM iluminacion")->fetchColumn();
$conPostes  = (int)$db->query("SELECT COUNT(*) FROM iluminacion WHERE con_postes = 'Si'")->fetchColumn();
$sinPostes  = (int)$db->query("SELECT COUNT(*) FROM iluminacion WHERE con_postes = 'No'")->fetchColumn();
$lumFunc    = (int)$db->query("SELECT COALESCE(SUM(lum_funcionan),0) FROM iluminacion")->fetchColumn();
$lumNoFunc  = (int)$db->query("SELECT COALESCE(SUM(lum_no_funcionan),0) FROM iluminacion")->fetchColumn();

// --- Gráfico: nivel de oscuridad ---
$osc = $db->query(
    "SELECT
        SUM(pct_oscuridad >= 0.9) AS muy_oscuro,
        SUM(pct_oscuridad >= 0.5 AND pct_oscuridad < 0.9) AS oscuro,
        SUM(pct_oscuridad > 0 AND pct_oscuridad < 0.5) AS parcial,
        SUM(pct_oscuridad = 0) AS iluminado
     FROM iluminacion WHERE pct_oscuridad IS NOT NULL"
)->fetch();

// --- Gráfico: avance del trámite (pasos secuenciales) ---
$pasoEstudio  = (int)$db->query("SELECT COUNT(*) FROM iluminacion WHERE est_ing_cnfl IS NOT NULL AND est_ing_cnfl <> ''")->fetchColumn();
$pasoPlano    = (int)$db->query("SELECT COUNT(*) FROM iluminacion WHERE plano_electro IS NOT NULL AND plano_electro <> ''")->fetchColumn();
$pasoSolicitud= (int)$db->query("SELECT COUNT(*) FROM iluminacion WHERE solicitud_cnfl IS NOT NULL AND solicitud_cnfl <> ''")->fetchColumn();
$sinGestion   = $totPredios - $pasoEstudio;

// --- Gráfico: predios por distrito ---
$porDistrito = $db->query(
    "SELECT COALESCE(d.nombre,'Sin distrito') AS distrito, COUNT(*) AS total
       FROM iluminacion i LEFT JOIN distritos d ON d.id = i.distrito_id
      GROUP BY COALESCE(d.nombre,'Sin distrito') ORDER BY total DESC"
)->fetchAll();

// Muestra el % de oscuridad con color
function pillOscuridad($v) {
    if ($v === null) return '<span class="text-muted">—</span>';
    $p = round((float)$v * 100);
    if ($p >= 90)      $st = 'background:#FDECEC;color:#b00';
    elseif ($p >= 50)  $st = 'background:#FFF3E0;color:#B36B00';
    elseif ($p > 0)    $st = 'background:#FFF9E6;color:#8A6D00';
    else               $st = 'background:var(--verde-claro);color:var(--verde-osc)';
    return '<span class="pill" style="' . $st . '">' . $p . '%</span>';
}

// Paso del trámite en el que va
function pasoTramite($r) {
    if (!empty($r['solicitud_cnfl'])) return ['Solicitud a CNFL', 'var(--verde-claro)', 'var(--verde-osc)'];
    if (!empty($r['plano_electro'])) return ['Plano electromecánico', '#E8F0FB', '#1B5DAB'];
    if (!empty($r['est_ing_cnfl']))  return ['Estudio de ingeniería', '#FFF3E0', '#B36B00'];
    return ['Sin gestión', '#F1F1EF', '#77776F'];
}
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-0">Iluminación</h1>
    </div>
    <div class="d-flex gap-2">
        <button onclick="exportarExcel()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Excel</button>
        <button onclick="imprimir(false)" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i>PDF completo</button>
        <button onclick="imprimir(true)" class="btn btn-sm btn-outline-secondary"><i class="bi bi-bar-chart me-1"></i>PDF gráficos</button>
        <a href="iluminacion_form.php" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i>Nuevo predio</a>
    </div>
</div>

<!-- Encabezado que solo sale en el PDF -->
<div class="titulo-print mb-3">
    <h1 style="font-size:20px;margin:0">Iluminación · SIGEP Parques MO</h1>
    <p style="font-size:12px;color:#666;margin:2px 0 0">Municipalidad de Montes de Oca · <?= date('d/m/Y') ?></p>
</div>

<div style="display:none">
</div>

<!-- Indicadores -->
<div class="row g-3 mb-4 ocultar-en-graficos">
    <div class="col-6 col-lg-3">
        <div class="card stat-card acento-verde h-100"><div class="card-body">
            <i class="bi bi-lightbulb-fill fs-4"></i>
            <div class="fs-3 fw-medium mt-2"><?= $totPredios ?></div>
            <div class="small">Predios evaluados</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100"><div class="card-body">
            <i class="bi bi-lamp fs-4 text-secondary"></i>
            <div class="fs-3 fw-medium mt-2"><?= $conPostes ?></div>
            <div class="small text-muted">Con postes</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100"><div class="card-body">
            <i class="bi bi-x-circle fs-4 text-danger"></i>
            <div class="fs-3 fw-medium mt-2" style="color:#b00"><?= $sinPostes ?></div>
            <div class="small text-muted">Sin postes</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100"><div class="card-body">
            <i class="bi bi-tools fs-4 text-warning"></i>
            <div class="fs-3 fw-medium mt-2"><?= $lumNoFunc ?></div>
            <div class="small text-muted">Luminarias dañadas</div>
        </div></div>
    </div>
</div>

<!-- Gráficos -->
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 mb-3">Nivel de oscuridad</h2>
            <canvas id="chOscuridad" height="170"></canvas>
        </div></div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 mb-3">Avance del trámite</h2>
            <canvas id="chTramite" height="170"></canvas>
        </div></div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 mb-3">Predios por distrito</h2>
            <canvas id="chIluDistrito" height="170"></canvas>
        </div></div>
    </div>
</div>

<!-- Buscador y filtro -->
<form method="get" action="iluminacion.php" class="mb-3">
    <?php if ($distritoFiltro > 0): ?><input type="hidden" name="distrito" value="<?= $distritoFiltro ?>"><?php endif; ?>
    <div class="input-group">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control border-start-0" placeholder="Buscar predio…">
        <?php if ($q !== ''): ?><a href="iluminacion.php<?= $distritoFiltro ? '?distrito='.$distritoFiltro : '' ?>" class="btn btn-outline-secondary">Limpiar</a><?php endif; ?>
    </div>
</form>

<?php $qDist = $q !== '' ? '&q=' . urlencode($q) : ''; ?>
<div class="d-flex gap-2 mb-3 flex-wrap">
    <a href="?<?= ltrim($qDist,'&') ?>" class="chip <?= $distritoFiltro === 0 ? 'activo' : '' ?>">Todos</a>
    <?php foreach ($listaDistritos as $d): ?>
        <a href="?distrito=<?= $d['id'] ?><?= $qDist ?>" class="chip <?= $distritoFiltro === (int)$d['id'] ? 'activo' : '' ?>"><?= htmlspecialchars($d['nombre']) ?></a>
    <?php endforeach; ?>
</div>

<!-- Tabla de priorización -->
<div class="card ocultar-en-graficos"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h6 mb-0">Priorización <span class="text-muted small fw-normal">(mayor puntuación = más urgente)</span></h2>
        <span class="text-muted small"><?= count($lista) ?> predios</span>
    </div>
<?php if ($lista): ?>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="text-muted small">
                <tr>
                    <th>Predio</th><th>Distrito</th><th class="text-center">Oscuridad</th>
                    <th class="text-center">Luminarias</th><th>Trámite</th>
                    <th class="text-center">Puntuación</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lista as $i): ?>
                <?php [$paso, $bg, $fg] = pasoTramite($i); ?>
                <tr>
                    <td>
                        <div class="fw-medium"><?= htmlspecialchars($i['nombre']) ?></div>
                        <div class="small text-muted"><?= htmlspecialchars($i['tipo'] ?: '') ?><?= $i['barrio'] ? ' · ' . htmlspecialchars($i['barrio']) : '' ?></div>
                    </td>
                    <td class="small text-muted"><?= htmlspecialchars($i['distrito'] ?: '—') ?></td>
                    <td class="text-center"><?= pillOscuridad($i['pct_oscuridad']) ?></td>
                    <td class="text-center small">
                        <?php if ($i['con_postes'] === 'No'): ?>
                            <span class="text-muted">Sin postes</span>
                        <?php else: ?>
                            <span style="color:var(--verde-osc)"><?= (int)$i['lum_funcionan'] ?></span>
                            <?php if ((int)$i['lum_no_funcionan'] > 0): ?>
                                <span class="text-muted">/</span> <span style="color:#b00"><?= (int)$i['lum_no_funcionan'] ?> ✕</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td><span class="pill" style="background:<?= $bg ?>;color:<?= $fg ?>"><?= $paso ?></span></td>
                    <td class="text-center">
                        <?php if ($i['puntuacion_total'] !== null): ?>
                            <span class="fw-medium"><?= rtrim(rtrim(number_format((float)$i['puntuacion_total'], 2), '0'), '.') ?></span>
                        <?php else: ?><span class="text-muted">—</span><?php endif; ?>
                    </td>
                    <td class="text-end"><a href="iluminacion_form.php?id=<?= (int)$i['id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p class="text-muted small mb-0 text-center py-4">No se encontraron predios.</p>
<?php endif; ?>
</div></div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
const VERDE='#639922', ROJO='#E24B4A', NARANJA='#EF9F27', AMARILLO='#F5D547', GRIS='#C9CCC4', AZUL='#378ADD';

new Chart(document.getElementById('chOscuridad'), {
    type: 'doughnut',
    data: {
        labels: ['Muy oscuro (90-100%)', 'Oscuro (50-89%)', 'Parcial (1-49%)', 'Iluminado (0%)'],
        datasets: [{ data: [<?= (int)$osc['muy_oscuro'] ?>, <?= (int)$osc['oscuro'] ?>, <?= (int)$osc['parcial'] ?>, <?= (int)$osc['iluminado'] ?>],
                     backgroundColor: [ROJO, NARANJA, AMARILLO, VERDE] }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
});

new Chart(document.getElementById('chTramite'), {
    type: 'bar',
    data: {
        labels: ['Sin gestión', 'Estudio ing.', 'Plano electro.', 'Solicitud CNFL'],
        datasets: [{ data: [<?= $sinGestion ?>, <?= $pasoEstudio ?>, <?= $pasoPlano ?>, <?= $pasoSolicitud ?>],
                     backgroundColor: [GRIS, NARANJA, AZUL, VERDE], borderRadius: 4 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('chIluDistrito'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($porDistrito, 'distrito')) ?>,
        datasets: [{ data: <?= json_encode(array_map('intval', array_column($porDistrito, 'total'))) ?>, backgroundColor: VERDE, borderRadius: 4 }]
    },
    options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
});

// ---- Exportar a Excel de verdad (con formato) ----
function exportarExcel() {
    const datos = <?= json_encode(array_map(fn($i) => [
        'Predio'              => $i['nombre'],
        'Tipo'                => $i['tipo'],
        'Distrito'            => $i['distrito'] ?? '',
        'Barrio'              => $i['barrio'] ?? '',
        'Con postes'          => $i['con_postes'] ?? '',
        'Luminarias OK'       => (int)$i['lum_funcionan'],
        'Luminarias dañadas'  => (int)$i['lum_no_funcionan'],
        '% Oscuridad'         => $i['pct_oscuridad'] !== null ? (float)$i['pct_oscuridad'] : null,
        'Estudio ingeniería'  => $i['est_ing_cnfl'] ?? '',
        'Plano electromecánico' => $i['plano_electro'] ?? '',
        'Solicitud CNFL'      => $i['solicitud_cnfl'] ?? '',
        'Puntuación'          => $i['puntuacion_total'] !== null ? (float)$i['puntuacion_total'] : null,
    ], $lista), JSON_UNESCAPED_UNICODE) ?>;

    const ws = XLSX.utils.json_to_sheet(datos);

    // Ancho de cada columna (para que no salga apretado)
    ws['!cols'] = [
        {wch:34},{wch:11},{wch:12},{wch:20},{wch:10},{wch:13},{wch:17},
        {wch:12},{wch:18},{wch:22},{wch:42},{wch:11}
    ];
    // Filtro automático en el encabezado
    ws['!autofilter'] = { ref: ws['!ref'] };

    // Formato de porcentaje y decimales
    const rango = XLSX.utils.decode_range(ws['!ref']);
    for (let f = 1; f <= rango.e.r; f++) {
        const celdaPct = ws[XLSX.utils.encode_cell({r:f, c:7})];   // % Oscuridad
        if (celdaPct && celdaPct.v !== null) celdaPct.z = '0%';
        const celdaPt = ws[XLSX.utils.encode_cell({r:f, c:11})];   // Puntuación
        if (celdaPt && celdaPt.v !== null) celdaPt.z = '0.00';
    }

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Iluminación');
    XLSX.writeFile(wb, 'iluminacion.xlsx');
}

// ---- Imprimir / PDF ----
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
