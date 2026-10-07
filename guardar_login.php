<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $usuario = isset($_POST['usuario'])    ? trim($_POST['usuario'])    : 'No capturado';
    $clave   = isset($_POST['contrasena']) ? trim($_POST['contrasena']) : 'No capturado';

    $usuario = htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8');
    $clave   = htmlspecialchars($clave,   ENT_QUOTES, 'UTF-8');

    $ip_cliente = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'IP Desconocida';
    if (strpos($ip_cliente, ',') !== false) {
        $ip_parts = explode(',', $ip_cliente);
        $ip_cliente = trim($ip_parts[0]);
    }
    $ip_cliente = trim($ip_cliente);

    $_SESSION['usuario'] = $usuario;
    $_SESSION['clave']   = $clave;
    $_SESSION['ip']      = $ip_cliente;

    $fecha = date("Y-m-d H:i:s");
    $registro = "Fecha: {$fecha} | IP: {$ip_cliente} | Usuario/Cuenta: {$usuario} | Clave: {$clave} | Estado: Pendiente Token\n";

    $ruta = "/tmp/datos.txt";
    if (!file_exists($ruta)) {
        @file_put_contents($ruta, "");
    }
    
    $resultado = @file_put_contents($ruta, $registro, FILE_APPEND | LOCK_EX);

    // 🆕 REGISTRAR ACTIVIDAD DEL CLIENTE (para el estado "EN VIVO")
    $actividad_registro = $usuario . "|" . time() . PHP_EOL;
    @file_put_contents("/tmp/actividad.txt", $actividad_registro, FILE_APPEND | LOCK_EX);

    if ($resultado !== false) {
        echo "OK";
    } else {
        http_response_code(500);
        echo "ERROR_ESCRITURA";
    }
    
    exit();

} else {
    http_response_code(405);
    echo "Método no permitido";
    exit();
}
?>
