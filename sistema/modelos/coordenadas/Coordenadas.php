<?php
require "../../modelos/conexion.php";


class Coordenadas{
	private $conexion = null;


	public function __construct($conexion){

		$this->conexion = $conexion;

	}

	public function Crear_coordenadas($norte , $este , $huso){
	$sql = 'INSERT INTO coordenadas(norte, este , huso ) VALUES(?,?,?) ';
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('sss' , $norte , $este , $huso);
		$ejecucion->execute();
		return $this->conexion->insert_id;





	}


}

$coordenadas = new Coordenadas($conexion);

?>