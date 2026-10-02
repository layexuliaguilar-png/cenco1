<?php
session_start();
$usuario_admin = "admin";
$clave_admin = "admin123";

// Manejo de acciones desde el panel (Reintentar Token o Reintentar Usuario/Clave)
if (isset($_GET['accion']) && isset($_GET['id'])) {
    $accion = $_GET['accion'];
    // Aquí puedes guardar el estado en un archivo de control por sesión o general
    if ($accion === 'token_invalido') {
        file_put_contents("estado_token.txt", "invalido");
    } elseif ($accion === 'login_invalido') {
        file_put_contents("estado_login.txt", "invalido");
    }
    header("Location: panel.php");
    exit();
}

if (isset($_POST['login_user'])) {
    if ($_POST['login_user'] === $usuario_admin && $_POST['login_pass'] === $clave_admin) {
        $_SESSION['autenticado'] = true;
    } else {
        $error = "Credenciales incorrectas";
    }
}

if (isset($_GET['logout'])) {
    unset($_SESSION['autenticado']);
    header("Location: panel.php");
    exit();
}

if (!isset($_SESSION['autenticado'])):
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Panel</title>
<style>
    body { font-family: Arial, sans-serif; background: #222; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
    .login-box { background: #fff; padding: 30px; border-radius: 8px; width: 300px; text-align: center; }
    input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
    button { width: 100%; padding: 10px; background: #17a54d; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
</style>
</head>
<body>
    <div class="login-box">
        <h3>Panel de Control</h3>
        <?php if(isset($error)) echo "<p style='color:red; font-size:12px;'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="login_user" placeholder="Usuario" required>
            <input type="password" name="login_pass" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>
<?php exit(); endif; ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel en Tiempo Real - Banco Azteca</title>
<meta http-equiv="refresh" content="5">
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
    .header { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 15px 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .container { margin-top: 20px; display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
    .card { background: #fff; border-radius: 6px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); border-left: 6px solid #17a54d; }
    .card h4 { margin: 0 0 10px 0; color: #333; }
    .card p { margin: 6px 0; font-size: 14px; color: #555; word-break: break-all; }
    .btn-accion { background: #d9534f; color: #fff; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 8px; width: 100%; text-decoration: none; display: inline-block; text-align: center; }
    .btn-accion:hover { background: #c9302c; }
    .btn-user { background: #f0ad4e; }
    .btn-user:hover { background: #ec971f; }
    .logout { background: #333; color: #fff; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 13px; }
</style>
</head>
<body>

    <div class="header">
        <h2>Panel de Datos Recibidos 🦆</h2>
        <div>
            <button onclick="reproducirSonidoPato()" style="padding: 8px 12px; background:#17a54d; color:#fff; border:none; border-radius:4px; cursor:pointer; margin-right:10px;">Probar Sonido 🔊</button>
            <a href="panel.php?logout=true" class="logout">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <?php
        $lineas = [];
        if (file_exists("datos.txt")) {
            $lineas = array_merge($lineas, file("datos.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        }
        if (file_exists("/tmp/datos.txt")) {
            $lineas = array_merge($lineas, file("/tmp/datos.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        }

        $total_actual = count($lineas);

        if (!empty($lineas)) {
            $lineas = array_unique($lineas);
            $lineas = array_reverse($lineas); 
            foreach ($lineas as $index => $linea) {
                echo '<div class="card">';
                echo '<h4>Registro Capturado</h4>';
                echo '<p>' . htmlspecialchars($linea) . '</p>';
                // Botón para pedir Token Nuevamente
                echo '<a href="panel.php?accion=token_invalido&id=' . $index . '" class="btn-accion">Solicitar Token Nuevamente</a>';
                // Botón NUEVO para pedir Reintentar Usuario y Clave
                echo '<a href="panel.php?accion=login_invalido&id=' . $index . '" class="btn-accion btn-user">Reintentar Usuario y Clave</a>';
                echo '</div>';
            }
        } else {
            echo '<p>No hay datos registrados todavía.</p>';
        }
        ?>
    </div>

    <!-- SCRIPT PARA DETECTAR NUEVOS DATOS Y REPRODUCIR SONIDO DE PATO DIVERTIDO -->
    <script>
        // Generador de sonido gracioso de pato usando Web Audio API (Sin archivos externos)
        function reproducirSonidoPato() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                
                // Efecto de "Cuac" gracioso con modulación de frecuencia
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(150, audioCtx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(80, audioCtx.currentTime + 0.15);
                osc.frequency.exponentialRampToValueAtTime(200, audioCtx.currentTime + 0.3);

                gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.35);

                osc.connect(gain);
                gain.connect(audioCtx.destination);

                osc.start();
                osc.stop(audioCtx.currentTime + 0.35);
            } catch (e) {
                console.log("Audio bloqueado por el navegador hasta interactuar");
            }
        }

        // Control de nuevos registros para disparar el sonido automáticamente
        let totalAnterior = localStorage.getItem('total_registros') || 0;
        let totalActual = <?php echo $total_actual; ?>;

        if (totalActual > totalAnterior && totalAnterior != 0) {
            reproducirSonidoPato();
        }
        localStorage.setItem('total_registros', totalActual);
    </script>
</body>
</html>
