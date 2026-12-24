<?php
// =====================================================================
//  Guarda un parque (inserta o actualiza)
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: parques.php');
    exit;
}

$db = getDB();

$numero  = (int)($_POST['numero'] ?? 0);
$edicion = !empty($_POST['es_edicion']);

// --- Limpieza de datos ---
$nombre = trim($_POST['nombre'] ?? '');
$finca  = trim($_POST['numero_finca'] ?? '') ?: null;
$distr  = $_POST['distrito_id'] !== '' ? (int)$_POST['distrito_id'] : null;
$barrio = trim($_POST['barrio'] ?? '') ?: null;
$sector = trim($_POST['sector'] ?? '') ?: null;
$tipo   = trim($_POST['tipo'] ?? '') ?: null;
$lat    = trim($_POST['latitud'] ?? '')  !== '' ? (float)$_POST['latitud']  : null;
$lng    = trim($_POST['longitud'] ?? '') !== '' ? (float)$_POST['longitud'] : null;
$obs    = trim($_POST['observaciones'] ?? '') ?: null;

// --- Validación mínima ---
if ($nombre === '' || $numero <= 0) {
    header('Location: parque_form.php' . ($edicion ? '?numero='.$numero : ''));
    exit;
}

try {
    if ($edicion) {
        $st = $db->prepare(
            "UPDATE parques SET nombre=?, numero_finca=?, distrito_id=?, barrio=?, sector=?, tipo=?, latitud=?, longitud=?, observaciones=?
              WHERE numero=?"
        );
        $st->execute([$nombre, $finca, $distr, $barrio, $sector, $tipo, $lat, $lng, $obs, $numero]);
    } else {
        $st = $db->prepare(
            "INSERT INTO parques (numero, nombre, numero_finca, distrito_id, barrio, sector, tipo, latitud, longitud, observaciones)
             VALUES (?,?,?,?,?,?,?,?,?,?)"
        );
        $st->execute([$numero, $nombre, $finca, $distr, $barrio, $sector, $tipo, $lat, $lng, $obs]);
    }

    auditar($edicion ? 'editó' : 'creó', 'parques', $numero);
        header('Location: parque.php?numero=' . $numero);
    exit;
} catch (PDOException $e) {
    // Número repetido u otro error
    echo 'No se pudo guardar: ' . htmlspecialchars($e->getMessage());
    echo '<br><a href="parques.php">Volver</a>';
}
