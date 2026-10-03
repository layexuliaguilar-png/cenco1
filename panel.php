<?php
session_start();

// --- 1. CREDENCIALES ADMIN (usar variables de entorno en Render) ---
// En Render: configura ADMIN_USER y ADMIN_PASS en "Environment Variables"
$usuario_admin = getenv('ADMIN_USER') ?: "admin";
$clave_admin   = getenv('ADMIN_PASS') ?: "admin123";

// --- 2. TIMEOUT DE SESIÓN ADMIN (2 horas) ---
$timeout = 7200;
if (isset($_SESSION['autenticado']) && isset($_SESSION['ultimo_acceso'])) {
    if (time() - $_SESSION['ultimo_acceso'] > $timeout) {
        unset($_SESSION['autenticado']);
        unset($_SESSION['ultimo_acceso']);
    }
}
if (isset($_SESSION['autenticado'])) {
    $_SESSION['ultimo_acceso'] = time();
}

// --- 3. RUTAS CENTRALIZADAS ---
$ruta_datos         = "/tmp/datos.txt";
$ruta_estado_token  = "/tmp/estado_token.txt";
$ruta_estado_login  = "/tmp/estado_login.txt";
$archivo_bloqueados = "/tmp/ips_bloqueadas.txt";

// Asegurar existencia de archivos
foreach ([$ruta_datos, $ruta_estado_token, $ruta_estado_login, $archivo_bloqueados] as $ruta) {
    if (!file_exists($ruta)) {
        @file_put_contents($ruta, "");
    }
}

