<?php
session_start();
header("Content-type: application/json");
require "../../modelos/usuario/Usuario.php";





class Login_controlador{

	private $usuario = null;


	function __construct($usuario){

		$this->usuario = $usuario;

	}

	public function Buscar_usuario($login){

		return $this->usuario->Buscar_usuario($login);


	}

	public function Cerrar_sesion(){



	}

	public function Iniciar_sesion($usuario, $contrasena){

		return $this->usuario->Iniciar_sesion($usuario, $contrasena);


	}

	

	public function Verificar_usuario_administrador($login , $contrasena){


		return  $this->usuario->Verificar_usuario_administrador($login , $contrasena);

	}





}


$login_controlador = new Login_controlador($usuario);







if($_GET["accion"] =="inicio_sesion_administrador"){
	$contrasena = $_POST['contrasena'];
	$usuario = $_POST['usuario'];

	

	if($login_controlador->Iniciar_sesion($usuario , $contrasena )){

		$_SESSION['login'] = $usuario;
		$_SESSION['rol_usuario']=$login_controlador->Iniciar_sesion($usuario , $contrasena );

			$respuesta = array();
		$_SESSION['accion_sistema']='¡Login exitoso!';

		array_push($respuesta, ["status" => true, "mensaje" => "Login exitoso"]);
		echo json_encode($respuesta, JSON_FORCE_OBJECT);


	} else {


		$_SESSION['login'] = $usuario;

			$respuesta = array();
		$_SESSION['accion_sistema']='¡Login fallido!';

		array_push($respuesta, ["status" => false, "mensaje" => "Login fallido"]);
		echo json_encode($respuesta, JSON_FORCE_OBJECT);


	}


}

if ($_GET["accion"] == "cerrar_session") {

    if (isset($_SESSION["login"])) {

        unset($_SESSION["login"]);

        $_SESSION["accion_sistema"] = "¡Sesión cerrada!";

        $respuesta = array();
        array_push($respuesta, ["status" => true, "mensaje" => "Sesion cerrada"]);
        echo json_encode($respuesta, JSON_FORCE_OBJECT);

    }

}


?>