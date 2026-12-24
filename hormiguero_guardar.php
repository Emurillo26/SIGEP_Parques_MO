<?php
// =====================================================================
//  Guarda un control de plagas (hormiguero) + sus fechas de intervención
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: hormigueros.php');
    exit;
}

$db = getDB();
$id = (int)($_POST['id'] ?? 0);

function limpiar($v) { $v = trim($v ?? ''); return $v !== '' ? $v : null; }
function enumVal($v, $ok) { $v = trim($v ?? ''); return in_array($v, $ok, true) ? $v : null; }

$parqueNum = (int)($_POST['parque_numero'] ?? 0);
$parqueNum = $parqueNum > 0 ? $parqueNum : null;
$parqueNom = limpiar($_POST['parque_nombre']);
$estado    = limpiar($_POST['estado']);
$ubic      = limpiar($_POST['ubicacion']);
$plaga     = enumVal($_POST['plaga_activa'] ?? '', ['Activo','Inactivo']);
$monto     = trim($_POST['monto'] ?? '') !== '' ? (float)$_POST['monto'] : null;
$medicion  = limpiar($_POST['medicion']);
$fReporte  = limpiar($_POST['fecha_reporte']);
$fMedicion = limpiar($_POST['fecha_medicion']);
$obs       = limpiar($_POST['observaciones']);

// Fechas de intervención
$interv = array_values(array_filter(array_map('trim', $_POST['interv'] ?? []), fn($x) => $x !== ''));
$totInt = count($interv) ?: null;

// Facturas / pagos (arrays paralelos)
$facNums = $_POST['fac_numero'] ?? [];
$facMons = $_POST['fac_monto'] ?? [];
$facturas = [];
for ($i = 0; $i < count($facNums); $i++) {
    $fn = trim($facNums[$i] ?? '');
    $fm = trim($facMons[$i] ?? '');
    if ($fn === '' && $fm === '') continue;
    $facturas[] = ['numero' => $fn ?: null, 'monto' => $fm !== '' ? (float)$fm : null];
}

try {
    if ($id > 0) {
        $st = $db->prepare("UPDATE control_plagas SET parque_numero=?, parque_nombre=?, estado=?, ubicacion=?, plaga_activa=?, monto=?, medicion=?, fecha_reporte=?, fecha_medicion=?, totales_intervenciones=?, observaciones=? WHERE id=?");
        $st->execute([$parqueNum, $parqueNom, $estado, $ubic, $plaga, $monto, $medicion, $fReporte, $fMedicion, $totInt, $obs, $id]);
        $db->prepare("DELETE FROM intervenciones WHERE control_plaga_id = ?")->execute([$id]);
        $db->prepare("DELETE FROM plaga_facturas WHERE control_plaga_id = ?")->execute([$id]);
    } else {
        $st = $db->prepare("INSERT INTO control_plagas (parque_numero, parque_nombre, estado, ubicacion, plaga_activa, monto, medicion, fecha_reporte, fecha_medicion, totales_intervenciones, observaciones) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $st->execute([$parqueNum, $parqueNom, $estado, $ubic, $plaga, $monto, $medicion, $fReporte, $fMedicion, $totInt, $obs]);
        $id = (int)$db->lastInsertId();
    }

    if ($interv) {
        $ins = $db->prepare("INSERT INTO intervenciones (control_plaga_id, fecha) VALUES (?,?)");
        foreach ($interv as $f) { $ins->execute([$id, $f]); }
    }

    if ($facturas) {
        $insf = $db->prepare("INSERT INTO plaga_facturas (control_plaga_id, numero, monto) VALUES (?,?,?)");
        foreach ($facturas as $ft) { $insf->execute([$id, $ft['numero'], $ft['monto']]); }
    }


    auditar($id > 0 ? 'editó' : 'creó', 'hormigueros', $id);
        header('Location: hormigueros.php');
    exit;
} catch (PDOException $e) {
    echo 'No se pudo guardar: ' . htmlspecialchars($e->getMessage());
    echo '<br><a href="hormigueros.php">Volver</a>';
}