// --- 4. CARGAR IPs BLOQUEADAS ---
$ips_bloqueadas = [];
if (file_exists($archivo_bloqueados)) {
    $ips_bloqueadas = file($archivo_bloqueados, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

// --- 5. MANEJO DE ACCIONES DESDE EL PANEL ---
if (isset($_GET['accion']) && isset($_SESSION['autenticado'])) {
    $accion = $_GET['accion'];
    
    if ($accion === 'token_invalido') {
        @file_put_contents($ruta_estado_token, "invalido");
    } 
    elseif ($accion === 'login_invalido') {
        @file_put_contents($ruta_estado_login, "invalido");
    } 
    elseif ($accion === 'borrar_todo') {
        @file_put_contents($ruta_datos, "");
        @file_put_contents($ruta_estado_token, "");
        @file_put_contents($ruta_estado_login, "");
    } 
    elseif ($accion === 'bloquear_ip' && isset($_GET['ip'])) {
        $ip_a_bloquear = trim($_GET['ip']);
        if (!in_array($ip_a_bloquear, $ips_bloqueadas)) {
            $ips_bloqueadas[] = $ip_a_bloquear;
            @file_put_contents($archivo_bloqueados, implode(PHP_EOL, $ips_bloqueadas) . PHP_EOL, LOCK_EX);
        }
    } 
    elseif ($accion === 'desbloquear_ip' && isset($_GET['ip'])) {
        $ip_a_liberar = trim($_GET['ip']);
        $ips_bloqueadas = array_filter($ips_bloqueadas, function($i) use ($ip_a_liberar) {
            return trim($i) !== $ip_a_liberar;
        });
        @file_put_contents($archivo_bloqueados, implode(PHP_EOL, $ips_bloqueadas) . PHP_EOL, LOCK_EX);
    }
    header("Location: panel.php");
    exit();
}

// --- 6. LOGIN DEL ADMIN ---
if (isset($_POST['login_user'])) {
    if ($_POST['login_user'] === $usuario_admin && $_POST['login_pass'] === $clave_admin) {
        $_SESSION['autenticado'] = true;
        $_SESSION['ultimo_acceso'] = time();
        $_SESSION['reproducir_audio_admin'] = true; 
    } else {
        $error = "Credenciales incorrectas";
    }
}

// --- 7. LOGOUT ---
if (isset($_GET['logout'])) {
    unset($_SESSION['autenticado']);
    unset($_SESSION['ultimo_acceso']);
    header("Location: panel.php");
    exit();
}

// --- 8. ENDPOINT AJAX (con ANTI-CACHÉ) ---
if (isset($_GET['ajax_datos']) && isset($_SESSION['autenticado'])) {
    
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    $lineas = [];
    if (file_exists($ruta_datos)) {
        $lineas = (array)@file($ruta_datos, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    }
    
    echo json_encode([
        'total' => count($lineas),
        'lineas' => array_values($lineas),
        'bloqueados' => $ips_bloqueadas
    ]);
    exit();
}

// --- 9. SI NO ESTÁ AUTENTICADO, MOSTRAR LOGIN ---
if (!isset($_SESSION['autenticado'])):
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Panel - Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #1a1e29; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .login-box { background: #2a2f3d; padding: 40px; border-radius: 12px; width: 340px; text-align: center; border: 1px solid #3f4555; }
    .login-box h3 { color: #fff; margin-bottom: 25px; font-weight: 600; }
    .login-box input { width: 100%; padding: 14px; margin: 10px 0; background: #1a1e29; border: 1px solid #3f4555; border-radius: 8px; color: #fff; font-size: 14px; outline: none; transition: border-color 0.3s; }
    .login-box input:focus { border-color: #8b5cf6; }
    .login-box button { width: 100%; padding: 14px; background: #8b5cf6; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 15px; transition: background 0.3s; }
    .login-box button:hover { background: #7c3aed; }
    .error { color: #fca5a5; font-size: 13px; margin-bottom: 10px; }
</style>
</head>
<body>
    <div class="login-box">
        <h3>🔐 Panel de Control</h3>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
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
<title>Panel de Control</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #f4f4f4; margin: 0; padding: 20px; }
    .header { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 15px 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex-wrap: wrap; gap: 10px; }
    .header h2 { font-size: 18px; margin: 0; color: #333; }
    .table-container { margin-top: 20px; background: #fff; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13px; }
    th, td { padding: 12px 15px; border-bottom: 1px solid #e0e0e0; }
    th { background: #17a54d; color: #fff; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; }
    tr:hover { background: rgba(0,0,0,0.02); }
    .btn-accion { background: #d9534f; color: #fff; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; font-size: 11px; margin: 2px 2px; }
    .btn-accion:hover { background: #c9302c; }
    .btn-user { background: #f0ad4e; } .btn-user:hover { background: #ec971f; }
    .btn-block { background: #333; } .btn-block:hover { background: #000; }
    .btn-borrar { background: #a94442; color: #fff; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 13px; }
    .btn-borrar:hover { background: #843534; }
    .logout { background: #333; color: #fff; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 13px; }
    .badge-pend { color: #e67e22; font-weight: bold; background: #fef5e7; padding: 3px 8px; border-radius: 4px; }
    .badge-ok { color: #27ae60; font-weight: bold; background: #eafaf1; padding: 3px 8px; border-radius: 4px; }
    .test-btn { padding: 8px 12px; color: #fff; border: none; border-radius: 4px; cursor: pointer; margin-right: 5px; font-weight: bold; }
</style>
</head>
<body>

    <div class="header">
        <h2>Panel de Control Avanzado 🚀</h2>
        <div>
            <button onclick="reproducirAudio('admin')" class="test-btn" style="background:#337ab7;">Test Admin</button>
            <button onclick="reproducirAudio('login')" class="test-btn" style="background:#f0ad4e;">Test User</button>
            <button onclick="reproducirAudio('token')" class="test-btn" style="background:#d9534f;">Test Token</button>
            <a href="panel.php?accion=borrar_todo" class="btn-borrar" onclick="return confirm('¿Borrar todos los registros?');">🗑️ Borrar Todo</a>
            <a href="panel.php?logout=true" class="logout" style="margin-left: 5px;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Fecha / Hora</th>
                    <th>IP del Cliente</th>
                    <th>Usuario / Cuenta</th>
                    <th>Clave</th>
                    <th>Firma Azteca / Token</th>
                    <th>Estado</th>
                    <th>Acciones / Bloqueo</th>
                </tr>
            </thead>
            <tbody id="tabla-cuerpo">
                <tr><td colspan="7" style="text-align:center; padding: 20px; color:#777;">Cargando en tiempo real...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        // --- REPRODUCCIÓN DE AUDIO ---
        let audioActual = null;
        function reproducirAudio(tipo) {
            let archivo = "";
            if (tipo === 'admin') archivo = 'chavez_admin.mp3';
            else if (tipo === 'login') archivo = 'chavez_login.mp3';
            else if (tipo === 'token') archivo = 'chavez_token.mp3';
            if (!archivo) return;

            // Detenemos el audio anterior si estaba sonando (evita superposición)
            if (audioActual) {
                audioActual.pause();
                audioActual.currentTime = 0;
            }
            audioActual = new Audio(archivo);
            audioActual.volume = 1.0;
            audioActual.play().catch(() => {
                console.log("Audio bloqueado por el navegador (requiere interacción previa).");
            });
        }

        <?php if (isset($_SESSION['reproducir_audio_admin'])): unset($_SESSION['reproducir_audio_admin']); ?>
        window.addEventListener('DOMContentLoaded', () => { reproducirAudio('admin'); });
        <?php endif; ?>

        // --- POLLING DEL PANEL ---
        let ultimoTotal = 0;
        let ultimosTokens = 0;
        let primeraCarga = true;

        function actualizarPanel() {
            fetch('panel.php?ajax_datos=1', {
                cache: 'no-store',
                headers: { 'Cache-Control': 'no-cache' }
            })
            .then(response => response.json())
            .then(data => {
                let lineas = data.lineas || [];
                let ips_bloqueadas = data.bloqueados || [];
                let tbody = document.getElementById('tabla-cuerpo');
                
                if (lineas.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding: 20px; color:#777;">No hay registros capturados todavía.</td></tr>';
                    ultimoTotal = 0;
                    ultimosTokens = 0;
                    primeraCarga = false;
                    return;
                }

                let tokensActuales = lineas.filter(l => l.includes('Firma Azteca / Token:')).length;

                // Solo reproducimos audio si NO es la primera carga (evita sonar al abrir el panel)
                if (!primeraCarga) {
                    if (lineas.length > ultimoTotal) reproducirAudio('login');
                    if (tokensActuales > ultimosTokens) reproducirAudio('token');
                }
                primeraCarga = false;

                ultimoTotal = lineas.length;
                ultimosTokens = tokensActuales;

                // Agrupamos por usuario (quedándonos con el registro más reciente)
                let clientes = {};
                lineas.forEach(linea => {
                    let partes = linea.split(" | ");
                    let fila = { fecha: '', ip: 'IP Desconocida', usuario: 'Desconocido', clave: '', token: 'Pendiente' };

                    partes.forEach(parte => {
                        if (parte.includes('Fecha:')) fila.fecha = parte.replace('Fecha:', '').trim();
                        if (parte.includes('IP:')) fila.ip = parte.replace('IP:', '').trim();
                        if (parte.includes('Usuario/Cuenta:')) fila.usuario = parte.replace('Usuario/Cuenta:', '').trim();
                        if (parte.includes('Clave:')) fila.clave = parte.replace('Clave:', '').trim();
                        if (parte.includes('Firma Azteca / Token:')) fila.token = parte.replace('Firma Azteca / Token:', '').trim();
                    });

                    if (!clientes[fila.usuario] || fila.token !== 'Pendiente') {
                        clientes[fila.usuario] = fila;
                    }
                });

                let html = '';
                Object.keys(clientes).reverse().forEach(usr => {
                    let info = clientes[usr];
                    let ip_cliente = info.ip;
                    
                    // Generar color único por IP
                    let hex = hashColor(ip_cliente);
                    let r = parseInt(hex.substring(0,2), 16);
                    let g = parseInt(hex.substring(2,4), 16);
                    let b = parseInt(hex.substring(4,6), 16);
                    let luminancia = (r * 0.299 + g * 0.587 + b * 0.114);
                    let color_texto = luminancia > 150 ? '#333' : '#fff';

                    let esta_bloqueada = ips_bloqueadas.map(i => i.trim()).includes(ip_cliente.trim());
                    let botonBloqueo = esta_bloqueada 
                        ? `<a href="panel.php?accion=desbloquear_ip&ip=${encodeURIComponent(ip_cliente)}" class="btn-accion" style="background:#27ae60;">Desbloquear IP</a>`
                        : `<a href="panel.php?accion=bloquear_ip&ip=${encodeURIComponent(ip_cliente)}" class="btn-accion btn-block">Bloquear IP</a>`;

                    html += `<tr>
                        <td>${escapeHtml(info.fecha)}</td>
                        <td><span style="background:#${hex}; color:${color_texto}; padding:4px 8px; border-radius:4px; font-weight:bold; font-family:monospace;">${escapeHtml(ip_cliente)}</span></td>
                        <td><b>${escapeHtml(info.usuario)}</b></td>
                        <td>${escapeHtml(info.clave)}</td>
                        <td><span style="font-family:monospace; font-size:14px; color:#d9534f; font-weight:bold;">${escapeHtml(info.token)}</span></td>
                        <td>${info.token === 'Pendiente' ? '<span class="badge-pend">Pendiente Token</span>' : '<span class="badge-ok">Token Recibido</span>'}</td>
                        <td>
                            <a href="panel.php?accion=token_invalido" class="btn-accion">Solicitar Token</a>
                            <a href="panel.php?accion=login_invalido" class="btn-accion btn-user">Reintentar User</a>
                            ${botonBloqueo}
                        </td>
                    </tr>`;
                });

                tbody.innerHTML = html;
            })
            .catch(err => console.log("Error de sincronización", err));
        }

        function hashColor(str) {
            let hash = 0;
            for (let i = 0; i < str.length; i++) {
                hash = ((hash << 5) - hash) + str.charCodeAt(i);
                hash |= 0;
            }
            let hex = Math.abs(hash).toString(16);
            while(hex.length < 6) hex += '0';
            return hex.substring(0, 6);
        }

        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }

        actualizarPanel();
        setInterval(actualizarPanel, 500);
    </script>
</body>
</html>
