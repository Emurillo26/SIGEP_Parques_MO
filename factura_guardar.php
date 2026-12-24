<?php
// =====================================================================
//  Guarda una orden de pedido y sus facturas gastadas
//  (el saldo NO se guarda: se calcula como Monto Total - suma de facturas)
// =====================================================================

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
verificar_csrf();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: facturas.php');
    exit;
}

$db    = getDB();
$id    = (int)($_POST['id'] ?? 0);
$anio  = trim($_POST['anio'] ?? '') ?: null;
$prov  = trim($_POST['proveedor'] ?? '') ?: null;
$oc    = trim($_POST['oc'] ?? '') ?: null;
$total = trim($_POST['monto_total'] ?? '') !== '' ? (float)$_POST['monto_total'] : null;
$obs   = trim($_POST['observaciones'] ?? '') ?: null;

$numeros = $_POST['numero'] ?? [];
$montos  = $_POST['monto'] ?? [];

$filas = [];
$primerNumero = null;
for ($i = 0; $i < count($numeros); $i++) {
    $num = trim($numeros[$i] ?? '');
    $mon = trim($montos[$i] ?? '');
    if ($num === '' && $mon === '') continue;
    $filas[] = ['numero' => $num ?: null, 'monto' => $mon !== '' ? (float)$mon : null];
    if ($primerNumero === null && $num !== '') $primerNumero = $num;
}

try {
    if ($id > 0) {
        $st = $db->prepare("UPDATE facturas SET anio=?, numero=?, proveedor=?, oc=?, monto=?, monto_total=?, observaciones=? WHERE id=?");
        $st->execute([$anio, $primerNumero, $prov, $oc, $total, $total, $obs, $id]);
        $db->prepare("DELETE FROM factura_numeros WHERE factura_id = ?")->execute([$id]);
    } else {
        $st = $db->prepare("INSERT INTO facturas (anio, numero, proveedor, oc, monto, monto_total, observaciones) VALUES (?,?,?,?,?,?,?)");
        $st->execute([$anio, $primerNumero, $prov, $oc, $total, $total, $obs]);
        $id = (int)$db->lastInsertId();
    }

    if ($filas) {
        $ins = $db->prepare("INSERT INTO factura_numeros (factura_id, numero, monto) VALUES (?,?,?)");
        foreach ($filas as $fila) {
            $ins->execute([$id, $fila['numero'], $fila['monto']]);
        }
    }


    auditar($id > 0 ? 'editó' : 'creó', 'facturas', $id);
        header('Location: orden.php?id=' . $id);
    exit;
} catch (PDOException $e) {
    echo 'No se pudo guardar: ' . htmlspecialchars($e->getMessage());
    echo '<br><a href="facturas.php">Volver</a>';
}
