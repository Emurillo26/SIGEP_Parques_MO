<?php
// =====================================================================
//  Panel de inicio (dashboard)
// =====================================================================

$titulo = 'Inicio';
$activo = 'inicio';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

// --- Indicadores ---
$totParques   = $db->query('SELECT COUNT(*) FROM parques')->fetchColumn();
$insAbiertas  = $db->query("SELECT COUNT(*) FROM reportes_aguas WHERE estado <> 'Terminado'")->fetchColumn();
$saldoPlagas  = $db->query("SELECT COALESCE(SUM(monto),0) FROM control_plagas WHERE estado_pago = 'Pendiente'")->fetchColumn();
$rotSinNormas = $db->query("SELECT COUNT(*) FROM rotulos WHERE rot_nombre_normas = 'No'")->fetchColumn();

// --- Parques por distrito (para mini-gráfico) ---
$porDistrito = $db->query(
    "SELECT COALESCE(d.nombre, 'Sin distrito') AS distrito, COUNT(p.numero) AS total
       FROM parques p
       LEFT JOIN distritos d ON d.id = p.distrito_id
      GROUP BY COALESCE(d.nombre, 'Sin distrito')
      ORDER BY total DESC"
)->fetchAll();
$maxDistrito = 0;
foreach ($porDistrito as $d) $maxDistrito = max($maxDistrito, (int)$d['total']);

// --- Hormigueros: pagado vs. saldo a pagar ---
$hPagado = (float)$db->query("SELECT COALESCE(SUM(monto),0) FROM control_plagas WHERE estado_pago = 'Atendido'")->fetchColumn();
$hSaldo  = (float)$db->query("SELECT COALESCE(SUM(monto),0) FROM control_plagas WHERE estado_pago = 'Pendiente'")->fetchColumn();

// --- Rótulos: cumplimiento por tipo ---
$rot = $db->query(
    "SELECT
        SUM(rot_no_fumado='Si') AS nf_si, SUM(rot_no_fumado='No') AS nf_no,
        SUM(rot_tenencia='Si')  AS te_si, SUM(rot_tenencia='No')  AS te_no,
        SUM(rot_nombre_normas='Si') AS nn_si, SUM(rot_nombre_normas='No') AS nn_no
     FROM rotulos"
)->fetch();

// --- Inspecciones por tipo ---
$insPlagas = (int)$db->query("SELECT COUNT(*) FROM control_plagas")->fetchColumn();
$insAguas  = (int)$db->query("SELECT COUNT(*) FROM reportes_aguas")->fetchColumn();
$insVeg    = (int)$db->query("SELECT COUNT(*) FROM inspecciones_vegetacion")->fetchColumn();

// --- Facturas: presupuesto vs. gastado (solo si hay órdenes) ---
$facPresup = (float)$db->query("SELECT COALESCE(SUM(monto_total),0) FROM facturas")->fetchColumn();
$facGastado = (float)$db->query("SELECT COALESCE(SUM(monto),0) FROM factura_numeros")->fetchColumn();
$hayFacturas = (int)$db->query("SELECT COUNT(*) FROM facturas")->fetchColumn() > 0;

// ¿Hay datos para cada gráfico?
$hayHormigueros = ($hPagado + $hSaldo) > 0;
$hayRotulos = $rot && ($rot['nf_si']+$rot['nf_no']+$rot['te_si']+$rot['te_no']+$rot['nn_si']+$rot['nn_no']) > 0;
$hayInspecciones = ($insPlagas + $insAguas + $insVeg) > 0;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 mb-1">Hola, <?= htmlspecialchars(explode(' ', $u['nombre'])[0]) ?> 👋</h1>
        <p class="text-muted small mb-0">Esto es lo que está pasando en los parques</p>
    </div>
</div>

