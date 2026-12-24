<?php
// =====================================================================
//  Elimina un parque (y en cascada su inventario e inspecciones)
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: parques.php');
    exit;
}

$numero = (int)($_POST['numero'] ?? 0);

if ($numero > 0) {
    $st = getDB()->prepare("DELETE FROM parques WHERE numero = ?");
    $st->execute([$numero]);
}


    auditar('eliminó', 'parques', $numero);
    header('Location: parques.php');
exit;
