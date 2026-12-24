<?php
// =====================================================================
//  Elimina un usuario — solo Administrador, y no a sí mismo
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

$yo = usuarioActual();
if ($yo['rol'] !== 'Administrador' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: usuarios.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

// No permitir borrarse a sí mismo
if ($id > 0 && $id != $yo['id']) {
    $st = getDB()->prepare("DELETE FROM usuarios WHERE id = ?");
    $st->execute([$id]);
}


    auditar('eliminó', 'usuarios', $id);
    header('Location: usuarios.php');
exit;
