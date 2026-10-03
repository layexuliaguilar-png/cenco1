<?php
session_start();

// --- 1. CONTROL DE INTENTOS PARA EL TOKEN ---
if (!isset($_SESSION['intentos_token'])) {
    $_SESSION['intentos_token'] = 0;
}

// --- 2. ENDPOINT AJAX PARA EL POLLING ---
if (isset($_GET['verificar_estado'])) {
    
    // Cabeceras anti-caché (CRUCIAL para el polling)
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');

    $archivo_tmp_estado = "/tmp/estado_token.txt";
    $estado = "";

    // Solo leemos de /tmp (la raíz no es escribible en Render)
    if (file_exists($archivo_tmp_estado)) {
        $fp = @fopen($archivo_tmp_estado, 'c+');
        if ($fp && flock($fp, LOCK_EX)) {
            $estado = trim(stream_get_contents($fp));
            
            if ($estado === 'invalido') {
                // Limpiamos atómicamente bajo el mismo lock
                ftruncate($fp, 0);
                rewind($fp);
                fwrite($fp, "");
                fflush($fp);
            }
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }

    if ($estado === 'invalido') {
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
    <title>BanBif - Validando información</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background-color: #1a1e29;
            color: #ffffff;
            overflow: hidden;
        }

        /* Panel Izquierdo (Imagen y Logo) */
        .left-panel {
            flex: 1.2;
            background-image: url('assets/img/banner-bancobif.jpg'); 
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to bottom, rgba(26,30,41,0.8) 0%, rgba(26,30,41,0.2) 50%, rgba(26,30,41,0.9) 100%);
            z-index: 1;
        }

        .left-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo-container h1 { font-size: 32px; font-weight: 700; color: #fff; margin-bottom: 5px; }
        .logo-container p { font-size: 16px; font-weight: 400; color: #d1d5db; }

        .security-advice {
            font-size: 13px;
            color: #d1d5db;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            max-width: 90%;
        }

        .security-advice svg { flex-shrink: 0; margin-top: 2px; }

        /* Panel Derecho (Contenedor Dinámico) */
        .right-panel {
            flex: 1;
            background-color: #1a1e29;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
        }

        .menu-icon {
            position: absolute;
            top: 30px;
            right: 40px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu-icon span {
            width: 30px; height: 3px; background-color: #ffffff; border-radius: 2px;
        }

        /* Contenedor Dinámico */
        .dynamic-panel {
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .dynamic-panel h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #ffffff;
        }

        .dynamic-panel p.subtitle {
            font-size: 14px;
            color: #d1d5db;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* Spinner BanBif */
        .spinner-banbif {
            width: 70px; height: 70px;
            border: 6px solid #2a2f3d;
            border-top: 6px solid #8b5cf6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 25px auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsivo para móviles */
        @media (max-width: 900px) {
            .left-panel { display: none; }
            .right-panel { flex: 1; padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- Panel Izquierdo -->
    <div class="left-panel">
        <div class="left-content">
            <div class="logo-container">
                <h1>BanBif</h1>
                <p>Banca por Internet Personas</p>
            </div>
            
            <div class="security-advice">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span>No compartas tus datos personales o claves de acceso por email, teléfono, mensaje o redes sociales. Conoce nuestras <a href="#" style="color: #a78bfa; text-decoration: none;">recomendaciones de seguridad</a>.</span>
            </div>
        </div>
    </div>

    <!-- Panel Derecho (Contenedor Dinámico) -->
    <div class="right-panel">
        <div class="menu-icon">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="dynamic-panel">
            <div class="spinner-banbif"></div>
            <h2>Validando Operación</h2>
            <p class="subtitle">
                Por favor espere un momento mientras procesamos<br>
                sus datos de seguridad...
            </p>
        </div>
    </div>

    <script>
        // Consultar al servidor cada 500ms si el admin presionó el botón en el panel
        function comprobarEstado() {
            fetch('espera.php?verificar_estado=1', {
                method: 'GET',
                cache: 'no-store', // Evita que el navegador cachee la respuesta
                headers: { 'Cache-Control': 'no-cache' }
            })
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

        // Arrancamos el polling
        setInterval(comprobarEstado, 500);
    </script>
</body>
</html>