<!-- Tarjetas de resumen -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="parques.php" class="text-decoration-none text-body">
        <div class="card stat-card acento-verde h-100">
            <div class="card-body">
                <i class="bi bi-geo-alt-fill fs-4"></i>
                <div class="fs-3 fw-medium mt-2"><?= number_format($totParques) ?></div>
                <div class="small">Parques registrados</div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="inspecciones.php" class="text-decoration-none text-body">
        <div class="card stat-card h-100">
            <div class="card-body">
                <i class="bi bi-clipboard-check fs-4 text-warning"></i>
                <div class="fs-3 fw-medium mt-2"><?= number_format($insAbiertas) ?></div>
                <div class="small text-muted">Inspecciones abiertas</div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="hormigueros.php" class="text-decoration-none text-body">
        <div class="card stat-card h-100">
            <div class="card-body">
                <i class="bi bi-bug-fill fs-4 text-primary"></i>
                <div class="fs-3 fw-medium mt-2" style="color:<?= $saldoPlagas > 0 ? '#b00' : 'inherit' ?>">₡<?= number_format($saldoPlagas) ?></div>
                <div class="small text-muted">Saldo a pagar hormigueros</div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="rotulos.php" class="text-decoration-none text-body">
        <div class="card stat-card h-100">
            <div class="card-body">
                <i class="bi bi-signpost-2 fs-4 text-secondary"></i>
                <div class="fs-3 fw-medium mt-2"><?= number_format($rotSinNormas) ?></div>
                <div class="small text-muted">Rótulos sin normas</div>
            </div>
        </div>
        </a>
    </div>
</div>

<!-- Panel de gráficos -->
<div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h6 mb-0">Resumen gráfico</h2>
    <div class="d-flex gap-2">
        <button onclick="exportarExcel()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-excel me-1"></i>Excel</button>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-text me-1"></i>PDF</button>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h3 class="h6 mb-3">Parques por distrito</h3>
            <canvas id="chDistrito" height="140"></canvas>
        </div></div>
    </div>

    <?php if ($hayHormigueros): ?>
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h3 class="h6 mb-3">Hormigueros: pagado vs. saldo</h3>
            <canvas id="chHormigueros" height="140"></canvas>
        </div></div>
    </div>
    <?php endif; ?>

    <?php if ($hayRotulos): ?>
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h3 class="h6 mb-3">Rótulos: cumplimiento</h3>
            <canvas id="chRotulos" height="140"></canvas>
        </div></div>
    </div>
    <?php endif; ?>

    <?php if ($hayInspecciones): ?>
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h3 class="h6 mb-3">Inspecciones por tipo</h3>
            <canvas id="chInspecciones" height="140"></canvas>
        </div></div>
    </div>
    <?php endif; ?>

    <?php if ($hayFacturas): ?>
    <div class="col-12 col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h3 class="h6 mb-3">Órdenes: presupuesto vs. gastado</h3>
            <canvas id="chFacturas" height="140"></canvas>
        </div></div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const VERDE = '#639922', VERDE_OSC = '#27500A', ROJO = '#E24B4A', AZUL = '#378ADD', AMBAR = '#EF9F27', GRIS = '#E1E4DD';
Chart.defaults.font.family = "'Segoe UI', system-ui, sans-serif";
Chart.defaults.plugins.legend.labels.boxWidth = 12;

// Parques por distrito
new Chart(document.getElementById('chDistrito'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($porDistrito, 'distrito')) ?>,
        datasets: [{ label: 'Parques', data: <?= json_encode(array_map('intval', array_column($porDistrito, 'total'))) ?>, backgroundColor: VERDE, borderRadius: 4 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

<?php if ($hayHormigueros): ?>
new Chart(document.getElementById('chHormigueros'), {
    type: 'doughnut',
    data: {
        labels: ['Pagado', 'Saldo a pagar'],
        datasets: [{ data: [<?= (int)$hPagado ?>, <?= (int)$hSaldo ?>], backgroundColor: [VERDE, ROJO] }]
    },
    options: { plugins: { legend: { position: 'right' }, tooltip: { callbacks: { label: c => c.label + ': ₡' + c.raw.toLocaleString('es-CR') } } } }
});
<?php endif; ?>

<?php if ($hayRotulos): ?>
new Chart(document.getElementById('chRotulos'), {
    type: 'bar',
    data: {
        labels: ['No fumado', 'Tenencia', 'Nombre y normas'],
        datasets: [
            { label: 'Cumple', data: [<?= (int)$rot['nf_si'] ?>, <?= (int)$rot['te_si'] ?>, <?= (int)$rot['nn_si'] ?>], backgroundColor: VERDE, borderRadius: 4 },
            { label: 'No cumple', data: [<?= (int)$rot['nf_no'] ?>, <?= (int)$rot['te_no'] ?>, <?= (int)$rot['nn_no'] ?>], backgroundColor: ROJO, borderRadius: 4 }
        ]
    },
    options: { scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } } }
});
<?php endif; ?>

<?php if ($hayInspecciones): ?>
new Chart(document.getElementById('chInspecciones'), {
    type: 'doughnut',
    data: {
        labels: ['Plagas', 'Aguas', 'Vegetación'],
        datasets: [{ data: [<?= $insPlagas ?>, <?= $insAguas ?>, <?= $insVeg ?>], backgroundColor: [VERDE, AZUL, AMBAR] }]
    },
    options: { plugins: { legend: { position: 'right' } } }
});
<?php endif; ?>

<?php if ($hayFacturas): ?>
new Chart(document.getElementById('chFacturas'), {
    type: 'bar',
    data: {
        labels: ['Presupuesto', 'Gastado'],
        datasets: [{ data: [<?= (int)$facPresup ?>, <?= (int)$facGastado ?>], backgroundColor: [VERDE, AMBAR], borderRadius: 4 }]
    },
    options: { plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => '₡' + c.raw.toLocaleString('es-CR') } } }, scales: { y: { beginAtZero: true } } }
});
<?php endif; ?>

