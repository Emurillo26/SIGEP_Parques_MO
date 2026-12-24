<?php
// =====================================================================
//  Sube una foto de parque desde la computadora y la guarda localmente
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

$numero = (int)($_POST['numero'] ?? 0);
$volver = 'parque.php?numero=' . $numero . '#tab-fotos';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $numero <= 0) {
    header('Location: parques.php'); exit;
}

// Validaciones
if (empty($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    header('Location: ' . $volver . '&err=1'); exit;
}

$archivo = $_FILES['foto'];
$maxBytes = 5 * 1024 * 1024; // 5 MB
if ($archivo['size'] > $maxBytes) {
    header('Location: ' . $volver . '&err=2'); exit;  // muy grande
}

// Tipo permitido (por contenido real, no por nombre)
$info = getimagesize($archivo['tmp_name']);
$permitidos = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG  => 'png',
    IMAGETYPE_WEBP => 'webp',
];
if (!$info || !isset($permitidos[$info[2]])) {
    header('Location: ' . $volver . '&err=3'); exit;  // no es imagen válida
}
$ext = $permitidos[$info[2]];

// Carpeta destino
$dir = __DIR__ . '/uploads/parques';
if (!is_dir($dir)) { mkdir($dir, 0775, true); }

// Nombre: numero + timestamp (para que no se cachee la vieja)
$nombreArchivo = $numero . '_' . time() . '.' . $ext;
$destino = $dir . '/' . $nombreArchivo;
$rutaWeb = 'uploads/parques/' . $nombreArchivo;

if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
    header('Location: ' . $volver . '&err=4'); exit;  // no se pudo guardar
}

// Guardar la ruta en la base
$db = getDB();
$db->prepare("UPDATE parques SET foto_url = ? WHERE numero = ?")->execute([$rutaWeb, $numero]);

// Auditoría (si está disponible)
if (function_exists('auditar')) {
    auditar('subió foto', 'parques', $numero, $nombreArchivo);
}

header('Location: ' . $volver . '&ok=1');
exit;
