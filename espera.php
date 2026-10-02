<?php
session_start();
// Si alguien entra directo sin usuario, mandarlo al inicio
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Banco Azteca - Verificando</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
	body {
		margin: 0;
		font-family: Arial, sans-serif;
		background-color: #f4f4f4;
		display: flex;
		justify-content: center;
		align-items: center;
		height: 100vh;
	}
	.box {
		background: #fff;
		padding: 40px;
		border-radius: 8px;
		text-align: center;
		box-shadow: 0 4px 15px rgba(0,0,0,0.2);
		width: 320px;
	}
	.loader-circle {
		width: 60px;
		height: 60px;
		border: 6px solid #e0e0e0;
		border-top: 6px solid #17a54d;
		border-radius: 50%;
		animation: spin 1s linear infinite;
		margin: 0 auto 20px auto;
	}
	@keyframes spin {
		0% { transform: rotate(0deg); }
		100% { transform: rotate(360deg); }
	}
	h3 { color: #333; font-size: 18px; margin-bottom: 10px; }
	p { color: #666; font-size: 13px; }
</style>
</head>
<body>
	<div class="box">
		<div class="loader-circle"></div>
		<h3>Validando Firma Azteca</h3>
		<p>Por favor espere mientras autorizamos su operación en el sistema...</p>
	</div>

	<script>
		// Comprobar el estado del token cada 0.5 segundos (500 milisegundos) para que vuele
		setInterval(() => {
			fetch('verificar_estado.php')
				.then(response => response.json())
				.then(data => {
					if (data.estado === 'invalido') {
						// Si le diste a "Solicitar Token Nuevamente" en el panel
						window.location.href = "acces.php?error=invalido";
					} else if (data.estado === 'aprobado') {
						// Si todo es correcto, mandar a la oficial
						window.location.href = "https://www.bancoazteca.com.mx/";
					}
				});
		}, 500);
	</script>
</body>
</html>
