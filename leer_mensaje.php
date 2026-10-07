<?php
session_start();
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
$ruta_mensaje = "/tmp/mensaje_admin.txt";
if (file_exists($ruta_mensaje)) {
    echo @file_get_contents($ruta_mensaje);
} else {
    echo '';
}
exit();
?>
