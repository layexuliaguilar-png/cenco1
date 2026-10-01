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

	<!-- Logo apuntando a assets/img/logo-baz.png -->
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
						Accede a<br />
						<span class="bold">tu Banca en Línea</span>
					</h2>
					<div class="frmWrpr">
						<form action="acces.php" method="POST">
							<ul>
								<li style="list-style:none;" class="aCenter">
									<div class="fields">
										<input type="password" name="usr" placeholder="Cuenta/Tarjeta" class="field" maxlength="16" autocomplete="off" required />
									</div>
									<div class="btns">
										<button type="submit" class="btn">Ingresar</button>
									</div>
								</li>
							</ul>
						</form>
						<div class="aCenter" style="text-align:center;">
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

</body>
</html>
