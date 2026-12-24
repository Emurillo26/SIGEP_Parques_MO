<?php
// =====================================================================
//  Guarda un cerramiento (inserta o actualiza)
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: parques.php');
    exit;
}

$db     = getDB();
$id     = (int)($_POST['id'] ?? 0);
$parque = (int)($_POST['parque_numero'] ?? 0);

if ($parque <= 0) {
    header('Location: cerramientos_form.php' . ($id ? '?id='.$id : '?parque='.$parque));
    exit;
}

function limpiar($v) { $v = trim($v ?? ''); return $v !== '' ? $v : null; }
function enumVal($v, $ok) { $v = trim($v ?? ''); return in_array($v, $ok, true) ? $v : null; }
function numDec($v) { $v = trim($v ?? ''); return $v !== '' && is_numeric(str_replace(',', '.', $v)) ? (float)str_replace(',', '.', $v) : null; }

$existe = enumVal($_POST['existe'] ?? '', ['Si','No']) ?? 'Si';
$tipo   = limpiar($_POST['tipo']);
$estado = enumVal($_POST['estado'] ?? '', ['Bueno','Regular','Malo']);
$altura = numDec($_POST['altura_m'] ?? '');
$ext    = numDec($_POST['extension_m'] ?? '');
$obs    = limpiar($_POST['observaciones']);

if ($id > 0) {
    $st = $db->prepare("UPDATE cerramientos SET existe=?, tipo=?, estado=?, altura_m=?, extension_m=?, observaciones=? WHERE id=?");
    $st->execute([$existe, $tipo, $estado, $altura, $ext, $obs, $id]);
} else {
    $st = $db->prepare("INSERT INTO cerramientos (parque_numero, existe, tipo, estado, altura_m, extension_m, observaciones) VALUES (?,?,?,?,?,?,?)");
    $st->execute([$parque, $existe, $tipo, $estado, $altura, $ext, $obs]);
}


    auditar($id > 0 ? 'editó' : 'creó', 'cerramientos', $id);
    header('Location: parque.php?numero=' . $parque);
exit;
