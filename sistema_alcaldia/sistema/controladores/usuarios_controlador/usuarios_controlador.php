<?php
session_start();
header("Content-type: application/json");
require "../../modelos/persona/Persona.php";
require "../../modelos/usuario/Usuario.php";


class Usuarios_controlador{

	private $persona = null; 
	private $usuario = null; 

	public function __construct($persona, $usuario){

		$this->usuario = $usuario;
		$this->persona = $persona;


	}

	public function Buscar_usuario($login){

		return 	$this->usuario->Buscar_usuario($login);


	}

	public function Crear_usuario($login , $contrasena , $rol, $id_persona){

		$this->usuario->Crear_usuario($login , $contrasena , $rol, $id_persona);


	}

	


	public function Crear_persona($cedula , $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $id_persona_tipo_2){

		return $this->persona->Crear_persona($cedula , $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $id_persona_tipo_2);





	}

	public function Consultar_usuarios_datos($inicio){

		return $this->usuario->Consultar_usuarios_datos($inicio);


	}


	
	public function Verificar_cedula($cedula){

		return $this->persona->Verificar_cedula($cedula);
	}


	public function Consultar_usuario_especifico($cedula){

		return $this->usuario->Consultar_usuario_especifico($cedula);




	}

	public function Actualizar_persona( $cedula, $telefono_1, $telefono_2, $correo, $id_tipo_persona_2){

		$this->persona->Actualizar_persona( $cedula, $telefono_1, $telefono_2, $correo, $id_tipo_persona_2);

	}
	

}


$usuario_controaldor = new Usuarios_controlador($persona, $usuario);



if($_GET['accion']=='consultar_datos_usuario'){

	$cedula_propietario =$_SESSION['cedula_usuario'];

	$propietario = $usuario_controaldor->Consultar_usuario_especifico($cedula_propietario);
	echo json_encode($propietario, JSON_FORCE_OBJECT);



}




if($_GET['accion']=='consultar_usuarios'){

	$inicio = $_POST['inicio'];

	$usuarios = $usuario_controaldor->Consultar_usuarios_datos($inicio);

	echo json_encode($usuarios, JSON_FORCE_OBJECT);


}




if($_GET['accion']=='almacenar_datos_propietario_consulta'){
	$_SESSION['cedula_usuario'] = $_POST['cedula_propietario']; 
	$respuesta = array();

	array_push($respuesta, ["status" => true, "mensaje" => "Almacenar cedula"]);
	echo json_encode($respuesta, JSON_FORCE_OBJECT);
	



}


if($_GET['accion']=='crear'){

	$cedula = $_POST['cedula'];

	$telefono_1 = $_POST['telefono_1'];
	$telefono_2 = $_POST['telefono_2'];
	$correo = $_POST['correo'];
	$id_persona_tipo_2=$_POST['id_persona_tipo_2'];
	$id_tipo_persona_2= $_POST['id_tipo_persona_2'];
	$login = $_POST['login'];
	$contrasena = $_POST['contrasena'];
	$rol = $_POST['rol'];


	if(!$usuario_controaldor->Verificar_cedula($cedula)){


		if(!$usuario_controaldor->Buscar_usuario($login)){




			$id_persona = 	$usuario_controaldor->Crear_persona($cedula , $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $id_persona_tipo_2);


			$usuario_controaldor->Crear_usuario($login , $contrasena , $rol, $id_persona);

			$respuesta = array();
			$_SESSION['accion_sistema']='¡Registro exitoso!';
			array_push($respuesta, ["status" => true, "mensaje" => "Registro exitoso"]);
			echo json_encode($respuesta, JSON_FORCE_OBJECT);



		}else{

			$respuesta = array();
			$_SESSION['accion_sistema']='¡El usuario ya fue registrado!';
			array_push($respuesta, ["status" => false, "mensaje" => "El usuario ya fue registrado"]);
			echo json_encode($respuesta, JSON_FORCE_OBJECT);


		}


	} else {


			$respuesta = array();
			$_SESSION['accion_sistema']='¡La cedula ya esta registrada!';
			array_push($respuesta, ["status" => false, "mensaje" => "La cedula ya esta registrada"]);
			echo json_encode($respuesta, JSON_FORCE_OBJECT);
	}









}


if($_GET['accion']=='actualizar'){

	$cedula = $_SESSION['cedula_usuario'];

	$telefono_1 = $_POST['telefono_1'];
	$telefono_2 = $_POST['telefono_2'];
	$correo = $_POST['correo'];
	$id_tipo_persona_2= $_POST['id_tipo_persona_2'];

	$usuario_controaldor->Actualizar_persona( $cedula, $telefono_1, $telefono_2, $correo, $id_tipo_persona_2); 

		$respuesta = array();
			$_SESSION['accion_sistema']='¡Usuario actualizado!';
			array_push($respuesta, ["status" => true, "mensaje" => "el usuario ya fue actualizado"]);
			echo json_encode($respuesta, JSON_FORCE_OBJECT);

}



?>