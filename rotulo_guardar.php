<?php
// =====================================================================
//  Guarda una inspección de rótulos (inserta o actualiza)
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: rotulos.php');
    exit;
}

$db     = getDB();
$id     = (int)($_POST['id'] ?? 0);
$parque = (int)($_POST['parque_numero'] ?? 0);

if ($parque <= 0) {
    header('Location: rotulo_form.php' . ($id ? '?id='.$id : ''));
    exit;
}

function siNoVal($v) {
    $v = trim($v ?? '');
    return in_array($v, ['Si', 'No'], true) ? $v : null;
}

$noFumado = siNoVal($_POST['rot_no_fumado'] ?? '');
$tenencia = siNoVal($_POST['rot_tenencia'] ?? '');
$normas   = siNoVal($_POST['rot_nombre_normas'] ?? '');
$fecha    = trim($_POST['fecha_inspeccion'] ?? '') ?: null;
$obs      = trim($_POST['observaciones'] ?? '') ?: null;

if ($id > 0) {
    $st = $db->prepare(
        "UPDATE rotulos SET parque_numero=?, rot_no_fumado=?, rot_tenencia=?, rot_nombre_normas=?, fecha_inspeccion=?, observaciones=?
          WHERE id=?"
    );
    $st->execute([$parque, $noFumado, $tenencia, $normas, $fecha, $obs, $id]);
} else {
    $st = $db->prepare(
        "INSERT INTO rotulos (parque_numero, rot_no_fumado, rot_tenencia, rot_nombre_normas, fecha_inspeccion, observaciones)
         VALUES (?,?,?,?,?,?)"
    );
    $st->execute([$parque, $noFumado, $tenencia, $normas, $fecha, $obs]);
}


    auditar($id > 0 ? 'editó' : 'creó', 'rotulos', $id);
    header('Location: parque.php?numero=' . $parque);
exit;
