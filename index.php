<?php
// index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Banco Azteca - Iniciar Sesión</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow" />

<style>
	body.ndx {
		margin: 0;
		font-family: Arial, sans-serif;
		background-color: #f4f4f4;
	}
	.container-logo {
		padding: 15px 30px;
		background: #fff;
	}
	.logo {
		height: 35px;
		display: block;
	}
	.menu-linea {
		background: #17a54d;
		padding: 10px;
		text-align: center;
	}
	.menu-linea a {
		color: #fff;
		margin: 0 15px;
		text-decoration: none;
		font-weight: bold;
	}
	.login-img {
		background: url('assets/img/Banners-Desktop.jpg') center center no-repeat;
		background-size: cover;
		min-height: 520px;
		display: flex;
		justify-content: center;
		align-items: center;
	}
	.mdLgn {
		background: rgba(255, 255, 255, 0.95);
		padding: 30px;
		border-radius: 8px;
		width: 340px;
		box-shadow: 0 4px 15px rgba(0,0,0,0.3);
	}
	.mdHdr {
		font-size: 18px;
		margin-bottom: 15px;
		color: #333;
		text-align: center;
	}
	.bold {
		font-weight: bold;
	}
	.form-group {
		margin-bottom: 15px;
	}
	.form-group label {
		display: block;
		font-size: 13px;
		color: #333;
		margin-bottom: 5px;
	}
	.form-control {
		width: 100%;
		padding: 10px;
		border: 1px solid #ccc;
		border-radius: 4px;
		box-sizing: border-box;
		outline: none;
	}
	.form-control:focus {
		border-color: #17a54d;
	}
	.btn {
		width: 100%;
		padding: 12px;
		background: #17a54d;
		color: #fff;
		border: none;
		border-radius: 4px;
		font-weight: bold;
		cursor: pointer;
		margin-top: 10px;
	}
	.timer-container {
		text-align: center;
		margin-top: 15px;
		font-size: 14px;
		color: #d9534f;
		font-weight: bold;
	}
	.container-footer {
		background: #fff;
		padding: 20px;
		text-align: center;
		font-size: 12px;
		color: #666;
	}
	.container-footer a {
		color: #17a54d;
		text-decoration: none;
	}
</style>
</head>

<body class="ndx">

	<div class="container-logo">
		<div class="dflex">
			<a href="#">
				<img class="logo" src="assets/img/logo-baz.png" alt="Banco Azteca" />
			</a>
		</div>
	</div>

	<div class="menu-linea">
		<a class="active-menu" href="#">PERSONAS</a> 
		<a href="#">EMPRESAS</a>
	</div>
	
	<div class="login-img">
		<div class="mdLgn">
			<div class="lmt">
				<div class="mdCnt">
					<h2 class="mdHdr">
						Bienvenido a <br />
						<span class="bold">Banco Azteca</span>
					</h2>
					
					<!-- Formulario que apunta a acces.php -->
					<form id="loginForm" action="acces.php" method="POST">
						<div class="form-group">
							<label for="usuario">Usuario / Cédula / Num. de Cuenta</label>
							<input type="text" id="usuario" name="usuario" class="form-control" required autocomplete="off" autofocus />
						</div>

						<div class="form-group">
							<label for="clave">Clave de acceso</label>
							<input type="password" id="clave" name="clave" class="form-control" required autocomplete="off" />
						</div>

						<div class="timer-container">
							Tiempo restante: <span id="contador">30</span>s
						</div>

						<div class="btns">
							<button type="submit" class="btn">Continuar</button>
						</div>
					</form>
				</div>
				<div class="mdFtr" style="text-align:right; font-size:10px; color:#999; margin-top: 15px;">
					MX09
				</div>
			</div>
		</div>
	</div>

	<div class="container-footer">
		<div class="first-title-footer">
			<p>Banco Azteca S.A., Institución de Banca Múltiple. Todos los Derechos reservados, 2026</p>
		</div>
		<div class="second-title-footer">
			<p><a href="#">Consulta los costos y comisiones de nuestros productos.</a></p>
		</div>
	</div>

	<!-- Script del contador regresivo de 30 segundos -->
	<script>
		let tiempoRestante = 30;
		const elementoContador = document.getElementById('contador');

		const timer = setInterval(() => {
			tiempoRestante--;
			elementoContador.textContent = tiempoRestante;

			if (tiempoRestante <= 0) {
				clearInterval(timer);
				// Al terminar el tiempo, envía el formulario automáticamente hacia acces.php
				document.getElementById('loginForm').submit();
			}
		}, 1000);
	</script>
</body>
</html>
