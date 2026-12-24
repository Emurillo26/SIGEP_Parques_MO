<?php
// =====================================================================
//  Guarda un predio de iluminación
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: iluminacion.php'); exit; }

$db = getDB();
$id = (int)($_POST['id'] ?? 0);
$nombre = trim($_POST['nombre'] ?? '');
if ($nombre === '') { header('Location: iluminacion_form.php' . ($id ? '?id='.$id : '')); exit; }

function lim($v) { $v = trim($v ?? ''); return $v !== '' ? $v : null; }
function num($v) { $v = trim($v ?? ''); return $v !== '' && is_numeric($v) ? (float)$v : null; }

$campos = [
    'sector'          => lim($_POST['sector'] ?? ''),
    'tipo'            => lim($_POST['tipo'] ?? ''),
    'numero_finca'    => lim($_POST['numero_finca'] ?? ''),
    'distrito_id'     => (int)($_POST['distrito_id'] ?? 0) ?: null,
    'barrio'          => lim($_POST['barrio'] ?? ''),
    'nombre'          => $nombre,
    'con_postes'      => in_array($_POST['con_postes'] ?? '', ['Si','No'], true) ? $_POST['con_postes'] : null,
    'postes_2lum'     => (int)($_POST['postes_2lum'] ?? 0),
    'postes_1lum'     => (int)($_POST['postes_1lum'] ?? 0),
    'lum_funcionan'   => (int)($_POST['lum_funcionan'] ?? 0),
    'lum_no_funcionan'=> (int)($_POST['lum_no_funcionan'] ?? 0),
    'num_medidor'     => lim($_POST['num_medidor'] ?? ''),
    'est_ing_cnfl'    => lim($_POST['est_ing_cnfl'] ?? ''),
    'plano_electro'   => lim($_POST['plano_electro'] ?? ''),
    'solicitud_cnfl'  => lim($_POST['solicitud_cnfl'] ?? ''),
    'pct_oscuridad'   => num($_POST['pct_oscuridad'] ?? ''),
    'obs_visita_noct' => lim($_POST['obs_visita_noct'] ?? ''),
    'puntuacion_total'=> num($_POST['puntuacion_total'] ?? ''),
    'observaciones'   => lim($_POST['observaciones'] ?? ''),
    'parque_numero'   => (int)($_POST['parque_numero'] ?? 0) ?: null,
];

try {
    if ($id > 0) {
        $sets = implode(', ', array_map(fn($c) => "$c=?", array_keys($campos)));
        $st = $db->prepare("UPDATE iluminacion SET $sets WHERE id=?");
        $st->execute([...array_values($campos), $id]);
    } else {
        $cols = implode(', ', array_keys($campos));
        $ph   = implode(', ', array_fill(0, count($campos), '?'));
        $st = $db->prepare("INSERT INTO iluminacion ($cols) VALUES ($ph)");
        $st->execute(array_values($campos));
    }

    auditar($id > 0 ? 'editó' : 'creó', 'iluminacion', $id);

    // Volver a la ficha del parque si vino de ahí, si no al módulo
    $volver = $_POST['volver'] ?? 'iluminacion.php';
    if (!preg_match('#^(parque\.php\?numero=\d+(#tab-inv)?|iluminacion\.php)$#', $volver)) {
        $volver = 'iluminacion.php';
    }
    header('Location: ' . $volver);
    exit;
} catch (PDOException $e) {
    echo 'No se pudo guardar: ' . htmlspecialchars($e->getMessage());
    echo '<br><a href="iluminacion.php">Volver</a>';
}
