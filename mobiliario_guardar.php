<?php
// =====================================================================
//  Guarda un mobiliario (inserta o actualiza)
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
$tipo   = trim($_POST['tipo'] ?? '');

if ($parque <= 0 || $tipo === '') {
    header('Location: mobiliario_form.php' . ($id ? '?id='.$id : '?parque='.$parque));
    exit;
}

function limpiar($v) { $v = trim($v ?? ''); return $v !== '' ? $v : null; }
function enumVal($v, $ok) { $v = trim($v ?? ''); return in_array($v, $ok, true) ? $v : null; }

$material = limpiar($_POST['material']);
$estado   = enumVal($_POST['estado'] ?? '', ['Bueno','Regular','Malo']);
$acces    = enumVal($_POST['accesible'] ?? '', ['Si','No']);
$tamBas   = limpiar($_POST['tamano_basurero']);
$texto    = limpiar($_POST['texto_rotulo']);
$obs      = limpiar($_POST['observaciones']);

if ($id > 0) {
    $st = $db->prepare("UPDATE mobiliario SET tipo=?, material=?, estado=?, accesible=?, tamano_basurero=?, texto_rotulo=?, observaciones=? WHERE id=?");
    $st->execute([$tipo, $material, $estado, $acces, $tamBas, $texto, $obs, $id]);
} else {
    $st = $db->prepare("INSERT INTO mobiliario (parque_numero, tipo, material, estado, accesible, tamano_basurero, texto_rotulo, observaciones) VALUES (?,?,?,?,?,?,?,?)");
    $st->execute([$parque, $tipo, $material, $estado, $acces, $tamBas, $texto, $obs]);
}


    auditar($id > 0 ? 'editó' : 'creó', 'mobiliario', $id);
    header('Location: parque.php?numero=' . $parque);
exit;
