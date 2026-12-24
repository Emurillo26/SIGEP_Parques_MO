<?php
// =====================================================================
//  Manejo de sesión y protección de páginas
//  Se incluye al inicio de cada página que requiera login.
// =====================================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Corta el acceso si no hay sesión iniciada.
 * Se llama al inicio de cada página protegida.
 */
function requireLogin(): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Devuelve los datos del usuario que tiene la sesión activa.
 */
function usuarioActual(): array
{
    return [
        'id'     => $_SESSION['usuario_id']     ?? null,
        'nombre' => $_SESSION['usuario_nombre'] ?? '',
        'rol'    => $_SESSION['usuario_rol']    ?? '',
    ];
}

/**
 * Saca las iniciales del nombre para el avatarcito (ej. "Engel García" -> "EG").
 */
function iniciales(string $nombre): string
{
    $partes = preg_split('/\s+/', trim($nombre));
    $a = strtoupper(mb_substr($partes[0] ?? '', 0, 1));
    $b = strtoupper(mb_substr($partes[1] ?? '', 0, 1));
    return $a . $b;
}

// =====================================================================
//  Seguridad: token CSRF (evita que otra página envíe formularios falsos)
// =====================================================================

/** Devuelve el token CSRF de la sesión (lo crea si no existe). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Campo oculto para poner dentro de cada formulario. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

/**
 * Verifica el token en las peticiones POST. Si no coincide, corta.
 * Se llama al inicio de cada handler que guarda o borra.
 */
function verificar_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $enviado = $_POST['csrf'] ?? '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $enviado)) {
        http_response_code(403);
        exit('Acción no autorizada (token de seguridad inválido). Volvé atrás y probá de nuevo.');
    }
}

// =====================================================================
//  Auditoría: registrar quién hizo qué
// =====================================================================

/**
 * Guarda una acción en la bitácora.
 * @param string $accion      Ej. "creó", "editó", "eliminó"
 * @param string $tabla       Tabla/módulo afectado
 * @param mixed  $registroId  ID o número del registro
 * @param string $detalle     Texto libre opcional
 */
function auditar(string $accion, string $tabla, $registroId = null, string $detalle = ''): void
{
    try {
        $u = usuarioActual();
        $db = getDB();
        $db->prepare(
            "INSERT INTO auditoria (usuario_id, usuario_nombre, accion, tabla_afectada, registro_id, detalle, ip)
             VALUES (?,?,?,?,?,?,?)"
        )->execute([
            $u['id'], $u['nombre'], $accion, $tabla,
            $registroId !== null ? (string)$registroId : null,
            $detalle !== '' ? $detalle : null,
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable $e) {
        // La auditoría nunca debe romper la operación principal.
    }
}
