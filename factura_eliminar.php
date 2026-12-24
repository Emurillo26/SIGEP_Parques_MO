<?php
// =====================================================================
//  Elimina una factura
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: facturas.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    $st = getDB()->prepare("DELETE FROM facturas WHERE id = ?");
    $st->execute([$id]);
}


    auditar('eliminó', 'facturas', $id);
    header('Location: facturas.php');
exit;
