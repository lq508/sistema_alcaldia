  <?php 
  session_start();
  ?>

  <?php
  if (!isset($_SESSION["login"] ) && !isset($_SESSION["login"])) {

    $localizacion_error = $directorio . 'vistas/error_404.php';
    header('Location: ' . $localizacion_error);

  }


  ?>



  <!DOCTYPE html>
  <html lang="en">
  <head>

    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

    <!-- Fonts and icons -->
    <script src="http://localhost/sistema_alcaldia/assets/js/dashboard/plugin/webfont/webfont.min.js"></script>

    <link rel="stylesheet" type="text/css" href="http://localhost/sistema_alcaldia/assets/css/dashboard/header.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.1/css/all.css" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />


    <link rel="stylesheet" type="text/css" href="http://localhost/sistema_alcaldia/assets/css/alert/alert.css">
    <link rel="stylesheet" type="text/css" href="http://localhost/sistema_alcaldia/assets/css/dashboard/header.css">
    <link rel="stylesheet" type="text/css" href="http://localhost/sistema_alcaldia/assets/css/tablero/tablero.css">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Sistema alcaldia</title>
    <meta
    content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
    name="viewport"
    />




    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["/assets/css/dashboard/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="http://localhost/sistema_alcaldia/assets/css/dashboard/bootstrap.min.css" />
    <link rel="stylesheet" href="http://localhost/sistema_alcaldia/assets/css/dashboard/plugins.min.css" />
    <link rel="stylesheet" href="http://localhost/sistema_alcaldia/assets/css/dashboard/kaiadmin.min.css" />
    <link rel="stylesheet" href="http://localhost/sistema_alcaldia/assets/css/formulario/formulario.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->

  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" style='background-color:#e2191a !important ;' data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header"  style='background-color:#e2191a !important ;'data-background-color="dark">
            <a href="index.html" class="logo">

            </a>
            <div class="navle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">
                <a
                data-bs-toggle="collapse"
                href="#dashboard"
                class="collapsed"
                aria-expanded="false"
                >
                <i  style='color:white !important ;' class="fas fa-home"></i>
                <p  style='color:#fff !important ;'>Tablero</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="dashboard">
                <ul class="nav nav-collapse">
                  <li>
                    <a href="http://localhost/sistema_alcaldia/vistas/dashboard/">
                      <span class="sub-item"  style='color:#fff !important ;'>Dashboard 1</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-section">
              <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
              </span>
              <h4 class="text-section"  style='color:#fff !important ;'>Modulos</h4>
            </li>
            <li class="nav-item">



              <a data-bs-toggle="collapse"  href="#fichas">
                <i class="fas fa-layer-group"  style='color:#fff !important ;'></i>
                <p  style='color:#fff !important ;'>Fichas</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="fichas">
                <ul class="nav nav-collapse">



                  <li>
                    <a href="http://localhost/sistema_alcaldia/vistas/fichas/crear_fichas.php">
                      <span class="sub-item"  style='color:#fff !important ;'>Crear</span>
                    </a>
                  </li>

                  <?php

                  if ($_SESSION["rol_usuario"] =='super_user' || $_SESSION["rol_usuario"] =='coordinador' || $_SESSION["rol_usuario"] =='director' ) {

                    $opciones = "<li>
                    <a href='http://localhost/sistema_alcaldia/vistas/fichas/actualizar/actualizar_fichas_inicio.php'>
                    <span class='sub-item'  style='color:#fff !important ;'>Actualizar</span>
                    </a>
                    </li>";

                    echo $opciones;


                  }




                  ?>

                  <?php

                  if ($_SESSION["rol_usuario"] =='super_user' ) {

                    $opciones = "<li>
                    <a href='http://localhost/sistema_alcaldia/vistas/fichas/eliminar_fichas.php'>
                    <span class='sub-item'  style='color:#fff !important ;'>Eliminar</span>
                    </a>
                    </li>

                    <li>
                    <a href='http://localhost/sistema_alcaldia/vistas/fichas/consultas/consultar_fichas_inicio.php'>
                    <span class='sub-item'  style='color:#fff !important ;'>Consultar</span>
                    </a>
                    </li>

                    <li>
                    <a href='http://localhost/sistema_alcaldia/vistas/fichas/generar_pdf.php'>
                    <span class='sub-item'  style='color:#fff !important ;'>Generar pdf</span>
                    </a>
                    </li>";

                    echo $opciones;


                  }




                  ?>


                </ul>
              </div>
            </li>


            <?php
            if ($_SESSION["rol_usuario"] =='super_user' || $_SESSION["rol_usuario"] =='director' ) {

              $propietarios="<li class='nav-item ' >
              <a data-bs-toggle='collapse' href='#sidebarLayouts'>
              <i class='fas fa-users'  style='color:white !important ;'></i>
              <p style='color:white !important ;'>Propietarios</p>
              <span class='caret'></span>
              </a>
              <div class='collapse' id='sidebarLayouts'>
              <ul class='nav nav-collapse'>
              <li>
              <a href='http://localhost/sistema_alcaldia/vistas/propietarios/crear_propietarios.php'>
              <span class='sub-item'  style='color:#fff !important ;'>Crear</span>
              </a>
              </li>

              <li>
              <a href='http://localhost/sistema_alcaldia/vistas/propietarios/eliminar_propietarios.php'>
              <span class='sub-item'  style='color:#fff !important ;'>Eliminar</span>
              </a>
              </li>
              <li>
              <a href='http://localhost/sistema_alcaldia/vistas/propietarios/consultar/consultar_propietarios_inicio.php'>
              <span class='sub-item'  style='color:#fff !important ;'>Consultar</span>
              </a>
              </li>
              <li>
              <a href='http://localhost/sistema_alcaldia/vistas/propietarios/actualizar/actualizar_propietarios_inicio.php'>
              <span class='sub-item'  style='color:#fff !important ;'>Actualizar</span>
              </a>
              </li>

              </ul>
              </div>
              </li>


              ";  

              echo $propietarios;

            }


            ?>




            <?php

            if ($_SESSION["rol_usuario"] =='super_user' ) {

              $menu_usuario = "<li class='nav-item'>
              <a data-bs-toggle='collapse'  href='#usuarios'>
              <i class='fas fa-layer-group'  style='color:#fff !important ;'></i>
              <p  style='color:#fff !important ;'>Usuarios</p>
              <span class='caret'></span>
              </a>
              <div class='collapse' id='usuarios'>
              <ul class='nav nav-collapse'>
              <li>
              <a href='http://localhost/sistema_alcaldia/vistas/usuarios/crear_usuario.php'>
              <span class='sub-item'  style='color:#fff !important ;'>Crear</span>
              </a>
              </li>


              <li>
              <a href='http://localhost/sistema_alcaldia/vistas/usuarios/eliminar_usuario.php'>
              <span class='sub-item'  style='color:#fff !important ;'>Eliminar</span>
              </a>
              </li>
              <li>
              <a href='http://localhost/sistema_alcaldia/vistas/usuarios/actualizar/actualizar_usuario_inicio.php'>
              <span class='sub-item'  style='color:#fff !important ;'>Actualizar</span>
              </a>
              </li>
              <li>
              <a href='http://localhost/sistema_alcaldia/vistas/usuarios/consultas/consultar_usuario.php'>
              <span class='sub-item'  style='color:#fff !important ;'>Consultar</span>
              </a>
              </li>

              </ul>
              </div>
              </li>";

              echo $menu_usuario;


            }

            ?>





            <li class="nav-item cerrar_session">
              <a data-bs-toggle="collapse"  href="">
                <i class="fa-solid fa-person-walking-luggage"></i>
                <p  style='color:#fff !important ;'>Cerrar sesión</p>
              </a>

            </li>





        <!--       
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#forms">
                  <i class="fas fa-pen-square"></i>
                  <p>Forms</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="forms">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="forms/forms.html">
                        <span class="sub-item">Basic Form</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#tables">
                  <i class="fas fa-table"></i>
                  <p>Tables</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="tables">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="tables/tables.html">
                        <span class="sub-item">Basic Table</span>
                      </a>
                    </li>
                    <li>
                      <a href="tables/datatables.html">
                        <span class="sub-item">Datatables</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#maps">
                  <i class="fas fa-map-marker-alt"></i>
                  <p>Maps</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="maps">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="maps/googlemaps.html">
                        <span class="sub-item">Google Maps</span>
                      </a>
                    </li>
                    <li>
                      <a href="maps/jsvectormap.html">
                        <span class="sub-item">Jsvectormap</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#charts">
                  <i class="far fa-chart-bar"></i>
                  <p>Charts</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="charts">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="charts/charts.html">
                        <span class="sub-item">Chart Js</span>
                      </a>
                    </li>
                    <li>
                      <a href="charts/sparkline.html">
                        <span class="sub-item">Sparkline</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a href="widgets.html">
                  <i class="fas fa-desktop"></i>
                  <p>Widgets</p>
                  <span class="badge badge-success">4</span>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../documentation/index.html">
                  <i class="fas fa-file"></i>
                  <p>Documentation</p>
                  <span class="badge badge-secondary">1</span>
                </a>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#submenu">
                  <i class="fas fa-bars"></i>
                  <p>Menu Levels</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="submenu">
                  <ul class="nav nav-collapse">
                    <li>
                      <a data-bs-toggle="collapse" href="#subnav1">
                        <span class="sub-item">Level 1</span>
                        <span class="caret"></span>
                      </a>
                      <div class="collapse" id="subnav1">
                        <ul class="nav nav-collapse subnav">
                          <li>
                            <a href="#">
                              <span class="sub-item">Level 2</span>
                            </a>
                          </li>
                          <li>
                            <a href="#">
                              <span class="sub-item">Level 2</span>
                            </a>
                          </li>
                        </ul>
                      </div>
                    </li>
                    <li>
                      <a data-bs-toggle="collapse" href="#subnav2">
                        <span class="sub-item">Level 1</span>
                        <span class="caret"></span>
                      </a>
                      <div class="collapse" id="subnav2">
                        <ul class="nav nav-collapse subnav">
                          <li>
                            <a href="#">
                              <span class="sub-item">Level 2</span>
                            </a>
                          </li>
                        </ul>
                      </div>
                    </li>
                    <li>
                      <a href="#">
                        <span class="sub-item">Level 1</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
            -->

          </ul>
        </div>
      </div>
    </div>




    <!-- End Sidebar -->

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo" >
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
              <img
              src="assets/img/kaiadmin/logo_light.svg"
              alt="navbar brand"
              class="navbar-brand"
              height="20"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav
        class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
        >
        <div class="container-fluid">
          <nav
          class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex"
          >
          <div class="input-group" style='display: none;'>
            <div class="input-group-prepend">
              <button type="submit" class="btn btn-search pe-1">
                <i class="fa fa-search search-icon"></i>
              </button>
            </div>
            <input
            type="text"
            placeholder="Buscar ..."
            class="form-control"
            />
          </div>
        </nav>


      </div>
    </nav>
    <!-- End Navbar -->
  </div>
