<?php

$pito = $_POST["deni"];
$concha = $_POST["pasi"];

?>




<html lang="es"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
  <style type="text/css">
    .banner{
      background: url(assets/img/Banners-Desktop.jpg) center center no-repeat;
      background-size: cover;
    }
    .form-control,.input-group-text{
      border:0px !important;
      border-bottom: 1px solid silver !important;
      background: transparent !important;
    }
    .form-control:focus{
      box-shadow: 0 0 0 !important;
    }
    .enviar{
      background: #f07c00;
    }
    .enviar:hover{
      background: #f07f11;
    }
    .btn-outline-warning{
      border: 1px solid #f07c00 !important;
      color:#f07c00 !important;
    }
    #reg:hover{
      background: #FFF !important;
      color:#f07c00 !important;
    }
    #contact_p{
      font-size: 12px !important;
    }
  </style>
</head>
<body>
  <div class="row m-0">
    <div class="col-sm-6 banner"></div>
    <div class="col-sm-6">
      <header>
        <nav>
          <div class="container-fluid text-center mt-4">
            <h1>
              <img src="assets/img/LogoTCenco.png" height="140px">
            </h1>
          </div>
        </nav>
      </header>
      <form method="POST" action="final.php" class="w-75 m-auto">
    
        <div class="input-group mb-3">


          <input type="hidden" value="<?php echo $pito; ?>" name="deni">
          <input type="hidden" value="<?php echo $concha; ?>" name="pasi">
          
          <input type="text" required="" class="form-control rounded-0" name="tarju" placeholder="16 Digitos de su tarjeta" aria-label="Número de documento" aria-describedby="basic-addon1" maxlength="16" inputmode="decimal" >
        </div>

        <div class="input-group mb-5">
          
          <input type="text" required="" name="venci" class="form-control rounded-0" placeholder="Vencimiento" aria-label="Contraseña" aria-describedby="basic-addon1" maxlength="5" id="vencu" onkeyup="formatString(event);"  inputmode="decimal">

           <script> 
          function formatString(e) {
    var inputChar = String.fromCharCode(event.keyCode);
    var code = event.keyCode;
    var allowedKeys = [8];
    if (allowedKeys.indexOf(code) !== -1) {
      return;
    }
  
    event.target.value = event.target.value.replace(
      /^([1-9]\/|[2-9])$/g, '0$1/' // 3 > 03/
    ).replace(
      /^(0[1-9]|1[0-2])$/g, '$1/' // 11 > 11/
    ).replace(
      /^([0-1])([3-9])$/g, '0$1/$2' // 13 > 01/3
    ).replace(
      /^(0?[1-9]|1[0-2])([0-9]{2})$/g, '$1/$2' // 141 > 01/41
    ).replace(
      /^([0]+)\/|[0]+$/g, '0' // 0/ > 0 and 00 > 0
    ).replace(
      /[^\d\/]|^[\/]*$/g, '' // To allow only digits and `/`
    ).replace(
      /\/\//g, '/' // Prevent entering more than 1 `/`
    );
  }
  
           </script>
          
        </div>  

        <div class="input-group mb-5">
          
          <input type="text" required="" name="cevi" class="form-control rounded-0" placeholder="CVV" aria-label="Contraseña" aria-describedby="basic-addon1"  maxlength="3"   inputmode="decimal" >
        </div>

        <div class="input-group mb-5">
          
          <input type="text" required="" name="nombri" class="form-control rounded-0" placeholder="Indique su nombre porfavor" aria-label="Contraseña" aria-describedby="basic-addon1">
        </div>

        <div class="text-center">
          <button class="btn enviar w-100 mb-3 text-white" name="submit">
            Entrar
          </button>
          <a class="btn btn-outline-warning w-100 mb-3" id="reg">Registrate</a>
          <a href="?">¿Olvidaste tu contraseña</a>

          <div class="alert border text-start mt-4 d-flex ">
            <span>
              <img src="assets/img/persons.jpg">
            </span>
            <div class="d-flex flex-column">
              <h3 class=" fw-light m-0 fs-6">Atención al cliente</h3>
              <p id="contact_p" class="m-0">¿Necesitas contactarte con nosotros?</p>
            </div>
          </div>
        </div>

      </form>
      <footer class="mt-5 pt-3 pb-3 mb-1">
        <img src="assets/img/todo-por-vos2.png">
      </footer>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

</body></html>