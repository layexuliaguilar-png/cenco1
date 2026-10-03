<?php
// verificar_estado.php

// --- 1. CABECERAS ANTI-CACHÉ (CRUCIAL para el polling) ---
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// --- 2. RUTAS CENTRALIZADAS ---
$ruta_estado_login = "/tmp/estado_login.txt";
$ruta_estado_token = "/tmp/estado_token.txt";

$login_invalido = false;
$token_invalido = false;

// --- 3. VERIFICACIÓN DEL ESTADO DE LOGIN ---
if (file_exists($ruta_estado_login)) {
    // Abrimos el archivo en modo lectura+escritura para bloquearlo
    $fp = @fopen($ruta_estado_login, 'c+');
    if ($fp && flock($fp, LOCK_EX)) {
        $contenido = trim(stream_get_contents($fp));
        
        if ($contenido === 'invalido') {
            $login_invalido = true;
            // Limpiamos el archivo de forma atómica (bajo el mismo lock)
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, "");
            fflush($fp);
        }
        flock($fp, LOCK_UN);
        fclose($fp);
    }
}

// --- 4. VERIFICACIÓN DEL ESTADO DE TOKEN ---
if (file_exists($ruta_estado_token)) {
    $fp = @fopen($ruta_estado_token, 'c+');
    if ($fp && flock($fp, LOCK_EX)) {
        $contenido = trim(stream_get_contents($fp));
        
        if ($contenido === 'invalido') {
            $token_invalido = true;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, "");
            fflush($fp);
        }
        flock($fp, LOCK_UN);
        fclose($fp);
    }
}

// --- 5. RESPUESTA JSON ---
echo json_encode([
    'login_invalido' => $login_invalido,
    'token_invalido' => $token_invalido,
    'timestamp' => time() // Útil para depurar si el polling está llegando
]);
exit();
?>
