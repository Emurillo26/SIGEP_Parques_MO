<?php
// =====================================================================
//  Guarda una inspección (control de plagas o descarga de aguas)
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inspecciones.php');
    exit;
}

$db     = getDB();
$parque = (int)($_POST['parque_numero'] ?? 0);
$tipo   = $_POST['tipo'] ?? '';
$obs    = trim($_POST['observaciones'] ?? '') ?: null;

if ($parque <= 0) {
    header('Location: inspeccion_form.php');
    exit;
}

function limpiar($v) { $v = trim($v ?? ''); return $v !== '' ? $v : null; }

try {
    if ($tipo === 'plagas') {
        $st = $db->prepare(
            "INSERT INTO control_plagas (parque_numero, estado, ubicacion, plaga_activa, monto, medicion, fecha_reporte, observaciones)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $st->execute([
            $parque,
            limpiar($_POST['estado_plaga']),
            limpiar($_POST['ubicacion']),
            limpiar($_POST['plaga_activa']),
            $_POST['monto'] !== '' ? (float)$_POST['monto'] : null,
            limpiar($_POST['medicion']),
            limpiar($_POST['fecha_plaga']),
            $obs,
        ]);
    } elseif ($tipo === 'agua') {
        $st = $db->prepare(
            "INSERT INTO reportes_aguas (parque_numero, zona_intervencion, finca_privada, medio_comunicacion, fecha_reporte, motivo, estado)
             VALUES (?,?,?,?,?,?,?)"
        );
        $st->execute([
            $parque,
            limpiar($_POST['zona_intervencion']),
            limpiar($_POST['finca_privada']),
            limpiar($_POST['medio_comunicacion']),
            limpiar($_POST['fecha_agua']),
            limpiar($_POST['motivo']),
            limpiar($_POST['estado_agua']) ?? 'Abierto',
        ]);
    } elseif ($tipo === 'vegetacion') {
        $st = $db->prepare(
            "INSERT INTO inspecciones_vegetacion (parque_numero, detalle_reporte, detalle_mantenim, fecha_inspeccion)
             VALUES (?,?,?,?)"
        );
        $st->execute([
            $parque,
            limpiar($_POST['detalle_reporte']),
            limpiar($_POST['detalle_mantenim']),
            limpiar($_POST['fecha_veg']),
        ]);
    } else {
        header('Location: inspeccion_form.php');
        exit;
    }


    auditar('registró', 'inspecciones', $parque);
        header('Location: parque.php?numero=' . $parque);
    exit;
} catch (PDOException $e) {
    echo 'No se pudo guardar: ' . htmlspecialchars($e->getMessage());
    echo '<br><a href="inspecciones.php">Volver</a>';
}
