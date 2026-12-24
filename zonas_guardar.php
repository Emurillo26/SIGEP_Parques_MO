<?php
// =====================================================================
//  Guarda una zona verde (inserta o actualiza)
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
    header('Location: zonas_form.php' . ($id ? '?id='.$id : '?parque='.$parque));
    exit;
}

function enumVal($v, $ok) { $v = trim($v ?? ''); return in_array($v, $ok, true) ? $v : null; }
function numDec($v) { $v = trim($v ?? ''); return $v !== '' && is_numeric(str_replace(',', '.', $v)) ? (float)str_replace(',', '.', $v) : null; }

$existe = enumVal($_POST['existe'] ?? '', ['Si','No']) ?? 'Si';
$ext    = numDec($_POST['extension_m2'] ?? '');

if ($id > 0) {
    $st = $db->prepare("UPDATE zonas_verdes SET existe=?, extension_m2=? WHERE id=?");
    $st->execute([$existe, $ext, $id]);
} else {
    $st = $db->prepare("INSERT INTO zonas_verdes (parque_numero, existe, extension_m2) VALUES (?,?,?)");
    $st->execute([$parque, $existe, $ext]);
}


    auditar($id > 0 ? 'editó' : 'creó', 'zonas_verdes', $id);
    header('Location: parque.php?numero=' . $parque);
exit;
