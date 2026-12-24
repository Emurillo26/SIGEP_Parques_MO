<?php
// =====================================================================
//  Elimina un control de plagas (sus intervenciones se van en cascada)
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: hormigueros.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    getDB()->prepare("DELETE FROM control_plagas WHERE id = ?")->execute([$id]);
}


    auditar('eliminó', 'hormigueros', $id);
    header('Location: hormigueros.php');
exit;
