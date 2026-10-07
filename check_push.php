<?php
// check_push.php - Endpoint consultado por index.php cada 1 segundo
// Verifica si el admin presionó "PUSH" para este usuario específico
// y también si marcó las credenciales como inválidas.

session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// --- Rutas centralizadas ---
$ruta_push         = "/tmp/signal_push.txt";
$ruta_estado_login = "/tmp/estado_login.txt";

// --- Asegurar que existan los archivos ---
foreach ([$ruta_push, $ruta_estado_login] as $ruta) {
    if (!file_exists($ruta)) {
        @file_put_contents($ruta, "");
    }
}

$pushed = false;
$login_invalido = false;

// --- Usuario actual (viene por GET o desde la sesión) ---
$usuario = isset($_GET['u']) ? trim($_GET['u']) : '';
if ($usuario === '') {
    $usuario = $_SESSION['usuario'] ?? '';
}

// ============================================================
// 1. VERIFICAR SEÑAL DE PUSH PARA ESTE USUARIO
// ============================================================
if ($usuario !== '' && file_exists($ruta_push)) {
    $fp = @fopen($ruta_push, 'c+');
    if ($fp && flock($fp, LOCK_EX)) {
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
                
                // Señal válida (menos de 30 segundos de antigüedad)
                if ($antiguedad >= 0 && $antiguedad < 30) {
                    // Si es para este usuario → marcar y NO reescribir
                    if ($u === $usuario) {
                        $pushed = true;
                        // No la agregamos a nuevas_lineas → se consume
                    } else {
                        // Es de otro usuario → mantener
                        $nuevas_lineas[] = $linea;
                    }
                }
                // Si tiene más de 30s → se descarta (limpieza automática)
            }
            
            // Reescribir con las señales válidas restantes
            ftruncate($fp, 0);
            rewind($fp);
            if (count($nuevas_lineas) > 0) {
                fwrite($fp, implode("\n", $nuevas_lineas) . "\n");
            }
            fflush($fp);
        }
        
        flock($fp, LOCK_UN);
        fclose($fp);
    }
}

// ============================================================
// 2. VERIFICAR SEÑAL DE "CREDENCIALES INVÁLIDAS"
// ============================================================
if (file_exists($ruta_estado_login)) {
    $fp = @fopen($ruta_estado_login, 'c+');
    if ($fp && flock($fp, LOCK_EX)) {
        rewind($fp);
        $contenido = trim(stream_get_contents($fp));
        
        if ($contenido === 'invalido') {
            $login_invalido = true;
            // Limpiar la señal
            ftruncate($fp, 0);
            rewind($fp);
            fflush($fp);
        }
        
        flock($fp, LOCK_UN);
        fclose($fp);
    }
}

// ============================================================
// 3. RESPUESTA JSON
// ============================================================
echo json_encode([
    'pushed'         => $pushed,
    'login_invalido' => $login_invalido,
    'timestamp'      => time(),
    'usuario'        => $usuario
]);
exit();
?>
