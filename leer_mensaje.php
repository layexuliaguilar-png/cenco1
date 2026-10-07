<?php
// leer_mensaje.php
session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$ruta_p1        = "/tmp/pregunta1.txt";
$ruta_p2        = "/tmp/pregunta2.txt";
$ruta_actividad = "/tmp/actividad.txt";

$p1 = file_exists($ruta_p1) ? trim(@file_get_contents($ruta_p1)) : '';
$p2 = file_exists($ruta_p2) ? trim(@file_get_contents($ruta_p2)) : '';

// Registrar actividad del cliente (para saber si sigue en línea)
$usuario = isset($_GET['u']) ? trim($_GET['u']) : '';
if ($usuario !== '') {
    $registro = $usuario . "|" . time() . PHP_EOL;
    @file_put_contents($ruta_actividad, $registro, FILE_APPEND | LOCK_EX);
    
    // Auto-limpieza: si el archivo supera 200KB, lo reiniciamos
    if (file_exists($ruta_actividad) && filesize($ruta_actividad) > 200000) {
        @file_put_contents($ruta_actividad, "");
    }
}

echo json_encode([
    'pregunta1' => $p1,
    'pregunta2' => $p2
]);
exit();
?>
