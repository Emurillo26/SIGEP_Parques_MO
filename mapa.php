<?php
// =====================================================================
//  Mapa de parques estilo ArcGIS (Leaflet + OpenStreetMap)
//  Marcadores numerados, colores por distrito, filtro y popups
// =====================================================================

$titulo = 'Mapa';
$activo = 'mapa';

require_once __DIR__ . '/config/db.php';
require __DIR__ . '/includes/header.php';

$db = getDB();

// Parques con coordenadas + su distrito
$conCoord = $db->query(
    "SELECT p.numero, p.nombre, p.latitud, p.longitud, p.foto_url,
            d.id AS distrito_id, d.nombre AS distrito
       FROM parques p
       LEFT JOIN distritos d ON d.id = p.distrito_id
      WHERE p.latitud IS NOT NULL AND p.longitud IS NOT NULL
      ORDER BY p.numero"
)->fetchAll();

$totParques = $db->query("SELECT COUNT(*) FROM parques")->fetchColumn();
$distritos  = $db->query("SELECT id, nombre FROM distritos ORDER BY nombre")->fetchAll();

// Color por distrito (mismos colores que se usan en los gráficos)
$colores = [1 => '#639922', 2 => '#378ADD', 3 => '#EF9F27', 4 => '#B0519E'];

$puntos = array_map(fn($p) => [
    'n'   => (int)$p['numero'],
    'nom' => $p['nombre'],
    'lat' => (float)$p['latitud'],
    'lng' => (float)$p['longitud'],
    'dist'=> $p['distrito'] ?: 'Sin distrito',
    'did' => (int)$p['distrito_id'],
    'foto'=> $p['foto_url'] ?: '',
    'color' => $colores[(int)$p['distrito_id']] ?? '#777',
], $conCoord);
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    .marcador-num {
        display:flex; align-items:center; justify-content:center;
        width:26px; height:26px; border-radius:50% 50% 50% 0;
        transform:rotate(-45deg); color:#fff; font-weight:600; font-size:11px;
        border:2px solid #fff; box-shadow:0 1px 4px rgba(0,0,0,.4);
    }
    .marcador-num span { transform:rotate(45deg); }
    .leaflet-popup-content { margin:12px 14px; }
    .popup-foto {
        width:100%; height:110px; border-radius:8px; object-fit:cover; margin-bottom:8px;
        background:var(--verde-claro); display:flex; align-items:center; justify-content:center;
    }
    .chip-mapa { cursor:pointer; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Mapa de parques</h1>
        <p class="text-muted small mb-0"><?= count($conCoord) ?> de <?= $totParques ?> parques ubicados en el mapa</p>
    </div>
</div>

<?php if (count($conCoord) === 0): ?>
    <div class="alert alert-warning small">
        Todavía ningún parque tiene coordenadas. Importá <code>coordenadas_parques.sql</code> o editá un parque para agregarle su ubicación.
    </div>
<?php else: ?>

<!-- Filtro por distrito -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    <span class="chip chip-mapa activo" data-distrito="0">Todos</span>
    <?php foreach ($distritos as $d): ?>
        <span class="chip chip-mapa" data-distrito="<?= $d['id'] ?>">
            <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:<?= $colores[(int)$d['id']] ?? '#777' ?>;margin-right:4px;"></span>
            <?= htmlspecialchars($d['nombre']) ?>
        </span>
    <?php endforeach; ?>
</div>

<div class="card"><div class="card-body p-0">
    <div id="mapa" style="height:560px;border-radius:14px;"></div>
</div></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const mapa = L.map('mapa').setView([9.9356, -84.0518], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap', maxZoom: 19
    }).addTo(mapa);

    const puntos = <?= json_encode($puntos, JSON_UNESCAPED_UNICODE) ?>;
    let marcadores = [];

    function crearIcono(numero, color) {
        return L.divIcon({
            className: '',
            html: '<div class="marcador-num" style="background:' + color + '"><span>' + numero + '</span></div>',
            iconSize: [26, 26],
            iconAnchor: [13, 26],
            popupAnchor: [0, -26]
        });
    }

    function popupHTML(p) {
        const foto = p.foto
            ? '<img src="' + p.foto + '" style="width:100%;height:110px;object-fit:cover;border-radius:8px;margin-bottom:8px" onerror="this.style.display=\'none\'">'
            : '<div class="popup-foto"><span class="text-muted small"><i class="bi bi-image"></i> Sin foto</span></div>';
        return '<div style="min-width:180px">'
            + foto
            + '<b>' + p.nom + '</b><br>'
            + '<span class="text-muted small">N° ' + p.n + ' · ' + p.dist + '</span><br>'
            + '<a href="parque.php?numero=' + p.n + '" class="btn btn-sm btn-verde mt-2 w-100">Ver ficha</a>'
            + '</div>';
    }

    function pintar(distritoId) {
        marcadores.forEach(m => mapa.removeLayer(m));
        marcadores = [];
        const visibles = puntos.filter(p => distritoId === 0 || p.did === distritoId);
        visibles.forEach(p => {
            const m = L.marker([p.lat, p.lng], { icon: crearIcono(p.n, p.color) })
                .addTo(mapa).bindPopup(popupHTML(p));
            marcadores.push(m);
        });
        if (marcadores.length > 0) {
            const fg = L.featureGroup(marcadores);
            mapa.fitBounds(fg.getBounds().pad(0.2));
        }
    }

    pintar(0);

    // Filtro por distrito
    document.querySelectorAll('.chip-mapa').forEach(chip => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('.chip-mapa').forEach(c => c.classList.remove('activo'));
            chip.classList.add('activo');
            pintar(parseInt(chip.dataset.distrito));
        });
    });
</script>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
