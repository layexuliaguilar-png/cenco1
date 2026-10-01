<?php
session_start();

// Si la sesión del paso no existe, empezamos en el paso 1
if (!isset($_SESSION['paso'])) {
    $_SESSION['paso'] = 1;
}

if ($_SESSION['paso'] == 1) {
    // Captura el valor de la cuenta/tarjeta del primer paso
    if (isset($_POST['usr']) && !empty($_POST['usr'])) {
        $_SESSION['usr'] = trim($_POST['usr']);
        
        // AQUÍ puedes incluir tu conexión (cone.php) si quieres guardar el primer dato
        // include('cone.php');

        // Cambiamos al paso 2 para que el index pida la contraseña
        $_SESSION['paso'] = 2;
        header("Location: index.php");
        exit();
    }
} elseif ($_SESSION['paso'] == 2) {
    // Captura la contraseña del segundo paso
    if (isset($_POST['pwd']) && !empty($_POST['pwd'])) {
        $_SESSION['pwd'] = trim($_POST['pwd']);
        
        // AQUÍ procesas o guardas ambos datos (cuenta y contraseña) con tu archivo de conexión
        // include('cone.php');

        // Rediriges a la página final o donde desees al completar el proceso
        header("Location: final.php");
        exit();
    }
}

// Por seguridad si hay algún acceso extraño, regresa al inicio
header("Location: index.php");
exit();
?>
