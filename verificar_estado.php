<?php
// verificar_estado.php
// Endpoint consultado por acces.php y espera.php para detectar
// si el admin del panel pide NUEVO PUSH o marca CREDENCIALES INVÁLIDAS.

session_start();

// --- 1. CABECERAS ANTI-CACHÉ (CRUCIAL para el polling) ---
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// --- 2. SEGURIDAD: solo responder a usuarios en flujo válido ---
// Si el usuario no tiene sesión activa, no exponer el estado
$session_valida = isset($_SESSION['usuario']) || isset($_SESSION['autenticado']);

if (!$session_valida) {
    echo json_encode([
        'login_invalido' => false,
        'token_invalido' => false,
        'error' => 'no_session'
    ]);
    exit();
}

// --- 3. RUTAS CENTRALIZADAS ---
$ruta_estado_login = "/tmp/estado_login.txt";
$ruta_estado_token = "/tmp/estado_token.txt";

$login_invalido = false;
$token_invalido = false;

// --- 4. FUNCIÓN AUXILIAR: leer y limpiar un archivo de estado ---
// Usa flock para evitar race conditions cuando varios clientes
// consultan simultáneamente.
function leer_y_limpiar_estado($ruta) {
    if (!file_exists($ruta)) {
        return false;
    }

    $fp = @fopen($ruta, 'c+');
    if (!$fp) {
        return false;
    }

    $bandera = false;

    if (flock($fp, LOCK_EX)) {
        // IMPORTANTE: rebobinar antes de leer para asegurar posición 0
        rewind($fp);
        $contenido = trim(stream_get_contents($fp));

        if ($contenido === 'invalido') {
            $bandera = true;
            // Limpiamos el archivo bajo el mismo lock (atómico)
            ftruncate($fp, 0);
            rewind($fp);
            fflush($fp);
        }

        flock($fp, LOCK_UN);
    }

    fclose($fp);
    return $bandera;
}

// --- 5. VERIFICAR EL ESTADO DE LOGIN ---
$login_invalido = leer_y_limpiar_estado($ruta_estado_login);

// --- 6. VERIFICAR EL ESTADO DEL TOKEN / PUSH ---
$token_invalido = leer_y_limpiar_estado($ruta_estado_token);

// --- 7. RESPUESTA JSON ---
echo json_encode([
    'login_invalido' => $login_invalido,
    'token_invalido' => $token_invalido,
    'timestamp'      => time()
]);
exit();
?>
