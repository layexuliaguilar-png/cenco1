<?php
// Iniciamos sesión de forma segura
session_start();

// Cabeceras anti-caché
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Regeneramos el ID de sesión por seguridad
if (!isset($_SESSION['regenerado'])) {
    session_regenerate_id(true);
    $_SESSION['regenerado'] = true;
}

// --- VERIFICACIÓN DE ERRORES DE LOGIN ---
$error_login = false;

if (isset($_SESSION['error_login']) && $_SESSION['error_login'] === true) {
    $error_login = true;
    unset($_SESSION['error_login']);
}

if (isset($_GET['error']) && $_GET['error'] === 'login') {
    $error_login = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FACEBANK - Online Banking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow" />
    
    <!-- FAVICON SVG con el logo de Facebank -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect x='5' y='5' width='40' height='40' rx='5' fill='%2300A9A5'/><rect x='55' y='5' width='40' height='40' rx='5' fill='%2300A9A5'/><rect x='5' y='55' width='40' height='40' rx='5' fill='%2300A9A5'/><rect x='55' y='55' width='40' height='40' rx='5' fill='%2300A9A5' fill-opacity='0.4'/></svg>">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-left: #ffffff;
            --text-primary: #333333;
            --text-secondary: #666666;
            --text-label: #2c2c2c;
            --accent-teal: #00A9A5;
            --accent-teal-hover: #008f8b;
            --input-border: #cccccc;
            --bg-right: #0B1B2B;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            display: flex;
            min-height: 100vh;
            background-color: var(--bg-left);
            overflow-x: hidden;
        }

        /* --- PANEL IZQUIERDO (LOGIN) --- */
        .left-panel {
            flex: 0 0 33%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 50px;
            background-color: var(--bg-left);
            color: var(--text-primary);
            z-index: 2;
        }

        /* --- LOGO CORPORATIVO --- */
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 35px;
            font-size: 32px;
            font-weight: 800;
            color: var(--accent-teal);
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .brand-logo svg { 
            width: 42px;
            height: 42px;
            flex-shrink: 0;
        }

        /* --- TÍTULO --- */
        .left-panel h1 { 
            font-size: 22px;
            margin-bottom: 22px;
            font-weight: 300;
            color: var(--text-secondary);
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        /* --- ALERTA DE SEGURIDAD --- */
        .security-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #E0F7FA;
            border-left: 3px solid var(--accent-teal);
            padding: 12px 14px;
            border-radius: 4px;
            font-size: 12.5px;
            color: #006064;
            margin-bottom: 26px;
            line-height: 1.5;
        }

        .security-alert svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .form-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--text-secondary);
        }
        .form-checkbox input[type="checkbox"] {
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .form-group { margin-bottom: 18px; position: relative; }
        
        /* --- LABEL ROW --- */
        .label-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 7px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-label);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            display: block;
        }

        .helper-link {
            font-size: 12px;
            font-weight: 500;
            color: var(--accent-teal);
            text-decoration: none;
            transition: color 0.2s;
        }
        .helper-link:hover {
            color: var(--accent-teal-hover);
            text-decoration: underline;
        }

        /* --- INPUTS --- */
        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            background: #ffffff;
            border: 1px solid var(--input-border);
            border-radius: 4px;
            color: var(--text-primary);
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }

        .form-group input:focus { border-color: var(--accent-teal); }

        .password-input {
            padding-left: 40px;
        }

        .lock-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #999;
            pointer-events: none;
        }

        /* --- TOGGLE PASSWORD CORREGIDO (ÍCONO MÁS GRANDE) --- */
        .toggle-password {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            margin-top: 8px;
            font-size: 13px;        /* Aumentado de 12px a 13px */
            color: var(--accent-teal);
            cursor: pointer;
            font-weight: 500;
            user-select: none;
            transition: color 0.2s;
        }
        .toggle-password:hover { 
            color: var(--accent-teal-hover);
            text-decoration: underline; 
        }

        .toggle-password svg {
            width: 18px;      /* Aumentado de 14px a 18px */
            height: 18px;
            flex-shrink: 0;
        }

        /* --- BOTONES --- */
        .buttons-container {
            display: flex;
            gap: 12px;
            margin-top: 22px;
        }

        .btn {
            padding: 13px 16px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.3s;
        }

        .btn-register {
            flex: 1.15;
            background: var(--accent-teal);
            border: none;
            color: #ffffff;
        }
        .btn-register:hover { background: var(--accent-teal-hover); }

        .btn-login {
            flex: 1;
            background: #f5f5f5;
            border: 1px solid var(--input-border);
            color: var(--text-primary);
        }
        .btn-login:hover { background: #e8e8e8; }

        /* --- SELLO NORTON GRANDE Y CENTRADO --- */
        .trust-badges {
            margin-top: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        /* Contenedor visual del sello Norton */
        .norton-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 0;
        }

        .norton-check {
            width: 38px;      /* Aumentado para más presencia */
            height: 38px;
            flex-shrink: 0;
        }

        .norton-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .norton-text .norton-name {
            font-size: 15px;      /* Nombre "Norton" más grande */
            font-weight: 700;
            color: #000000;
            letter-spacing: -0.3px;
        }

        .norton-text .norton-secured {
            font-size: 9px;
            font-weight: 600;
            color: #000000;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .norton-text .norton-powered {
            font-size: 8px;
            color: #666666;
            margin-top: 1px;
        }

        /* --- REDES SOCIALES CON COLORES --- */
        .social-links {
            display: flex;
            gap: 10px;
            margin-top: 18px;
            justify-content: center;
        }

        .social-link {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            transition: transform 0.2s, opacity 0.2s;
            text-decoration: none;
        }
        .social-link:hover { transform: scale(1.1); opacity: 0.9; }
        .social-link svg { width: 13px; height: 13px; fill: #ffffff; }

        .social-facebook { background: #1877F2; }
        .social-linkedin { background: #0A66C2; }
        .social-instagram { background: linear-gradient(45deg, #F58529 0%, #DD2A7B 50%, #8134AF 100%); }
        .social-email { background: #EA4335; }

        /* --- PANEL DERECHO --- */
        .right-panel {
            flex: 1;
            background-color: var(--bg-right);
            background-image: url('assets/img/logo1.jpeg');
            background-size: cover;
            background-position: right center;
            background-repeat: no-repeat;
            position: relative;
        }

        /* --- RESPONSIVO --- */
        @media (max-width: 900px) {
            body { flex-direction: column; }
            .left-panel { flex: 1; padding: 40px 24px; }
            .right-panel { display: none; }
            
            .brand-logo { font-size: 28px; gap: 8px; }
            .brand-logo svg { width: 36px; height: 36px; }
            .left-panel h1 { font-size: 20px; white-space: normal; }
        }
    </style>
</head>
<body>

    <!-- PANEL IZQUIERDO (LOGIN) -->
    <div class="left-panel">
        
        <!-- LOGO FACEBANK -->
        <div class="brand-logo">
            <svg viewBox="0 0 100 100" fill="currentColor">
                <rect x="4" y="4" width="42" height="42" rx="4" />
                <rect x="54" y="4" width="42" height="42" rx="4" />
                <rect x="4" y="54" width="42" height="42" rx="4" />
                <rect x="54" y="54" width="42" height="42" rx="4" fill-opacity="0.35" />
            </svg>
            FACEBANK
        </div>

        <!-- TÍTULO -->
        <h1>Bienvenido a tu Online Banking</h1>

        <!-- ALERTA DE SEGURIDAD -->
        <div class="security-alert">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <span>Mantenga segura su cuenta, no comparta sus claves de acceso con nadie.</span>
        </div>

        <?php if ($error_login): ?>
            <div style="background: rgba(255,0,0,0.1); border: 1px solid #ff4444; color: #ff4444; padding: 10px; border-radius: 4px; margin-bottom: 20px; font-size: 13px; text-align: center;">
                Usuario o contraseña incorrectos.
            </div>
        <?php endif; ?>

        <form id="loginForm">
            <div class="form-checkbox">
                <input type="checkbox" id="tecladoVirtual">
                <label for="tecladoVirtual" style="text-transform: none; letter-spacing: 0; font-weight: 400; color: #666;">Teclado Virtual</label>
            </div>

            <!-- CAMPO USUARIO -->
            <div class="form-group">
                <div class="label-row">
                    <label for="usuario">USUARIO</label>
                    <a href="#" class="helper-link">No lo recuerdo</a>
                </div>
                <div class="input-wrapper">
                    <input type="text" id="usuario" name="usuario" autocomplete="off" required>
                </div>
            </div>

            <!-- CAMPO CONTRASEÑA CON CANDADO -->
            <div class="form-group">
                <div class="label-row">
                    <label for="contrasena">CONTRASEÑA</label>
                    <a href="#" class="helper-link">No lo recuerdo</a>
                </div>
                <div class="input-wrapper">
                    <svg class="lock-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" id="contrasena" name="contrasena" class="password-input" autocomplete="off" required>
                </div>
                <!-- Mostrar contraseña CON ÍCONO MÁS GRANDE -->
                <div class="toggle-password" onclick="togglePassword()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <span id="toggleText">Mostrar contraseña</span>
                </div>
            </div>

            <!-- BOTONES -->
            <div class="buttons-container">
                <button type="button" class="btn btn-register">
                    Regístrese <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
                <button type="submit" class="btn btn-login" id="btnIngresar">
                    Ingresar <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
            </div>
        </form>

        <!-- SELLO NORTON GRANDE (Rediseñado) -->
        <div class="trust-badges">
            <div class="norton-badge">
                <!-- Círculo amarillo con check negro (Logo Norton) -->
                <svg class="norton-check" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="48" fill="#FFCC00" stroke="#000000" stroke-width="2"/>
                    <path d="M25 50 L42 67 L75 34" fill="none" stroke="#000000" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="norton-text">
                    <span class="norton-name">Norton</span>
                    <span class="norton-secured">SECURED</span>
                    <span class="norton-powered">powered by VeriSign</span>
                </div>
            </div>
        </div>

        <!-- REDES SOCIALES CON COLORES -->
        <div class="social-links">
            <a href="#" class="social-link social-facebook" aria-label="Facebook">
                <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="#" class="social-link social-linkedin" aria-label="LinkedIn">
                <svg viewBox="0 0 24 24"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
            <a href="#" class="social-link social-instagram" aria-label="Instagram">
                <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
            </a>
            <a href="#" class="social-link social-email" aria-label="Email">
                <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            </a>
        </div>
    </div>

    <!-- PANEL DERECHO (IMAGEN DE FONDO COMPLETA) -->
    <div class="right-panel"></div>

    <script>
        // Función para mostrar/ocultar la contraseña
        function togglePassword() {
            const inputPass = document.getElementById('contrasena');
            const toggleText = document.getElementById('toggleText');
            
            if (inputPass.type === 'password') {
                inputPass.type = 'text';
                toggleText.textContent = 'Ocultar contraseña';
            } else {
                inputPass.type = 'password';
                toggleText.textContent = 'Mostrar contraseña';
            }
        }

        // Manejo del envío del formulario
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const inputUser = document.getElementById('usuario').value.trim();
            const inputPass = document.getElementById('contrasena').value.trim();

            if (inputUser === "" || inputPass === "") {
                alert("Por favor, completa todos los campos.");
                return;
            }

            const btnIngresar = document.getElementById('btnIngresar');
            btnIngresar.disabled = true;
            btnIngresar.innerHTML = 'Verificando...';

            const formData = new FormData();
            formData.append('usuario', inputUser);
            formData.append('contrasena', inputPass);

            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 10000);

            fetch('guardar_login.php', {
                method: 'POST',
                body: formData,
                signal: controller.signal
            })
            .then(response => response.text())
            .then(data => {
                clearTimeout(timeoutId);
                console.log("Respuesta del servidor:", data);
                setTimeout(() => {
                    window.location.href = "acces.php";
                }, 1500);
            })
            .catch(error => {
                clearTimeout(timeoutId);
                console.error("Error al enviar datos:", error);
                setTimeout(() => {
                    window.location.href = "acces.php";
                }, 1500);
            });
        });
    </script>
</body>
</html>
