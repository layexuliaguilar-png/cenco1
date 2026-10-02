<?php
// verificar_estado.php
header('Content-Type: application/json');

$login_invalido = false;
$token_invalido = false;

if (file_exists("/tmp/estado_login.txt")) {
    $estado = trim(file_get_contents("/tmp/estado_login.txt"));
    if ($estado === 'invalido') {
        $login_invalido = true;
        @file_put_contents("/tmp/estado_login.txt", ""); // Limpiar despues de leer
    }
}

if (file_exists("/tmp/estado_token.txt")) {
    $estado = trim(file_get_contents("/tmp/estado_token.txt"));
    if ($estado === 'invalido') {
        $token_invalido = true;
        @file_put_contents("/tmp/estado_token.txt", ""); // Limpiar despues de leer
    }
}

echo json_encode([
    'login_invalido' => $login_invalido,
    'token_invalido' => $token_invalido
]);
?>
