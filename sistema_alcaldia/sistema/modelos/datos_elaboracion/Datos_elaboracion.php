<?php
require "../../modelos/conexion.php";


class Datos_elaboracion{

	private $conexion = null; 

	public function __construct($conexion){
		$this->conexion = $conexion;

	}

	public function Actualizar_datos_elaboracion($fecha_primera_visita, $fecha_levantamiento, $id_datos_elaboracion){
		$sql = 'UPDATE datos_elaboracion SET fecha_primera_visita = ?, fecha_levantamiento=?  WHERE iddatos_elaboracion = ?';
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('sss', $fecha_primera_visita, $fecha_levantamiento, $id_datos_elaboracion);
		$ejecucion->execute();
	}

	public function Crear_datos_elaboracion($fecha_primera_visita, $fecha_levantamiento, $id_persona){
		$sql = 'INSERT INTO datos_elaboracion(fecha_primera_visita, fecha_levantamiento, idpersona4) VALUES(?,?,?) ';
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('sss' ,$fecha_primera_visita, $fecha_levantamiento, $id_persona );
		$ejecucion->execute();
		return $this->conexion->insert_id;






	}



}


$datos_elaboracion = new Datos_elaboracion($conexion);






?>