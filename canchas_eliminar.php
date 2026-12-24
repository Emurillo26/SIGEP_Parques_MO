<?php
// =====================================================================
//  Elimina una cancha
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: parques.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$parque = 0;
if ($id > 0) {
    $db = getDB();
    $st = $db->prepare("SELECT parque_numero FROM canchas WHERE id = ?");
    $st->execute([$id]);
    $parque = (int)$st->fetchColumn();
    $db->prepare("DELETE FROM canchas WHERE id = ?")->execute([$id]);
}


    auditar('eliminó', 'canchas', $id);
    header('Location: ' . ($parque ? 'parque.php?numero=' . $parque : 'parques.php'));
exit;
