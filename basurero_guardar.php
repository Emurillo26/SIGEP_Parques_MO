<?php
// =====================================================================
//  Guarda una ubicación de basureros
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: basureros.php'); exit; }

$db  = getDB();
$id  = (int)($_POST['id'] ?? 0);
$ubi = trim($_POST['ubicacion'] ?? '');
if ($ubi === '') { header('Location: basurero_form.php' . ($id ? '?id='.$id : '')); exit; }

$distrito = (int)($_POST['distrito_id'] ?? 0) ?: null;
$parque   = (int)($_POST['parque_numero'] ?? 0) ?: null;
$numero   = trim($_POST['numero'] ?? '') !== '' ? (int)$_POST['numero'] : null;
$cantidad = (int)($_POST['cantidad'] ?? 0);
$obs      = trim($_POST['observaciones'] ?? '') ?: null;

// Días -> "L,M,J,V"
$dias = $_POST['dias'] ?? [];
$validos = array_values(array_intersect(['L','M','J','V'], $dias));
$periodicidad = $validos ? implode(',', $validos) : null;

try {
    if ($id > 0) {
        $st = $db->prepare("UPDATE basureros SET numero=?, parque_numero=?, ubicacion=?, distrito_id=?, cantidad=?, periodicidad=?, observaciones=? WHERE id=?");
        $st->execute([$numero, $parque, $ubi, $distrito, $cantidad, $periodicidad, $obs, $id]);
    } else {
        $st = $db->prepare("INSERT INTO basureros (numero, parque_numero, ubicacion, distrito_id, cantidad, periodicidad, observaciones) VALUES (?,?,?,?,?,?,?)");
        $st->execute([$numero, $parque, $ubi, $distrito, $cantidad, $periodicidad, $obs]);
    }

    auditar($id > 0 ? 'editó' : 'creó', 'basureros', $id);
        header('Location: basureros.php');
    exit;
} catch (PDOException $e) {
    echo 'No se pudo guardar: ' . htmlspecialchars($e->getMessage());
    echo '<br><a href="basureros.php">Volver</a>';
}
