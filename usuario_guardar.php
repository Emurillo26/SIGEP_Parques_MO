<?php
// =====================================================================
//  Guarda un usuario (inserta o actualiza) — solo Administrador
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

$db     = getDB();
$id     = (int)($_POST['id'] ?? 0);
$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$rol    = (int)($_POST['rol_id'] ?? 0);
$activo = ($_POST['activo'] ?? '1') === '0' ? 0 : 1;
$clave  = $_POST['password'] ?? '';

if ($nombre === '' || $correo === '' || $rol <= 0) {
    header('Location: usuario_form.php' . ($id ? '?id='.$id : ''));
    exit;
}

try {
    if ($id > 0) {
        if ($clave !== '') {
            $hash = password_hash($clave, PASSWORD_DEFAULT);
            $st = $db->prepare("UPDATE usuarios SET nombre=?, correo=?, rol_id=?, activo=?, password_hash=? WHERE id=?");
            $st->execute([$nombre, $correo, $rol, $activo, $hash, $id]);
        } else {
            $st = $db->prepare("UPDATE usuarios SET nombre=?, correo=?, rol_id=?, activo=? WHERE id=?");
            $st->execute([$nombre, $correo, $rol, $activo, $id]);
        }
    } else {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $st = $db->prepare("INSERT INTO usuarios (rol_id, nombre, correo, password_hash, activo) VALUES (?,?,?,?,?)");
        $st->execute([$rol, $nombre, $correo, $hash, $activo]);
    }

    auditar($id > 0 ? 'editó' : 'creó', 'usuarios', $id);
        header('Location: usuarios.php');
    exit;
} catch (PDOException $e) {
    // Muy probablemente el correo ya existe (es único)
    echo 'No se pudo guardar. ¿El correo ya está en uso?<br>';
    echo '<small>' . htmlspecialchars($e->getMessage()) . '</small><br><a href="usuarios.php">Volver</a>';
}
