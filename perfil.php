<?php
// =====================================================================
//  Mi perfil — cada usuario edita su nombre, correo, contraseña y foto
// =====================================================================

$titulo = 'Mi perfil';
$activo = '';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$yo = usuarioActual();

$st = $db->prepare("SELECT u.nombre, u.correo, u.foto_url, u.creado_en, r.nombre AS rol
                      FROM usuarios u JOIN roles r ON r.id = u.rol_id
                     WHERE u.id = ?");
$st->execute([$yo['id']]);
$usr = $st->fetch();

require __DIR__ . '/includes/header.php';
?>

<div style="max-width:820px;margin:0 auto">

    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success small py-2"><i class="bi bi-check-circle me-1"></i>Tus datos se actualizaron.</div>
    <?php elseif (isset($_GET['err'])): ?>
        <div class="alert alert-danger small py-2"><i class="bi bi-exclamation-triangle me-1"></i>
            <?php
                $errs = [
                    1 => 'El nombre y el correo son obligatorios.',
                    2 => 'Ese correo ya lo usa otro usuario.',
                    3 => 'Las contraseñas no coinciden.',
                    4 => 'La foto no es una imagen válida (JPG, PNG o WEBP).',
                    5 => 'La foto es muy grande (máx. 5 MB).',
                    6 => 'No se pudo guardar la foto.',
                ];
                echo $errs[(int)$_GET['err']] ?? 'Ocurrió un error.';
            ?>
        </div>
    <?php endif; ?>

    <!-- Encabezado del perfil -->
    <div class="card mb-4 overflow-hidden">
        <div style="height:80px;background:linear-gradient(120deg,var(--verde),var(--verde-osc))"></div>
        <div class="card-body pt-0">
            <div class="d-flex align-items-end gap-3" style="margin-top:-40px">
                <form method="post" action="perfil_guardar.php" enctype="multipart/form-data" id="formFoto" class="position-relative">
                    <?= csrf_field() ?>
                    <input type="hidden" name="accion" value="foto">
                    <?php if (!empty($usr['foto_url'])): ?>
                        <img src="<?= htmlspecialchars($usr['foto_url']) ?>" alt="Mi foto"
                             style="width:92px;height:92px;border-radius:50%;object-fit:cover;border:4px solid #fff;background:#fff"
                             onerror="this.outerHTML='<span class=\'avatar\' style=\'width:92px;height:92px;font-size:2rem;border:4px solid #fff\'><?= htmlspecialchars(iniciales($usr['nombre'])) ?></span>'">
                    <?php else: ?>
                        <span class="avatar" style="width:92px;height:92px;font-size:2rem;border:4px solid #fff"><?= htmlspecialchars(iniciales($usr['nombre'])) ?></span>
                    <?php endif; ?>
                    <label for="inputFoto" title="Cambiar foto"
                           style="position:absolute;right:-2px;bottom:2px;width:30px;height:30px;border-radius:50%;background:var(--verde);color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;border:2px solid #fff">
                        <i class="bi bi-camera-fill" style="font-size:.85rem"></i>
                    </label>
                    <input type="file" id="inputFoto" name="foto" accept="image/jpeg,image/png,image/webp"
                           style="display:none" onchange="document.getElementById('formFoto').submit()">
                </form>
                <div class="pb-1">
                    <div class="h5 mb-0"><?= htmlspecialchars($usr['nombre']) ?></div>
                    <div class="text-muted small"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($usr['correo']) ?></div>
                </div>
                <span class="badge rounded-pill ms-auto mb-2" style="background:var(--verde-claro);color:var(--verde-osc)">
                    <i class="bi bi-person-badge me-1"></i><?= htmlspecialchars($usr['rol']) ?>
                </span>
            </div>
            <p class="text-muted small mt-3 mb-0"><i class="bi bi-camera me-1"></i>Tocá la cámara sobre la foto para cambiarla.</p>
        </div>
    </div>

    <!-- Datos -->
    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h6 mb-3"><i class="bi bi-person-lines-fill me-2"></i>Mis datos</h2>
            <form method="post" action="perfil_guardar.php">
                <?= csrf_field() ?>
                <input type="hidden" name="accion" value="datos">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usr['nombre']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Correo <span class="text-danger">*</span></label>
                        <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($usr['correo']) ?>" required>
                    </div>
                </div>

                <hr class="my-4">
                <h2 class="h6 mb-1"><i class="bi bi-shield-lock me-2"></i>Cambiar contraseña</h2>
                <p class="text-muted small mb-3">Dejá estos campos en blanco si no querés cambiarla.</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small">Nueva contraseña</label>
                        <input type="password" name="clave" class="form-control" autocomplete="new-password">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Repetir contraseña</label>
                        <input type="password" name="clave2" class="form-control" autocomplete="new-password">
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-verde"><i class="bi bi-check-lg me-1"></i>Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
