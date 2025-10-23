<?php
require('../header.php');

?>

      
        <div class="container">

      
          <?php


          if(isset($_SESSION["accion_sistema"])){
            $mensaje_alert="<div class='alert'> <div class='boton_cierre'>x </div> <div class='mensaje_alert'>" .  $_SESSION['accion_sistema'] . "</div> </div>";
            unset($_SESSION["accion_sistema"]);
            
          }else{
            echo" ";
          }

          ?>  

          <?php 

          if(isset($mensaje_alert)){

            echo $mensaje_alert;

          }

          ?>

          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div id='content_mensaje_dashboard'>
                <h3 class="fw-bold mb-3">Tablero</h3>
                <h6 class="op-7 mb-2" id='mensaje_bienvenida'>¡Bienvenido<?php echo $_SESSION['login']?>!</h6>
              </div>
            
            </div>
            <div class="row">
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div
                          class="icon-big text-center icon-primary bubble-shadow-small"
                        >
                          <i class="fas fa-users"></i>
                        </div>
                      </div>
                      <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                          <p class="card-category">Usuarios</p>
                          <h4 class="card-title">1,294</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div
                          class="icon-big text-center icon-primary bubble-shadow-small"
                        >
                          <i class="fas fa-users"></i>
                        </div>
                      </div>
                      <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                          <p class="card-category">Usuarios</p>
                          <h4 class="card-title">1,294</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div
                          class="icon-big text-center icon-primary bubble-shadow-small"
                        >
                          <i class="fas fa-users"></i>
                        </div>
                      </div>
                      <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                          <p class="card-category">Usuarios</p>
                          <h4 class="card-title">1,294</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


              <div class='content_logo'>
                
                <img src="http://localhost/sistema_alcaldia/assets/img/logo.jpeg">

              </div>
           
            </div>
              


            <div class="row">
             
            </div>
          
          </div>
        </div>

        <footer class="footer">
         
        </footer>
      </div>

      <!-- Custom template | don't include it in your project! -->
    

 <?php

require('../footer.php');


 ?>
