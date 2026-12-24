<?php
// =====================================================================
//  Ficha de un parque (detalle con pestañas)
// =====================================================================

$activo = 'parques';

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$db = getDB();
$numero = (int)($_GET['numero'] ?? 0);

$st = $db->prepare(
    "SELECT p.*, d.nombre AS distrito
       FROM parques p
       LEFT JOIN distritos d ON d.id = p.distrito_id
      WHERE p.numero = ?"
);
$st->execute([$numero]);
$p = $st->fetch();

if (!$p) {
    $titulo = 'Parque no encontrado';
    require __DIR__ . '/includes/header.php';
    echo '<div class="text-center text-muted py-5"><i class="bi bi-exclamation-circle fs-1 d-block mb-2"></i>
          Ese parque no existe. <a href="parques.php">Volver a la lista</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$titulo = $p['nombre'];

// Inventario (1 a 1)
$inv = $db->prepare("SELECT * FROM inventario_levantamiento WHERE parque_numero = ?");
$inv->execute([$numero]);
$inv = $inv->fetch();

// Mobiliario, canchas, cerramientos, zonas verdes
$mobiliario = $db->prepare("SELECT id, tipo, material, estado FROM mobiliario WHERE parque_numero = ? ORDER BY tipo");
$mobiliario->execute([$numero]); $mobiliario = $mobiliario->fetchAll();

$canchas = $db->prepare("SELECT id, deportes, estado_loza, existe FROM canchas WHERE parque_numero = ?");
$canchas->execute([$numero]); $canchas = $canchas->fetchAll();

$cerr = $db->prepare("SELECT id, tipo, estado, extension_m FROM cerramientos WHERE parque_numero = ?");
$cerr->execute([$numero]); $cerr = $cerr->fetchAll();

$zverde = $db->prepare("SELECT id, existe, extension_m2 FROM zonas_verdes WHERE parque_numero = ?");
$zverde->execute([$numero]); $zverde = $zverde->fetchAll();

// Iluminación de este parque (postes, luminarias, trámite)
$ilu = $db->prepare("SELECT id, con_postes, postes_2lum, postes_1lum, lum_funcionan, lum_no_funcionan,
                            num_medidor, est_ing_cnfl, plano_electro, solicitud_cnfl,
                            pct_oscuridad, puntuacion_total
                       FROM iluminacion WHERE parque_numero = ? LIMIT 1");
$ilu->execute([$numero]); $ilu = $ilu->fetch();

// Inspecciones de este parque (plagas + aguas)
$plagas = $db->prepare("SELECT estado, fecha_reporte, monto FROM control_plagas WHERE parque_numero = ? ORDER BY fecha_reporte DESC");
$plagas->execute([$numero]);
$plagas = $plagas->fetchAll();

$aguas = $db->prepare("SELECT motivo, fecha_reporte, estado FROM reportes_aguas WHERE parque_numero = ? ORDER BY fecha_reporte DESC");
$aguas->execute([$numero]);
$aguas = $aguas->fetchAll();

$veg = $db->prepare("SELECT detalle_reporte, detalle_mantenim, fecha_inspeccion FROM inspecciones_vegetacion WHERE parque_numero = ? ORDER BY fecha_inspeccion DESC");
$veg->execute([$numero]);
$veg = $veg->fetchAll();

// Última inspección de rótulos del parque
$rot = $db->prepare("SELECT rot_no_fumado, rot_tenencia, rot_nombre_normas, fecha_inspeccion
                       FROM rotulos WHERE parque_numero = ? ORDER BY fecha_inspeccion DESC, id DESC LIMIT 1");
$rot->execute([$numero]);
$rot = $rot->fetch();

require __DIR__ . '/includes/header.php';

// Ayudita para mostrar un dato o un guion
function dato($v) { return ($v === null || $v === '') ? '<span class="text-muted">—</span>' : htmlspecialchars($v); }

// Estado de un rótulo: Instalado (Si) o Pendiente
function estadoRotulo($v) {
    if ($v === 'Si') return '<span class="pill" style="background:var(--verde-claro);color:var(--verde-osc)"><i class="bi bi-check-circle-fill me-1"></i>Instalado</span>';
    return '<span class="pill" style="background:#FDECEC;color:#b00"><i class="bi bi-clock me-1"></i>Pendiente</span>';
}
?>

<a href="parques.php" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Volver a parques</a>

<div class="d-flex justify-content-between align-items-start my-3 flex-wrap gap-2">
    <div class="d-flex gap-3 align-items-center">
        <span class="login-logo"><i class="bi bi-tree-fill"></i></span>
        <div>
            <h1 class="h4 mb-1"><?= htmlspecialchars($p['nombre']) ?> <span class="text-muted fs-6">#<?= (int)$p['numero'] ?></span></h1>
            <p class="text-muted small mb-0">
                <?php
                $ubic = array_filter([$p['distrito'], $p['barrio']]);
                echo $ubic ? htmlspecialchars(implode(' · ', $ubic)) : 'Sin distrito asignado';
                echo ' · Finca ' . htmlspecialchars($p['numero_finca'] ?: '—');
                ?>
            </p>
        </div>
    </div>
    <a href="parque_form.php?numero=<?= (int)$p['numero'] ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-pencil me-1"></i>Editar</a>
</div>

<!-- Pestañas -->
<ul class="nav nav-pills mb-3 gap-1" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-inv">Inventario</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-insp">Inspecciones</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-fotos">Fotos</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-mapa">Mapa</button></li>
</ul>

<div class="tab-content">
    <!-- INVENTARIO -->
    <div class="tab-pane fade show active" id="tab-inv">
        <div class="card"><div class="card-body">
            <?php if ($inv): ?>
                <div class="row g-3">
                    <div class="col-6 col-md-3"><div class="small text-muted">Accesos</div><div><?= dato($inv['accesos_total']) ?></div></div>
                    <div class="col-6 col-md-3"><div class="small text-muted">Con rampa</div><div><?= dato($inv['accesos_con_rampa']) ?></div></div>
                    <div class="col-6 col-md-3"><div class="small text-muted">Rampas cumplen</div><div><?= dato($inv['rampas_cumplen']) ?></div></div>
                    <div class="col-6 col-md-3"><div class="small text-muted">Desnivel</div><div><?= dato($inv['desnivel_acceso']) ?></div></div>
                    <div class="col-6 col-md-3"><div class="small text-muted">Aceras externas</div><div><?= dato($inv['acera_externa']) ?></div></div>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0">Este parque todavía no tiene levantamiento de inventario registrado.</p>
            <?php endif; ?>
        </div></div>

        <div class="row g-3 mt-1">
            <!-- Mobiliario -->
            <div class="col-md-6">
                <div class="card h-100"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 mb-0"><i class="bi bi-bench me-1"></i>Mobiliario <span class="text-muted small">(<?= count($mobiliario) ?>)</span></h2>
                        <a href="mobiliario_form.php?parque=<?= (int)$p['numero'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-plus-lg"></i></a>
                    </div>
                    <?php if ($mobiliario): ?>
                        <table class="table table-sm mb-0"><tbody>
                        <?php foreach ($mobiliario as $m): ?>
                            <tr><td><?= dato($m['tipo']) ?></td><td class="text-muted small"><?= dato($m['material']) ?></td>
                                <td><span class="pill acento-verde"><?= dato($m['estado']) ?></span></td>
                                <td class="text-end"><a href="mobiliario_form.php?id=<?= (int)$m['id'] ?>" class="text-muted"><i class="bi bi-pencil"></i></a></td></tr>
                        <?php endforeach; ?>
                        </tbody></table>
                    <?php else: ?><p class="text-muted small mb-0">Sin mobiliario registrado.</p><?php endif; ?>
                </div></div>
            </div>

            <!-- Canchas -->
            <div class="col-md-6">
                <div class="card h-100"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 mb-0"><i class="bi bi-dribbble me-1"></i>Canchas</h2>
                        <a href="canchas_form.php?parque=<?= (int)$p['numero'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-plus-lg"></i></a>
                    </div>
                    <?php if ($canchas): ?>
                        <?php foreach ($canchas as $c): ?>
                            <div class="mb-2 d-flex justify-content-between align-items-start">
                                <div>
                                    <div><?= $c['existe'] === 'No' ? '<span class="text-muted">No tiene canchas</span>' : dato($c['deportes']) ?></div>
                                    <?php if ($c['estado_loza']): ?><span class="pill acento-verde">Loza: <?= dato($c['estado_loza']) ?></span><?php endif; ?>
                                </div>
                                <a href="canchas_form.php?id=<?= (int)$c['id'] ?>" class="text-muted"><i class="bi bi-pencil"></i></a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?><p class="text-muted small mb-0">Sin datos de canchas.</p><?php endif; ?>
                </div></div>
            </div>

            <!-- Cerramientos -->
            <div class="col-md-6">
                <div class="card h-100"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 mb-0"><i class="bi bi-bounding-box me-1"></i>Cerramientos</h2>
                        <a href="cerramientos_form.php?parque=<?= (int)$p['numero'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-plus-lg"></i></a>
                    </div>
                    <?php if ($cerr): ?>
                        <?php foreach ($cerr as $c): ?>
                            <div class="mb-1 d-flex justify-content-between align-items-start">
                                <div><?= dato($c['tipo']) ?>
                                    <?php if ($c['estado']): ?><span class="pill acento-verde ms-1"><?= dato($c['estado']) ?></span><?php endif; ?>
                                    <?php if ($c['extension_m']): ?><span class="text-muted small ms-1"><?= (float)$c['extension_m'] ?> m</span><?php endif; ?>
                                </div>
                                <a href="cerramientos_form.php?id=<?= (int)$c['id'] ?>" class="text-muted"><i class="bi bi-pencil"></i></a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?><p class="text-muted small mb-0">Sin cerramientos registrados.</p><?php endif; ?>
                </div></div>
            </div>

            <!-- Zonas verdes -->
            <div class="col-md-6">
                <div class="card h-100"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 mb-0"><i class="bi bi-tree me-1"></i>Zonas verdes</h2>
                        <a href="zonas_form.php?parque=<?= (int)$p['numero'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-plus-lg"></i></a>
                    </div>
                    <?php if ($zverde): ?>
                        <?php foreach ($zverde as $z): ?>
                            <div class="d-flex justify-content-between align-items-start">
                                <div><?= $z['existe'] === 'No' ? '<span class="text-muted">No tiene zonas verdes</span>' : 'Sí' ?>
                                    <?php if ($z['extension_m2']): ?><span class="text-muted small ms-1"><?= (float)$z['extension_m2'] ?> m²</span><?php endif; ?>
                                </div>
                                <a href="zonas_form.php?id=<?= (int)$z['id'] ?>" class="text-muted"><i class="bi bi-pencil"></i></a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?><p class="text-muted small mb-0">Sin datos de zonas verdes.</p><?php endif; ?>
                </div></div>
            </div>

            <!-- Rótulos -->
            <div class="col-12">
                <div class="card"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 mb-0"><i class="bi bi-signpost-2 me-1"></i>Rótulos</h2>
                        <a href="rotulo_form.php?parque=<?= (int)$p['numero'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-plus-lg me-1"></i>Registrar</a>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3">
                                <div class="small text-muted mb-2">Rótulo "No fumado"</div>
                                <?= estadoRotulo($rot['rot_no_fumado'] ?? null) ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3">
                                <div class="small text-muted mb-2">Tenencia responsable</div>
                                <?= estadoRotulo($rot['rot_tenencia'] ?? null) ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3">
                                <div class="small text-muted mb-2">Nombre y normas</div>
                                <?= estadoRotulo($rot['rot_nombre_normas'] ?? null) ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($rot && $rot['fecha_inspeccion']): ?>
                        <div class="small text-muted mt-2">Última inspección: <?= date('d/m/Y', strtotime($rot['fecha_inspeccion'])) ?></div>
                    <?php elseif (!$rot): ?>
                        <div class="small text-muted mt-2">Sin inspección de rótulos registrada — los 3 se muestran como pendientes.</div>
                    <?php endif; ?>
                </div></div>
            </div>

            <!-- Iluminación -->
            <div class="col-12">
                <div class="card"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 mb-0"><i class="bi bi-lightbulb me-1"></i>Iluminación</h2>
                        <?php if ($ilu): ?>
                            <a href="iluminacion_form.php?id=<?= (int)$ilu['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-pencil me-1"></i>Editar</a>
                        <?php else: ?>
                            <a href="iluminacion_form.php?parque=<?= (int)$p['numero'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-plus-lg me-1"></i>Agregar datos</a>
                        <?php endif; ?>
                    </div>
                    <?php if ($ilu): ?>
                        <?php
                            $totalPostes = (int)$ilu['postes_2lum'] + (int)$ilu['postes_1lum'];
                            $totalLum = (int)$ilu['lum_funcionan'] + (int)$ilu['lum_no_funcionan'];
                        ?>
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-3">
                                    <div class="small text-muted mb-1">¿Tiene postes?</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($ilu['con_postes'] ?: '—') ?></div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-3">
                                    <div class="small text-muted mb-1">Postes</div>
                                    <div class="fw-semibold"><?= $totalPostes ?></div>
                                    <div class="small text-muted"><?= (int)$ilu['postes_2lum'] ?> de 2 luz · <?= (int)$ilu['postes_1lum'] ?> de 1 luz</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-3">
                                    <div class="small text-muted mb-1">Luminarias</div>
                                    <div class="fw-semibold"><?= $totalLum ?></div>
                                    <div class="small text-muted"><?= (int)$ilu['lum_funcionan'] ?> funcionan · <?= (int)$ilu['lum_no_funcionan'] ?> no</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-3">
                                    <div class="small text-muted mb-1">Medidor</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($ilu['num_medidor'] ?: '—') ?></div>
                                </div>
                            </div>
                        </div>
                        <?php if ($ilu['pct_oscuridad'] !== null || $ilu['est_ing_cnfl'] || $ilu['plano_electro'] || $ilu['solicitud_cnfl']): ?>
                            <div class="row g-3 mt-1">
                                <?php if ($ilu['pct_oscuridad'] !== null): ?>
                                    <div class="col-md-3">
                                        <div class="small text-muted">Oscuridad</div>
                                        <div class="fw-semibold"><?= round((float)$ilu['pct_oscuridad'] * 100) ?>%</div>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-9">
                                    <div class="small text-muted mb-1">Avance del trámite</div>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <span class="pill" style="<?= $ilu['est_ing_cnfl'] ? 'background:var(--verde-claro);color:var(--verde-osc)' : 'background:#F1F1EF;color:#999' ?>">1. Estudio ingeniería<?= $ilu['est_ing_cnfl'] ? ': '.htmlspecialchars($ilu['est_ing_cnfl']) : '' ?></span>
                                        <span class="pill" style="<?= $ilu['plano_electro'] ? 'background:var(--verde-claro);color:var(--verde-osc)' : 'background:#F1F1EF;color:#999' ?>">2. Plano electromecánico<?= $ilu['plano_electro'] ? ': '.htmlspecialchars($ilu['plano_electro']) : '' ?></span>
                                        <span class="pill" style="<?= $ilu['solicitud_cnfl'] ? 'background:var(--verde-claro);color:var(--verde-osc)' : 'background:#F1F1EF;color:#999' ?>">3. Solicitud CNFL</span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted small mb-0">Este parque no tiene datos de iluminación registrados.</p>
                    <?php endif; ?>
                </div></div>
            </div>
        </div>
    </div>

    <!-- INSPECCIONES -->
    <div class="tab-pane fade" id="tab-insp">
        <div class="card mb-3"><div class="card-body">
            <h2 class="h6">Control de plagas</h2>
            <?php if ($plagas): ?>
                <table class="table table-sm mb-0"><tbody>
                <?php foreach ($plagas as $x): ?>
                    <tr><td><?= $x['fecha_reporte'] ? date('d/m/Y', strtotime($x['fecha_reporte'])) : '—' ?></td>
                        <td><span class="pill acento-verde"><?= dato($x['estado']) ?></span></td>
                        <td class="text-end">₡<?= number_format((float)$x['monto']) ?></td></tr>
                <?php endforeach; ?>
                </tbody></table>
            <?php else: ?><p class="text-muted small mb-0">Sin registros.</p><?php endif; ?>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="h6">Descargas de aguas</h2>
            <?php if ($aguas): ?>
                <table class="table table-sm mb-0"><tbody>
                <?php foreach ($aguas as $x): ?>
                    <tr><td><?= $x['fecha_reporte'] ? date('d/m/Y', strtotime($x['fecha_reporte'])) : '—' ?></td>
                        <td><?= dato($x['motivo']) ?></td>
                        <td><span class="pill acento-verde"><?= dato($x['estado']) ?></span></td></tr>
                <?php endforeach; ?>
                </tbody></table>
            <?php else: ?><p class="text-muted small mb-0">Sin registros.</p><?php endif; ?>
        </div></div>
        <div class="card mt-3"><div class="card-body">
            <h2 class="h6">Especies vegetales</h2>
            <?php if ($veg): ?>
                <table class="table table-sm mb-0"><tbody>
                <?php foreach ($veg as $x): ?>
                    <tr><td class="text-muted small" style="white-space:nowrap"><?= $x['fecha_inspeccion'] ? date('d/m/Y', strtotime($x['fecha_inspeccion'])) : '—' ?></td>
                        <td><?= dato($x['detalle_reporte']) ?></td>
                        <td class="text-muted small"><?= dato($x['detalle_mantenim']) ?></td></tr>
                <?php endforeach; ?>
                </tbody></table>
            <?php else: ?><p class="text-muted small mb-0">Sin registros.</p><?php endif; ?>
        </div></div>
    </div>

    <!-- FOTOS -->
    <div class="tab-pane fade" id="tab-fotos">
        <div class="card"><div class="card-body">
        <?php if (isset($_GET['ok'])): ?>
            <div class="alert alert-success small py-2"><i class="bi bi-check-circle me-1"></i>Foto actualizada.</div>
        <?php elseif (isset($_GET['err'])): ?>
            <div class="alert alert-danger small py-2"><i class="bi bi-exclamation-triangle me-1"></i>
                <?php
                    $errores = [1 => 'No se seleccionó ninguna foto.', 2 => 'La foto es muy grande (máx. 5 MB).',
                                3 => 'El archivo no es una imagen válida (JPG, PNG o WEBP).', 4 => 'No se pudo guardar la foto.'];
                    echo $errores[(int)$_GET['err']] ?? 'Ocurrió un error al subir la foto.';
                ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($p['foto_url'])): ?>
            <div class="row g-3">
                <div class="col-md-7">
                    <img src="<?= htmlspecialchars($p['foto_url']) ?>" alt="Foto de <?= htmlspecialchars($p['nombre']) ?>"
                         class="w-100 rounded" style="max-height:420px;object-fit:cover"
                         onerror="this.parentElement.innerHTML='<div class=\'text-muted text-center py-5\'><i class=\'bi bi-image\'></i> No se pudo cargar la foto</div>'">
                </div>
                <div class="col-md-5">
                    <?php if (!empty($p['descripcion'])): ?>
                        <h2 class="h6">Descripción</h2>
                        <p class="text-muted small"><?= htmlspecialchars($p['descripcion']) ?></p>
                    <?php endif; ?>
                    <p class="text-muted small"><i class="bi bi-info-circle me-1"></i>Foto del portal de la Municipalidad (o subida al sistema).</p>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center text-muted py-4">
                <i class="bi bi-images fs-1 d-block mb-2"></i>
                Este parque todavía no tiene foto asignada.
            </div>
        <?php endif; ?>

        <hr class="my-4">
        <h2 class="h6 mb-2"><i class="bi bi-upload me-1"></i>Subir o cambiar la foto</h2>
        <form method="post" action="parque_foto_subir.php" enctype="multipart/form-data" class="row g-2 align-items-end">
    <?= csrf_field() ?>
            <input type="hidden" name="numero" value="<?= (int)$p['numero'] ?>">
            <div class="col-md-8">
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control" required>
                <div class="form-text">JPG, PNG o WEBP · máximo 5 MB. Reemplaza la foto actual.</div>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-verde w-100"><i class="bi bi-upload me-1"></i>Subir foto</button>
            </div>
        </form>
        </div></div>
    </div>

    <!-- MAPA -->
    <div class="tab-pane fade" id="tab-mapa">
        <div class="card"><div class="card-body">
            <?php if ($p['latitud'] && $p['longitud']): ?>
                <iframe width="100%" height="320" style="border:0;border-radius:12px"
                    src="https://www.google.com/maps?q=<?= $p['latitud'] ?>,<?= $p['longitud'] ?>&output=embed"></iframe>
            <?php else: ?>
                <p class="text-muted small mb-0 text-center py-4"><i class="bi bi-geo-alt fs-1 d-block mb-2"></i>Este parque no tiene coordenadas registradas todavía.</p>
            <?php endif; ?>
        </div></div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
