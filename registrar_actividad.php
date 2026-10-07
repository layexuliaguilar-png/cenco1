<?php
// registrar_actividad.php
session_start();

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$ruta_actividad = "/tmp/actividad.txt";

$usuario = isset($_GET['u']) ? trim($_GET['u']) : '';
if ($usuario === '') {
    $usuario = $_SESSION['usuario'] ?? '';
}

if ($usuario === '') {
    echo 'NO_USER';
    exit();
}

$registro = $usuario . "|" . time() . PHP_EOL;
@file_put_contents($ruta_actividad, $registro, FILE_APPEND | LOCK_EX);

// Auto-limpieza cada 200KB
if (file_exists($ruta_actividad) && filesize($ruta_actividad) > 200000) {
    @file_put_contents($ruta_actividad, "");
}

echo 'OK';
exit();
?>
