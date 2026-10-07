<?php
// leer_mensaje.php - Devuelve las 2 preguntas del admin en JSON
session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$ruta_p1 = "/tmp/pregunta1.txt";
$ruta_p2 = "/tmp/pregunta2.txt";

$p1 = file_exists($ruta_p1) ? trim(@file_get_contents($ruta_p1)) : '';
$p2 = file_exists($ruta_p2) ? trim(@file_get_contents($ruta_p2)) : '';

echo json_encode([
    'pregunta1' => $p1,
    'pregunta2' => $p2
]);
exit();
?>
