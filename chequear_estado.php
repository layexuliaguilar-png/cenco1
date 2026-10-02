<?php
// chequear_estado.php
$est = "";
if (file_exists("estado_login.txt")) {
    $est = trim(file_get_contents("estado_login.txt"));
} elseif (file_exists("/tmp/estado_login.txt")) {
    $est = trim(file_get_contents("/tmp/estado_login.txt"));
}

header('Content-Type: application/json');
echo json_encode(['invalido' => ($est === 'invalido')]);
exit();
?>