// Exportar resumen a CSV (Excel lo abre)
function exportarExcel() {
    // Datos
    const datos = [
        ['Parques registrados',        <?= (int)$totParques ?>],
        ['Inspecciones abiertas',      <?= (int)$insAbiertas ?>],
        ['Saldo a pagar hormigueros',  <?= (int)$hSaldo ?>],
        ['Rótulos sin normas',         <?= (int)$rotSinNormas ?>],
        <?php foreach ($porDistrito as $d): ?>
        ['Parques en <?= addslashes($d['distrito']) ?>', <?= (int)$d['total'] ?>],
        <?php endforeach; ?>
    ];

    // Armamos las filas: título, encabezado y datos
    const aoa = [['Resumen SIGEP · Parques MO', ''], ['Indicador', 'Valor'], ...datos];
    const ws = XLSX.utils.aoa_to_sheet(aoa);

    // Estilos base
    const bordeFino = { style: 'thin', color: { rgb: 'D9DED3' } };
    const bordes = { top: bordeFino, bottom: bordeFino, left: bordeFino, right: bordeFino };

    // Título (fila 1) fusionado A1:B1
    ws['!merges'] = [{ s: { r: 0, c: 0 }, e: { r: 0, c: 1 } }];
    ws['A1'].s = {
        font: { bold: true, sz: 14, color: { rgb: 'FFFFFF' } },
        fill: { fgColor: { rgb: '27500A' } },
        alignment: { horizontal: 'center', vertical: 'center' }
    };
    ws['B1'].s = { fill: { fgColor: { rgb: '27500A' } } };

    // Encabezado (fila 2)
    ['A2', 'B2'].forEach(c => {
        ws[c].s = {
            font: { bold: true, color: { rgb: 'FFFFFF' } },
            fill: { fgColor: { rgb: '3B6D11' } },
            alignment: { horizontal: c === 'B2' ? 'center' : 'left' },
            border: bordes
        };
    });

    // Filas de datos (desde la 3) con rayado suave y bordes
    for (let i = 0; i < datos.length; i++) {
        const fila = i + 3;                       // fila real en Excel
        const claro = i % 2 === 0;
        const relleno = claro ? 'FFFFFF' : 'F1F5EC';
        const cA = 'A' + fila, cB = 'B' + fila;
        ws[cA].s = { fill: { fgColor: { rgb: relleno } }, border: bordes, alignment: { horizontal: 'left' } };
        ws[cB].s = {
            fill: { fgColor: { rgb: relleno } }, border: bordes,
            font: { bold: true, color: { rgb: '27500A' } },
            alignment: { horizontal: 'center' }
        };
    }

    // Ancho de columnas y alto del título
    ws['!cols'] = [{ wch: 34 }, { wch: 14 }];
    ws['!rows'] = [{ hpt: 26 }, { hpt: 18 }];

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Resumen');
    XLSX.writeFile(wb, 'resumen_sigep.xlsx');
}
</script>

<!-- Librería para Excel con estilos (colores, bordes) -->
<script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>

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
