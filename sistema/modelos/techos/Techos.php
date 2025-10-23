<?php
require "../../modelos/conexion.php";


class Techos{

	private $conexion = null;

	public function __construct($conexion){
		$this->conexion = $conexion;



	}


	public function Crear_techos($datos_techo){
		$sql = "INSERT INTO Techo(datos_techo) VALUES(?)";
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('s', $datos_techo);
		$ejecucion->execute();





	}



}


$techos = new Techos($conexion);


?>