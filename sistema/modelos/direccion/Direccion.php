<?php
require "../../modelos/conexion.php";


class Direccion{


	private $conexion = null;

	public function __construct($conexion){

		$this->conexion = $conexion; 


	}	

	public function Consultar_direccion($id_direccion){
    
        // Consultar una dirección específica por ID
        $sql = "SELECT * FROM direccion WHERE iddireccion = ?";
        $ejecucion = $this->conexion->prepare($sql);
        $ejecucion->bind_param('i', $id_direccion);
        $ejecucion->execute();
        $resultado = $ejecucion->get_result();
        return $resultado->fetch_assoc();
    
}

	public function Actualizar_direccion($id, $nombre_edificacion, $numero_civico, $telefono, $punto_referencia){

		$sql = "UPDATE direccion 
		SET nombre_edificacion = ?, 
		numero_civico = ?, telefono = ?, punto_referencia = ? 
		WHERE iddireccion = ?";

		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('sssss', $nombre_edificacion, $numero_civico, $telefono, $punto_referencia, $id);
		$ejecucion->execute();

		return $ejecucion->affected_rows;
	}

	public function Crear_direccion ($id_ubicacion_terreno , $id_edificacion, $nombre_edificacion, $numero_civico, $telefono , $punto_referencia){

		$sql = "INSERT INTO direccion(idubicacion_terreno2, idedificacion2, nombre_edificacion,numero_civico, telefono, punto_referencia) VALUES(?,?,?,?,?,?)";
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('ssssss', $id_ubicacion_terreno , $id_edificacion, $nombre_edificacion, $numero_civico, $telefono , $punto_referencia);
		$ejecucion->execute();
		return $this->conexion->insert_id;





	}


}

$direccion = new Direccion($conexion );



?>