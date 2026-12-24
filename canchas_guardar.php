<?php
// =====================================================================
//  Guarda una cancha (inserta o actualiza)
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
    header('Location: canchas_form.php' . ($id ? '?id='.$id : '?parque='.$parque));
    exit;
}

function limpiar($v) { $v = trim($v ?? ''); return $v !== '' ? $v : null; }
function enumVal($v, $ok) { $v = trim($v ?? ''); return in_array($v, $ok, true) ? $v : null; }

$existe   = enumVal($_POST['existe'] ?? '', ['Si','No']) ?? 'Si';
$cantidad = trim($_POST['cantidad'] ?? '') !== '' ? (int)$_POST['cantidad'] : null;
$deportes = limpiar($_POST['deportes']);
$eLoza    = enumVal($_POST['estado_loza'] ?? '', ['Bueno','Regular','Malo']);
$eEquipo  = enumVal($_POST['estado_equipo'] ?? '', ['Bueno','Regular','Malo']);
$eDemarc  = enumVal($_POST['estado_demarc'] ?? '', ['Bueno','Regular','Malo']);
$obs      = limpiar($_POST['observaciones']);

if ($id > 0) {
    $st = $db->prepare("UPDATE canchas SET existe=?, cantidad=?, deportes=?, estado_loza=?, estado_equipo=?, estado_demarc=?, observaciones=? WHERE id=?");
    $st->execute([$existe, $cantidad, $deportes, $eLoza, $eEquipo, $eDemarc, $obs, $id]);
} else {
    $st = $db->prepare("INSERT INTO canchas (parque_numero, existe, cantidad, deportes, estado_loza, estado_equipo, estado_demarc, observaciones) VALUES (?,?,?,?,?,?,?,?)");
    $st->execute([$parque, $existe, $cantidad, $deportes, $eLoza, $eEquipo, $eDemarc, $obs]);
}


    auditar($id > 0 ? 'editó' : 'creó', 'canchas', $id);
    header('Location: parque.php?numero=' . $parque);
exit;
