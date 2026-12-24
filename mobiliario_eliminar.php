<?php
// =====================================================================
//  Elimina un mobiliario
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
    $st = $db->prepare("SELECT parque_numero FROM mobiliario WHERE id = ?");
    $st->execute([$id]);
    $parque = (int)$st->fetchColumn();
    $db->prepare("DELETE FROM mobiliario WHERE id = ?")->execute([$id]);
}


    auditar('eliminó', 'mobiliario', $id);
    header('Location: ' . ($parque ? 'parque.php?numero=' . $parque : 'parques.php'));
exit;
