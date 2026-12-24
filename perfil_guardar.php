<?php
// =====================================================================
//  Guarda los cambios del propio perfil (datos, contraseña o foto)
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

$db = getDB();
$yo = usuarioActual();
$id = (int)$yo['id'];
$volver = 'perfil.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . $volver); exit; }

$accion = $_POST['accion'] ?? '';

// ---------------------------------------------------------------------
//  A) Guardar DATOS (nombre, correo, contraseña)
// ---------------------------------------------------------------------
if ($accion === 'datos') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave  = $_POST['clave'] ?? '';
    $clave2 = $_POST['clave2'] ?? '';

    if ($nombre === '' || $correo === '') {
        header('Location: ' . $volver . '?err=1'); exit;
    }

    // Correo único (que no lo tenga otro usuario)
    $chk = $db->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = ? AND id <> ?");
    $chk->execute([$correo, $id]);
    if ($chk->fetchColumn() > 0) {
        header('Location: ' . $volver . '?err=2'); exit;
    }

    // ¿Quiere cambiar contraseña?
    if ($clave !== '' || $clave2 !== '') {
        if ($clave !== $clave2) {
            header('Location: ' . $volver . '?err=3'); exit;
        }
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $db->prepare("UPDATE usuarios SET nombre=?, correo=?, password_hash=? WHERE id=?")
           ->execute([$nombre, $correo, $hash, $id]);
    } else {
        $db->prepare("UPDATE usuarios SET nombre=?, correo=? WHERE id=?")
           ->execute([$nombre, $correo, $id]);
    }

    // Actualizar el nombre que se muestra en la sesión
    $_SESSION['usuario_nombre'] = $nombre;

    if (function_exists('auditar')) {
        auditar('editó su perfil', 'usuarios', $id);
    }
    header('Location: ' . $volver . '?ok=1'); exit;
}

// ---------------------------------------------------------------------
//  B) Guardar FOTO
// ---------------------------------------------------------------------
if ($accion === 'foto') {
    if (empty($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        header('Location: ' . $volver . '?err=6'); exit;
    }
    $archivo = $_FILES['foto'];
    if ($archivo['size'] > 5 * 1024 * 1024) {
        header('Location: ' . $volver . '?err=5'); exit;
    }
    $info = getimagesize($archivo['tmp_name']);
    $permitidos = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($permitidos[$info[2]])) {
        header('Location: ' . $volver . '?err=4'); exit;
    }
    $ext = $permitidos[$info[2]];

    $dir = __DIR__ . '/uploads/usuarios';
    if (!is_dir($dir)) { mkdir($dir, 0775, true); }

    $nombreArchivo = 'u' . $id . '_' . time() . '.' . $ext;
    if (!move_uploaded_file($archivo['tmp_name'], $dir . '/' . $nombreArchivo)) {
        header('Location: ' . $volver . '?err=6'); exit;
    }
    $rutaWeb = 'uploads/usuarios/' . $nombreArchivo;
    $db->prepare("UPDATE usuarios SET foto_url = ? WHERE id = ?")->execute([$rutaWeb, $id]);

    if (function_exists('auditar')) {
        auditar('cambió su foto de perfil', 'usuarios', $id, $nombreArchivo);
    }
    header('Location: ' . $volver . '?ok=1'); exit;
}

header('Location: ' . $volver);
exit;
