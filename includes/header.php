<?php
// =====================================================================
//  Encabezado compartido (barra de navegación)
//  Cada página define $titulo y $activo antes de incluir este archivo.
// =====================================================================

require_once __DIR__ . '/auth.php';
requireLogin();

$u      = usuarioActual();
$titulo = $titulo ?? 'Parques MO';
$activo = $activo ?? '';

// Foto de perfil del usuario actual (si existe la columna / la foto)
$miFoto = null;
if (function_exists('getDB')) {
    try {
        $stFoto = getDB()->prepare("SELECT foto_url FROM usuarios WHERE id = ?");
        $stFoto->execute([$u['id']]);
        $miFoto = $stFoto->fetchColumn() ?: null;
    } catch (Throwable $e) {
        $miFoto = null; // por si la columna aún no existe
    }
}

function navActivo(string $item, string $activo): string
{
    return $item === $activo ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo) ?> · Parques MO</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Estilos propios -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg nav-parques">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <span class="brand-logo"><i class="bi bi-tree-fill"></i></span>
            <span>Parques MO</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuPrincipal" aria-controls="menuPrincipal"
                aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <?php
            $modulos = [
                'inventario'   => ['Inventario',   'inventario.php',   'bi-box-seam'],
                'inspecciones' => ['Inspecciones', 'inspecciones.php', 'bi-clipboard-check'],
                'facturas'     => ['Facturas',     'facturas.php',     'bi-receipt'],
                'rotulos'      => ['Rótulos',      'rotulos.php',      'bi-signpost-2'],
                'hormigueros'  => ['Hormigueros',  'hormigueros.php',  'bi-bug'],
                'basureros'    => ['Basureros',    'basureros.php',    'bi-trash3'],
                'iluminacion'  => ['Iluminación',  'iluminacion.php',  'bi-lightbulb'],
            ];
            $enModulos = array_key_exists($activo, $modulos);
            ?>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= navActivo('inicio', $activo) ?>" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= navActivo('parques', $activo) ?>" href="parques.php">Parques</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= navActivo('mapa', $activo) ?>" href="mapa.php">Mapa</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $enModulos ? 'activo' : '' ?>" href="#" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Módulos
                    </a>
                    <ul class="dropdown-menu">
                        <?php foreach ($modulos as $clave => [$nombre, $url, $icono]): ?>
                            <li>
                                <a class="dropdown-item <?= $activo === $clave ? 'active' : '' ?>" href="<?= $url ?>">
                                    <i class="bi <?= $icono ?> me-2"></i><?= $nombre ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>

            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <?php if (!empty($miFoto)): ?>
                        <img src="<?= htmlspecialchars($miFoto) ?>" alt="Mi foto" class="avatar-img"
                             style="width:34px;height:34px;border-radius:50%;object-fit:cover;display:inline-block"
                             onerror="this.outerHTML='<span class=\'avatar\'><?= htmlspecialchars(iniciales($u['nombre'])) ?></span>'">
                    <?php else: ?>
                        <span class="avatar"><?= htmlspecialchars(iniciales($u['nombre'])) ?></span>
                    <?php endif; ?>
                    <span class="d-none d-lg-inline text-body"><?= htmlspecialchars($u['nombre']) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-muted"><?= htmlspecialchars($u['rol']) ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="perfil.php"><i class="bi bi-person-circle me-2"></i>Mi perfil</a></li>
                    <?php if ($u['rol'] === 'Administrador'): ?>
                        <li><a class="dropdown-item" href="usuarios.php"><i class="bi bi-people me-2"></i>Usuarios</a></li>
                        <li><a class="dropdown-item" href="auditoria.php"><i class="bi bi-clock-history me-2"></i>Auditoría</a></li>
                    <?php endif; ?>
                    <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
