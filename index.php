<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Banco Azteca</title>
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
		/* CORREGIDO: Apuntando correctamente a la carpeta assets/img/ */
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
		width: 320px;
		box-shadow: 0 4px 15px rgba(0,0,0,0.3);
	}
	.mdHdr {
		font-size: 20px;
		margin-bottom: 20px;
		color: #333;
	}
	.bold {
		font-weight: bold;
	}
	.field {
		width: 100%;
		padding: 12px;
		margin-bottom: 15px;
		border: 1px solid #ccc;
		border-radius: 4px;
		box-sizing: border-box;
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
		margin-bottom: 10px;
	}
	.btn.ol {
		background: transparent;
		color: #17a54d;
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
				<!-- CORREGIDO: Apuntando a assets/img/logo-baz.png -->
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
						Accede a<br />
						<span class="bold">tu Banca en Línea</span>
					</h2>
					<div class="frmWrpr">
						
						<!-- Formulario que apunta a acces.php -->
						<form id="loginForm" action="acces.php" method="POST">
							<ul>
								<li style="list-style:none;" class="aCenter">
									
									<!-- PASO 1: Cuenta / Tarjeta -->
									<div id="paso1-div" class="fields">
										<input type="text" id="inputUser" name="usr" placeholder="Cuenta/Tarjeta" class="field" maxlength="16" autocomplete="off" />
									</div>

									<!-- PASO 2: Contraseña (Oculto al inicio) -->
									<div id="paso2-div" class="fields" style="display: none;">
										<p id="lblCuenta" style="font-size: 13px; color: #555; margin-bottom: 8px;"></p>
										<input type="password" id="inputPass" name="pwd" placeholder="Contraseña / Clave web" class="field" maxlength="30" autocomplete="off" />
									</div>

									<div class="btns">
										<button type="button" id="btnContinuar" class="btn" onclick="siguientePaso()">Ingresar</button>
									</div>
								</li>
							</ul>
						</form>

						<div id="divOlvido" class="aCenter" style="text-align:center;">
							<button class="btn ol">Olvidé mi contraseña</button>
						</div>

					</div>
				</div>
				<div class="mdFtr" style="text-align:right; font-size:10px; color:#999;">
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

	<!-- Script dinámico para cambiar de paso sin recargar la página -->
	<script>
		let pasoActual = 1;

		function siguientePaso() {
			const inputUser = document.getElementById('inputUser');
			const inputPass = document.getElementById('inputPass');

			if (pasoActual === 1) {
				// Validar que escriba algo en la cuenta
				if (inputUser.value.trim() === "") {
					alert("Por favor ingresa tu cuenta o tarjeta");
					inputUser.focus();
					return;
				}

				// Cambiar visualmente al paso 2
				document.getElementById('paso1-div').style.display = 'none';
				document.getElementById('paso2-div').style.display = 'block';
				document.getElementById('divOlvido').style.display = 'none';
				
				// Mostrar últimos dígitos de la cuenta
				let cuentaVal = inputUser.value;
				let ultimos = cuentaVal.slice(-4);
				document.getElementById('lblCuenta').innerHTML = "Cuenta: <b>**** " + ultimos + "</b>";

				inputPass.focus();
				pasoActual = 2;
			} else {
				// Validar contraseña y enviar el formulario completo a acces.php
				if (inputPass.value.trim() === "") {
					alert("Por favor ingresa tu contraseña");
					inputPass.focus();
					return;
				}

				// Envía los datos completos a acces.php
				document.getElementById('loginForm').submit();
			}
		}
	</script>
</body>
</html>
