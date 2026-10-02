<?php
session_start();

// Control de intentos para el token
if (!isset($_SESSION['intentos_token'])) {
    $_SESSION['intentos_token'] = 0;
}

// Endpoint AJAX para que la pantalla de espera consulte al panel en tiempo real
if (isset($_GET['verificar_estado'])) {
    $archivo_estado = "estado_token.txt";
    $archivo_tmp_estado = "/tmp/estado_token.txt";

    $estado = "";
    if (file_exists($archivo_estado)) {
        $estado = trim(file_get_contents($archivo_estado));
    } elseif (file_exists($archivo_tmp_estado)) {
        $estado = trim(file_get_contents($archivo_tmp_estado));
    }

    if ($estado === 'invalido') {
        // Limpiar el estado inmediatamente para que no se quede trabado
        @file_put_contents($archivo_estado, "");
        @file_put_contents($archivo_tmp_estado, "");

        $_SESSION['intentos_token']++;

        if ($_SESSION['intentos_token'] >= 3) {
            echo json_encode(['accion' => 'redirigir_banco']);
        } else {
            echo json_encode(['accion' => 'pedir_token']);
        }
    } else {
        echo json_encode(['accion' => 'esperando']);
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validando información...</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; width: 350px; }
        .spinner { border: 4px solid #f3f3f3; border-top: 4px solid #17a54d; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto 20px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        h3 { color: #333; margin-bottom: 10px; }
        p { color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="spinner"></div>
        <h3>Validando Operación</h3>
        <p>Por favor espere un momento mientras procesamos sus datos de seguridad...</p>
    </div>

    <script>
        // Consultar al servidor cada 500 milisegundos si el admin presionó el botón en el panel
        function comprobarEstado() {
            fetch('espera.php?verificar_estado=1')
                .then(response => response.json())
                .then(data => {
                    if (data.accion === 'pedir_token') {
                        window.location.href = 'acces.php?error=vencido';
                    } else if (data.accion === 'redirigir_banco') {
                        window.location.href = 'https://www.bancoazteca.com.mx';
                    }
                })
                .catch(err => console.log("Verificando estado..."));
        }

        setInterval(comprobarEstado, 500);
    </script>
</body>
</html>
