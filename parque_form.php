<?php
// =====================================================================
//  Formulario de nuevo / editar parque
// =====================================================================

$activo = 'parques';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$numero = (int)($_GET['numero'] ?? 0);
$edicion = $numero > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM parques WHERE numero = ?");
    $st->execute([$numero]);
    $p = $st->fetch();
    if (!$p) {
        $titulo = 'Parque no encontrado';
        require __DIR__ . '/includes/header.php';
        echo '<p class="text-muted">Ese parque no existe. <a href="parques.php">Volver</a></p>';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    $titulo = 'Editar parque';
} else {
    // Sugiere el siguiente número disponible
    $sig = (int)$db->query("SELECT COALESCE(MAX(numero),0)+1 FROM parques")->fetchColumn();
    $p = ['numero' => $sig, 'nombre' => '', 'numero_finca' => '', 'distrito_id' => '',
          'barrio' => '', 'sector' => '', 'tipo' => '', 'latitud' => '', 'longitud' => '', 'observaciones' => ''];
    $titulo = 'Nuevo parque';
}

$distritos = $db->query("SELECT id, nombre FROM distritos ORDER BY nombre")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<a href="<?= $edicion ? 'parque.php?numero='.$numero : 'parques.php' ?>" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?></h1>

<div class="card"><div class="card-body">
<form method="post" action="parque_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="es_edicion" value="<?= $edicion ? 1 : 0 ?>">

    <div class="row g-3">
        <div class="col-md-2">
            <label class="form-label small">N° de parque</label>
            <input type="number" name="numero" class="form-control" value="<?= (int)$p['numero'] ?>" <?= $edicion ? 'readonly' : 'required' ?>>
        </div>
        <div class="col-md-7">
            <label class="form-label small">Nombre <span class="text-danger">*</span></label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($p['nombre']) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small">N° finca</label>
            <input type="text" name="numero_finca" class="form-control" value="<?= htmlspecialchars($p['numero_finca'] ?? '') ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label small">Distrito</label>
            <select name="distrito_id" class="form-select">
                <option value="">— Seleccionar —</option>
                <?php foreach ($distritos as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= ($p['distrito_id'] == $d['id']) ? 'selected' : '' ?>><?= htmlspecialchars($d['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Barrio</label>
            <input type="text" name="barrio" class="form-control" value="<?= htmlspecialchars($p['barrio'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Sector</label>
            <input type="text" name="sector" class="form-control" value="<?= htmlspecialchars($p['sector'] ?? '') ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label small">Tipo</label>
            <input type="text" name="tipo" class="form-control" value="<?= htmlspecialchars($p['tipo'] ?? '') ?>" placeholder="Parque, Zona Verde, Servidumbre…">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Latitud</label>
            <input type="text" id="lat" name="latitud" class="form-control" value="<?= htmlspecialchars($p['latitud'] ?? '') ?>" placeholder="9.9333">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Longitud</label>
            <input type="text" id="lng" name="longitud" class="form-control" value="<?= htmlspecialchars($p['longitud'] ?? '') ?>" placeholder="-84.0500">
        </div>

        <div class="col-12">
            <label class="form-label small">Ubicación en el mapa <span class="text-muted">(hacé clic para marcar el punto)</span></label>
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
            <div id="mapaPicker" style="height:280px;border-radius:12px;border:1px solid var(--borde);"></div>
        </div>

        <div class="col-12">
            <label class="form-label small">Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($p['observaciones'] ?? '') ?></textarea>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Seguro que querés eliminar este parque? Se borrará todo su inventario e inspecciones.')) document.getElementById('formEliminar').submit();">
                    <i class="bi bi-trash me-1"></i>Eliminar
                </button>
            <?php endif; ?>
        </div>
        <div>
            <a href="<?= $edicion ? 'parque.php?numero='.$numero : 'parques.php' ?>" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        </div>
    </div>
</form>

<?php if ($edicion): ?>
    <form id="formEliminar" method="post" action="parque_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="numero" value="<?= (int)$numero ?>">
    </form>
<?php endif; ?>
</div></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const inLat = document.getElementById('lat');
    const inLng = document.getElementById('lng');

    // Punto inicial: el guardado, o el centro de Montes de Oca
    const lat0 = parseFloat(inLat.value) || 9.9356;
    const lng0 = parseFloat(inLng.value) || -84.0518;
    const tieneValor = inLat.value !== '' && inLng.value !== '';

    const mapa = L.map('mapaPicker').setView([lat0, lng0], tieneValor ? 17 : 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap', maxZoom: 19
    }).addTo(mapa);

    let marcador = tieneValor ? L.marker([lat0, lng0]).addTo(mapa) : null;

    // Al hacer clic: pone/mueve el marcador y llena los campos
    mapa.on('click', function (e) {
        const lat = e.latlng.lat.toFixed(6);
        const lng = e.latlng.lng.toFixed(6);
        if (marcador) { marcador.setLatLng(e.latlng); }
        else { marcador = L.marker(e.latlng).addTo(mapa); }
        inLat.value = lat;
        inLng.value = lng;
    });

    // El mapa a veces se dibuja mal si estaba oculto: refrescar tamaño
    setTimeout(() => mapa.invalidateSize(), 200);
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
