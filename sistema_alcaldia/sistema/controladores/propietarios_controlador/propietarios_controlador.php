<?php
session_start();
header("Content-type: application/json");
require "../../modelos/persona/Persona.php";
require "../../modelos/propietarios/Propietarios.php";


class Propietarios_controlador{

	private $persona = null; 
	private $propietarios = null; 

	public function __construct($persona, $propietarios){

		$this->propietarios = $propietarios;
		$this->persona = $persona;


	}



	public function Consultar_propietarios($inicio){ 

		return $this->propietarios->Consultar_propietarios($inicio);

	}


	public function Consultar_propietarios_por_cedula($cedula_propietario){


		$propietarios = $this->propietarios->Consultar_propietarios_por_cedula($cedula_propietario);
		return $propietarios;

	}


	public function Crear_persona($cedula , $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $id_persona_tipo_2){

		return $this->persona->Crear_persona($cedula , $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $id_persona_tipo_2);





	}


	public function Crear_propietarios($id_persona , $id_status_pro_2, $id_tipo_pro_2){

		$this->propietarios->Crear_propietarios($id_persona , $id_status_pro_2, $id_tipo_pro_2);


	}

	public function Eliminar_propietario($cedula){

		$this->persona->Eliminar_propietario($cedula);


	}

	public function Consultar_propietario_especifico($cedula){

		return $this->propietarios->Consultar_propietario_especifico($cedula);




	}

	public function Verificar_cedula($cedula){

		return $this->persona->Verificar_cedula($cedula);
	}

	public function Actualizar_persona( $cedula, $telefono_1, $telefono_2, $correo, $id_tipo_persona_2){

		$this->persona->Actualizar_persona( $cedula, $telefono_1, $telefono_2, $correo, $id_tipo_persona_2);

	}

}


$propietarios_controaldor = new Propietarios_controlador($persona, $propietarios);


if($_GET['accion']=='eliminar'){

	$cedula_propietario = $_POST['cedula_propietario'];

	$propietarios_controaldor->Eliminar_propietario($cedula_propietario);
	$respuesta = array();
	$_SESSION['accion_sistema']='¡Propietario eliminado!';
	array_push($respuesta, ["status" => true, "mensaje" => "Propietario eliminado"]);
	echo json_encode($respuesta, JSON_FORCE_OBJECT);
	

}

if($_GET['accion']=='verificar_cedula'){
	$cedula = $_POST['cedulla'];
	$cedula =$propietarios_controaldor->Verificar_cedula($cedula);

}


if($_GET['accion']=='consultar_todos_por_cedula'){

	$cedula_propietario =$_POST['cedula_propietario'];

	$propietarios = $propietarios_controaldor->Consultar_propietarios_por_cedula($cedula_propietario);
	echo json_encode($propietarios, JSON_FORCE_OBJECT);



}



if($_GET['accion']=='almacenar_datos_propietario_consulta'){
	$_SESSION['cedula_propietario'] = $_POST['cedula_propietario']; 
	$respuesta = array();

	array_push($respuesta, ["status" => true, "mensaje" => "Almacenar cedula"]);
	echo json_encode($respuesta, JSON_FORCE_OBJECT);
	



}

if($_GET['accion']=='consultar_datos_propietario'){

	$cedula_propietario =$_SESSION['cedula_propietario'];

	$propietario = $propietarios_controaldor->Consultar_propietario_especifico($cedula_propietario);
	echo json_encode($propietario, JSON_FORCE_OBJECT);



}

if($_GET['accion']=='crear'){

	$cedula = $_POST['cedula'];
	$telefono_1 = $_POST['telefono_1'];
	$telefono_2 = $_POST['telefono_2'];
	$correo = $_POST['correo'];
	$id_persona_tipo_2=$_POST['id_persona_tipo_2'];
	$id_tipo_persona_2= $_POST['id_tipo_persona_2'];
	$status_persona = $_POST['status_persona'];


	if(!$propietarios_controaldor->Verificar_cedula($cedula)){

		$id_persona = 	$propietarios_controaldor->Crear_persona($cedula , $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $id_persona_tipo_2);

		$propietarios_controaldor->Crear_propietarios($id_persona,$status_persona, $id_tipo_persona_2 );


		$respuesta = array();
		$_SESSION['accion_sistema']='¡Registro exitoso!';
		array_push($respuesta, ["status" => true, "mensaje" => "Registro exitoso"]);
		echo json_encode($respuesta, JSON_FORCE_OBJECT);



	} else {
		$respuesta = array();

		array_push($respuesta, ["status" => false, "mensaje" => "Cedula ya registrada"]);
		echo json_encode($respuesta, JSON_FORCE_OBJECT);

	}





}


if($_GET['accion']=='consultar_propietarios'){
	$inicio = $_POST['inicio'];
	$propietarios = $propietarios_controaldor->Consultar_propietarios($inicio);
	echo json_encode($propietarios, JSON_FORCE_OBJECT);



}

if($_GET['accion']=='actualizar'){

	$cedula = $_SESSION['cedula_propietario'];

	$telefono_1 = $_POST['telefono_1'];
	$telefono_2 = $_POST['telefono_2'];
	$correo = $_POST['correo'];
	$id_tipo_persona_2= $_POST['id_tipo_persona_2'];

	$propietarios_controaldor->Actualizar_persona( $cedula, $telefono_1, $telefono_2, $correo, $id_tipo_persona_2); 

		$respuesta = array();
			$_SESSION['accion_sistema']='¡Propietario actualizado!';
			array_push($respuesta, ["status" => true, "mensaje" => "el usuario ya fue actualizado"]);
			echo json_encode($respuesta, JSON_FORCE_OBJECT);

}


?>