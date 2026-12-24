<?php
// =====================================================================
//  Lista de usuarios (solo Administrador)
// =====================================================================

$titulo = 'Usuarios';
$activo = '';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db  = getDB();
$yo  = usuarioActual();

// Solo el administrador puede ver esta sección
if ($yo['rol'] !== 'Administrador') {
    require __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-warning">No tenés permiso para ver esta sección.</div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$usuarios = $db->query(
    "SELECT u.id, u.nombre, u.correo, u.activo, r.nombre AS rol
       FROM usuarios u JOIN roles r ON r.id = u.rol_id
      ORDER BY u.nombre"
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Usuarios</h1>
        <p class="text-muted small mb-0"><?= count($usuarios) ?> usuarios</p>
    </div>
    <a href="usuario_form.php" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i>Nuevo usuario</a>
</div>

<div class="card"><div class="card-body">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="text-muted small">
                <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $x): ?>
                <tr>
                    <td><?= htmlspecialchars($x['nombre']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($x['correo']) ?></td>
                    <td><span class="pill acento-verde"><?= htmlspecialchars($x['rol']) ?></span></td>
                    <td>
                        <?php if ($x['activo']): ?>
                            <span class="small" style="color:var(--verde)"><i class="bi bi-check-circle-fill"></i> Activo</span>
                        <?php else: ?>
                            <span class="small text-muted"><i class="bi bi-slash-circle"></i> Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end"><a href="usuario_form.php?id=<?= (int)$x['id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
