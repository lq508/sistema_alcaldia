<?php
require('directorio.php');

?>

<!DOCTYPE html>
   <html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <!--=============== REMIXICONS ===============-->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">
<link rel="stylesheet" type="text/css" href="http://localhost/sistema_alcaldia/assets/css/alert/alert_inicio.css">
      <!--=============== CSS ===============-->
      <link rel="stylesheet" href="assets/css/styles.css">
      
      <title>Sistema de la alcaldia</title>
   </head>
   <body>
      <!--=============== LOGIN IMAGE ===============-->
      <svg class="login__blob" viewBox="0 0 566 840" xmlns="http://www.w3.org/2000/svg">
         <mask id="mask0" mask-type="alpha">
            <path d="M342.407 73.6315C388.53 56.4007 394.378 17.3643 391.538 
            0H566V840H0C14.5385 834.991 100.266 804.436 77.2046 707.263C49.6393 
            591.11 115.306 518.927 176.468 488.873C363.385 397.026 156.98 302.824 
            167.945 179.32C173.46 117.209 284.755 95.1699 342.407 73.6315Z"/>
         </mask>
      
         <g mask="url(#mask0)">
            <path d="M342.407 73.6315C388.53 56.4007 394.378 17.3643 391.538 
            0H566V840H0C14.5385 834.991 100.266 804.436 77.2046 707.263C49.6393 
            591.11 115.306 518.927 176.468 488.873C363.385 397.026 156.98 302.824 
            167.945 179.32C173.46 117.209 284.755 95.1699 342.407 73.6315Z"/>
      
            <!-- Insert your image (recommended size: 1000 x 1200) -->
            <image class="login__img" href="assets/img/mapa_2.png"/>
         </g>
      </svg>      

      <!--=============== LOGIN ===============-->
      <div class="login container grid" id="loginAccessRegister">
         <!--===== LOGIN ACCESS =====-->

         <div class="login__access">
                      <img src="http://localhost/sistema_alcaldia/assets/img/logo.jpeg">

            <h1 class="login__title">Inicia sesión.</h1>
            
            <div class="login__area">
               <form action="" class="login__form">



                  <div class="login__content grid">
                     <div class="login__box">
                        <input type="text" id="email" required placeholder=" " name='usuario' class="login__input">
                        <label for="text" class="login__label">Usuario</label>
            
                        <i class="ri-mail-fill login__icon"></i>
                     </div>
         
                     <div class="login__box">
                        <input type="password" id="password" required placeholder=" " name='contrasena' class="login__input">
                        <label for="password"  class="login__label">Clave</label>
            
                        <i class="ri-eye-off-fill login__icon login__password" id="loginPassword"></i>
                     </div>
                  </div>
         
                  <a href="#" class="login__forgot">¿Olvidaste tu contraseña?</a>
         
                  <button type="submit" class="login__button">Login</button>
               </form>
      
              
              
            </div>
         </div>

         
      </div>
      
      <script>
         
         let directorio = "<?php echo $directorio?>";

      </script>

      <!--=============== MAIN JS ===============-->
      <script src="assets/js/login/login.js"></script>
   </body>
</html>