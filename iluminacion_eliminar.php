<?php
// =====================================================================
//  Elimina un predio de iluminación
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: iluminacion.php'); exit; }

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    getDB()->prepare("DELETE FROM iluminacion WHERE id = ?")->execute([$id]);
}


    auditar('eliminó', 'iluminacion', $id);
    header('Location: iluminacion.php');
exit;
