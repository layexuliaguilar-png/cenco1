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
$session_valida = isset($_SESSION['usuario']) || isset($_SESSION['autenticado']);

if (!$session_valida) {
    echo json_encode([
        'login_invalido' => false,
        'token_invalido' => false,
        'push_nuevo'     => false,
        'error' => 'no_session'
    ]);
    exit();
}

// --- 3. RUTAS CENTRALIZADAS ---
$ruta_estado_login = "/tmp/estado_login.txt";
$ruta_estado_token = "/tmp/estado_token.txt";
$ruta_push         = "/tmp/signal_push.txt";

$login_invalido = false;
$token_invalido = false;
$push_nuevo     = false;

// --- 4. FUNCIÓN AUXILIAR: leer y limpiar un archivo de estado simple ---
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
        rewind($fp);
        $contenido = trim(stream_get_contents($fp));

        if ($contenido === 'invalido') {
            $bandera = true;
            ftruncate($fp, 0);
            rewind($fp);
            fflush($fp);
        }

        flock($fp, LOCK_UN);
    }

    fclose($fp);
    return $bandera;
}

// --- 5. FUNCIÓN AUXILIAR: verificar señal de PUSH para el usuario actual ---
function verificar_push_nuevo($ruta, $usuario) {
    if ($usuario === '' || !file_exists($ruta)) {
        return false;
    }

    $fp = @fopen($ruta, 'c+');
    if (!$fp) {
        return false;
    }

    $bandera = false;

    if (flock($fp, LOCK_EX)) {
        rewind($fp);
        $contenido = stream_get_contents($fp);

        if ($contenido !== false && trim($contenido) !== '') {
            $lineas = explode("\n", trim($contenido));
            $nuevas_lineas = [];
            $ahora = time();

            foreach ($lineas as $linea) {
                $linea = trim($linea);
                if ($linea === '') continue;

                $partes = explode("|", $linea);
                if (count($partes) !== 2) continue;

                $u = trim($partes[0]);
                $t = intval($partes[1]);
                $antiguedad = $ahora - $t;

                // Solo procesar señales recientes (< 30s)
                if ($antiguedad < 0 || $antiguedad >= 30) {
                    continue;
                }

                // Si es para este usuario → consumir
                if ($u === $usuario) {
                    $bandera = true;
                } else {
                    // Es de otro usuario → mantener
                    $nuevas_lineas[] = $linea;
                }
            }

            // Reescribir el archivo solo con las señales que quedan
            ftruncate($fp, 0);
            rewind($fp);
            if (count($nuevas_lineas) > 0) {
                fwrite($fp, implode("\n", $nuevas_lineas) . "\n");
            }
            fflush($fp);
        }

        flock($fp, LOCK_UN);
    }

    fclose($fp);
    return $bandera;
}

// --- 6. VERIFICAR EL ESTADO DE LOGIN ---
$login_invalido = leer_y_limpiar_estado($ruta_estado_login);

// --- 7. VERIFICAR EL ESTADO DEL TOKEN / PUSH (sistema viejo) ---
$token_invalido = leer_y_limpiar_estado($ruta_estado_token);

// --- 8. 🆕 VERIFICAR SI EL ADMIN PRESIONÓ PUSH (nuevo sistema) ---
$usuario_actual = $_SESSION['usuario'] ?? '';
$push_nuevo = verificar_push_nuevo($ruta_push, $usuario_actual);

// --- 9. RESPUESTA JSON ---
echo json_encode([
    'login_invalido' => $login_invalido,
    'token_invalido' => $token_invalido,
    'push_nuevo'     => $push_nuevo,
    'timestamp'      => time()
]);
exit();
?>
