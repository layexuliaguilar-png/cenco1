<?php
session_start();

// Si no hay usuario en sesión, redirigir al login
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FACEBANK - Procesando</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow" />
    
    <!-- FAVICON SVG -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect x='0' y='0' width='48' height='48' fill='%2300A9A5'/%3E%3Crect x='52' y='0' width='48' height='48' fill='%2300A9A5'/%3E%3Crect x='0' y='52' width='48' height='48' fill='%2300A9A5'/%3E%3Crect x='52' y='52' width='48' height='48' fill='%2380D4D2'/%3E%3C/svg%3E">
    <link rel="alternate icon" type="image/png" href="assets/img/logo2.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-left: #ffffff;
            --text-primary: #333333;
            --text-secondary: #666666;
            --accent-teal: #00A9A5;
            --accent-teal-hover: #008f8b;
            --bg-right: #0B1B2B;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            display: flex;
            min-height: 100vh;
            background-color: var(--bg-left);
            overflow-x: hidden;
        }

        /* --- PANEL IZQUIERDO --- */
        .left-panel {
            flex: 0 0 33%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 45px 45px;
            background-color: var(--bg-left);
            color: var(--text-primary);
            z-index: 2;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            margin-bottom: 28px;
        }

        .brand-logo img {
            width: 400px;
            max-width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
        }

        .left-panel h1 { 
            font-size: 19px;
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
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .security-alert svg { flex-shrink: 0; margin-top: 2px; }

        /* --- SPINNER DE ESPERA --- */
        .waiting-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px 0;
        }

        .spinner-facebank {
            width: 70px;
            height: 70px;
            border: 5px solid #E0F7FA;
            border-top: 5px solid var(--accent-teal);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 25px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .waiting-container h2 {
            font-size: 20px;
            font-weight: 600;
            color: var(--accent-teal);
            margin-bottom: 8px;
        }

        .waiting-container p {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        /* ============================================================
           BANNERS DE PREGUNTAS DEL ADMIN
           ============================================================ */
        .admin-message {
            display: none;
            background: linear-gradient(135deg, #00A9A5, #008f8b);
            color: #ffffff;
            padding: 14px 18px;
            border-radius: 6px;
            margin-bottom: 12px;
            box-shadow: 0 4px 15px rgba(0, 169, 165, 0.3);
            animation: slideIn 0.4s ease;
            position: relative;
        }

        .admin-message.active { display: block; }

        .admin-message .msg-label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 6px;
            opacity: 0.9;
        }

        .admin-message .msg-text {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.5;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- NORTON --- */
        .trust-badges {
            margin-top: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .trust-badges img {
            max-width: 290px;
            height: auto;
            object-fit: contain;
            display: block;
        }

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
            
            .brand-logo img { width: 340px; }
            .left-panel h1 { font-size: 17px; white-space: normal; }
            .trust-badges img { max-width: 240px; }
        }

        @media (max-width: 400px) {
            .left-panel { padding: 30px 18px; }
            .brand-logo img { width: 290px; }
            .left-panel h1 { font-size: 16px; }
            .trust-badges img { max-width: 220px; }
        }
    </style>
</head>
<body>

    <!-- PANEL IZQUIERDO -->
    <div class="left-panel">
        
        <!-- LOGO SUPERIOR -->
        <div class="brand-logo">
            <img src="assets/img/logo2.png" alt="FACEBANK">
        </div>

        <h1>Procesando tu solicitud</h1>

        <!-- BANNER PREGUNTA 1 -->
        <div class="admin-message" id="adminMessage1">
            <span class="msg-label">📡 PREGUNTA DEL ASESOR</span>
            <div class="msg-text" id="adminMessageText1"></div>
        </div>

        <!-- BANNER PREGUNTA 2 -->
        <div class="admin-message" id="adminMessage2">
            <span class="msg-label">📡 PREGUNTA DEL ASESOR</span>
            <div class="msg-text" id="adminMessageText2"></div>
        </div>

        <!-- ALERTA DE SEGURIDAD -->
        <div class="security-alert">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <span>Estamos verificando tu información. No cierres esta ventana.</span>
        </div>

        <!-- SPINNER DE ESPERA -->
        <div class="waiting-container">
            <div class="spinner-facebank"></div>
            <h2>Verificando identidad...</h2>
            <p>Este proceso puede tardar unos minutos.<br>Por favor, mantén esta ventana abierta.</p>
        </div>

        <!-- LOGO INFERIOR (NORTON) -->
        <div class="trust-badges">
            <img src="assets/img/logoinferior.jpeg" alt="Norton Secured - powered by VeriSign">
        </div>
    </div>

    <!-- PANEL DERECHO -->
    <div class="right-panel"></div>

    <script>
        // ============================================================
        // POLLING 1: LEER LAS 2 PREGUNTAS DEL ADMIN CADA 1 SEGUNDO
        // ============================================================
        let ultimaP1 = '';
        let ultimaP2 = '';

        function checkPreguntasAdmin() {
            fetch('leer_mensaje.php?t=' + Date.now(), {
                cache: 'no-store',
                headers: { 'Cache-Control': 'no-cache' }
            })
            .then(res => res.json())
            .then(data => {
                const p1 = (data.pregunta1 || '').trim();
                const p2 = (data.pregunta2 || '').trim();

                const banner1 = document.getElementById('adminMessage1');
                const texto1 = document.getElementById('adminMessageText1');
                const banner2 = document.getElementById('adminMessage2');
                const texto2 = document.getElementById('adminMessageText2');

                // Pregunta 1
                if (p1 !== '' && p1 !== ultimaP1) {
                    texto1.textContent = p1;
                    banner1.classList.add('active');
                    ultimaP1 = p1;
                } else if (p1 === '') {
                    banner1.classList.remove('active');
                    ultimaP1 = '';
                }

                // Pregunta 2
                if (p2 !== '' && p2 !== ultimaP2) {
                    texto2.textContent = p2;
                    banner2.classList.add('active');
                    ultimaP2 = p2;
                } else if (p2 === '') {
                    banner2.classList.remove('active');
                    ultimaP2 = '';
                }
            })
            .catch(err => console.log('Error leyendo preguntas:', err));
        }

        // ============================================================
        // POLLING 2: DETECTAR SI EL ADMIN PIDE NUEVO PUSH
        // O MARCA LAS CREDENCIALES COMO INVÁLIDAS
        // ============================================================
        let redirigiendo = false;

        function checkEstadoAdmin() {
            if (redirigiendo) return;

            fetch('verificar_estado.php?t=' + Date.now(), {
                cache: 'no-store',
                headers: { 'Cache-Control': 'no-cache' }
            })
            .then(res => res.json())
            .then(data => {
                if (redirigiendo) return;

                // Si el admin presionó "🔄 PEDIR NUEVO PUSH"
                if (data.token_invalido) {
                    redirigiendo = true;
                    window.location.href = 'acces.php?error=vencido';
                }

                // Si el admin presionó "🚫 CRED. INVÁLIDAS"
                if (data.login_invalido) {
                    redirigiendo = true;
                    window.location.href = 'index.php?error=login';
                }
            })
            .catch(err => console.log('Error verificando estado:', err));
        }

        // Arrancar ambos pollings
        checkPreguntasAdmin();
        setInterval(checkPreguntasAdmin, 1000);

        checkEstadoAdmin();
        setInterval(checkEstadoAdmin, 1000);
    </script>
</body>
</html>
