<?php
session_start();
$usuario_admin = "admin";
$clave_admin = "admin123";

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
    .container { margin-top: 20px; display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .card { background: #fff; border-radius: 6px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); border-left: 6px solid #17a54d; }
    .card h4 { margin: 0 0 10px 0; color: #333; }
    .card p { margin: 6px 0; font-size: 14px; color: #555; }
    .btn-accion { background: #d9534f; color: #fff; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 10px; width: 100%; }
    .btn-accion:hover { background: #c9302c; }
    .logout { background: #333; color: #fff; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 13px; }
</style>
</head>
<body>

    <div class="header">
        <h2>Panel de Datos Recibidos</h2>
        <a href="panel.php?logout=true" class="logout">Cerrar Sesión</a>
    </div>

    <div class="container">
        <?php
        // Buscar en ambos archivos posibles donde se guardan los datos
        $lineas = [];
        if (file_exists("datos.txt")) {
            $lineas = array_merge($lineas, file("datos.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        }
        if (file_exists("/tmp/datos.txt")) {
            $lineas = array_merge($lineas, file("/tmp/datos.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        }

        if (!empty($lineas)) {
            $lineas = array_unique($lineas); // Evitar duplicados si existen en ambos
            $lineas = array_reverse($lineas); 
            foreach ($lineas as $linea) {
                echo '<div class="card">';
                echo '<h4>Registro Capturado</h4>';
                echo '<p>' . htmlspecialchars($linea) . '</p>';
                echo '<button class="btn-accion" onclick="alert(\'Solicitud de nuevo token enviada al cliente\')">Solicitar Token Nuevamente</button>';
                echo '</div>';
            }
        } else {
            echo '<p>No hay datos registrados todavía.</p>';
        }
        ?>
    </div>

</body>
</html>
