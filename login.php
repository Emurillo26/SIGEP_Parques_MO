<?php
// =====================================================================
//  Pantalla de inicio de sesión
// =====================================================================

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

// Si ya hay sesión, no tiene sentido mostrar el login
if (!empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $clave  = $_POST['password'] ?? '';

    try {
        $st = getDB()->prepare(
            'SELECT u.id, u.nombre, u.password_hash, r.nombre AS rol
               FROM usuarios u
               JOIN roles r ON r.id = u.rol_id
              WHERE u.correo = ? AND u.activo = 1'
        );
        $st->execute([$correo]);
        $usuario = $st->fetch();

        if ($usuario && password_verify($clave, $usuario['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id']     = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol']    = $usuario['rol'];
            header('Location: index.php');
            exit;
        }
        $error = 'Correo o contraseña incorrectos.';
    } catch (PDOException $e) {
        $error = 'Error de conexión con la base de datos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar · Parques MO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="text-center mb-4">
            <span class="login-logo"><i class="bi bi-tree-fill"></i></span>
            <h1 class="h5 mt-3 mb-1">Parques MO</h1>
            <p class="text-muted small mb-0">Gestión de Parques · Montes de Oca</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="mb-3">
                <label class="form-label small">Correo</label>
                <input type="email" name="correo" class="form-control" required autofocus
                       placeholder="usuario@montesdeoca.go.cr">
            </div>
            <div class="mb-4">
                <label class="form-label small">Contraseña</label>
                <input type="password" name="password" class="form-control" required
                       placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-verde w-100">Ingresar</button>
        </form>
    </div>
</div>
</body>
</html>
