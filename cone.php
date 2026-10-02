<?php
// cone.php - Procesamiento y guardado seguro en la ruta temporal de Render
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usr']) ? $_POST['usr'] : (isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'No capturado');
    $clave = isset($_POST['pwd']) ? $_POST['pwd'] : (isset($_SESSION['clave']) ? $_SESSION['clave'] : 'No capturado');
    $token = isset($_POST['token_completo']) ? $_POST['token_completo'] : 'No ingresado';

    $registro = "Fecha: " . date("Y-m-d H:i:s") . " | Usuario: " . $usuario . " | Clave: " . $clave . " | Token: " . $token . "\n";

    // Usar la carpeta /tmp permitida en Render para escritura
    $archivo = "/tmp/datos.txt";
    file_put_contents($archivo, $registro, FILE_APPEND);

    header("Location: final.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
