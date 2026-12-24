<?php
// =====================================================================
//  Formulario de nuevo / editar usuario (solo Administrador)
// =====================================================================

$titulo = 'Usuario';
$activo = '';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$yo = usuarioActual();
if ($yo['rol'] !== 'Administrador') {
    require __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-warning">No tenés permiso.</div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$edicion = $id > 0;

if ($edicion) {
    $st = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
    $st->execute([$id]);
    $usr = $st->fetch();
    if (!$usr) { header('Location: usuarios.php'); exit; }
    $titulo = 'Editar usuario';
} else {
    $usr = ['id' => 0, 'nombre' => '', 'correo' => '', 'rol_id' => '', 'activo' => 1];
    $titulo = 'Nuevo usuario';
}

$roles = $db->query("SELECT id, nombre FROM roles ORDER BY id")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<a href="usuarios.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver</a>
<h1 class="h4 my-3"><?= htmlspecialchars($titulo) ?></h1>

<div class="card"><div class="card-body">
<form method="post" action="usuario_guardar.php">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$usr['id'] ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small">Nombre <span class="text-danger">*</span></label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usr['nombre']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small">Correo <span class="text-danger">*</span></label>
            <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($usr['correo']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small">Rol <span class="text-danger">*</span></label>
            <select name="rol_id" class="form-select" required>
                <option value="">— Seleccionar —</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= $usr['rol_id'] == $r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small">Estado</label>
            <select name="activo" class="form-select">
                <option value="1" <?= $usr['activo'] ? 'selected' : '' ?>>Activo</option>
                <option value="0" <?= !$usr['activo'] ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small">Contraseña <?= $edicion ? '' : '<span class="text-danger">*</span>' ?></label>
            <input type="password" name="password" class="form-control" <?= $edicion ? '' : 'required' ?>
                   placeholder="<?= $edicion ? 'Dejar vacío para no cambiarla' : '' ?>">
            <?php if ($edicion): ?><div class="form-text">Solo llená esto si querés cambiar la contraseña.</div><?php endif; ?>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <div>
            <?php if ($edicion && $usr['id'] != $yo['id']): ?>
                <button type="button" class="btn btn-outline-danger" onclick="if(confirm('¿Eliminar este usuario?')) document.getElementById('formEliminar').submit();">
                    <i class="bi bi-trash me-1"></i>Eliminar</button>
            <?php endif; ?>
        </div>
        <div>
            <a href="usuarios.php" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar</button>
        </div>
    </div>
</form>
<?php if ($edicion && $usr['id'] != $yo['id']): ?>
    <form id="formEliminar" method="post" action="usuario_eliminar.php" class="d-none">
    <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    </form>
<?php endif; ?>
</div></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
