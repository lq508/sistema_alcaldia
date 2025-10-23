<?php
require "../../modelos/conexion.php";


class Ubicacion{


	private $conexion = null;

	public function __construct($conexion){

		$this->conexion = $conexion; 


	}
	public function Actualizar_ubicacion($urbanizacion, $conjunto_residencial, $barrio, $sector, $id_ubicacion){
    $sql = "UPDATE ubicacion_terreno SET urbanizacion = ?, conjunto_residencial = ?, barrio = ?, sector = ? WHERE idubicacion_terreno = ?";
    $ejecucion = $this->conexion->prepare($sql);
    $ejecucion->bind_param('ssssi', $urbanizacion, $conjunto_residencial, $barrio, $sector, $id_ubicacion);
    $ejecucion->execute();
    
    // Retornar true si la actualización fue exitosa, false en caso contrario
    return $ejecucion->affected_rows > 0;
}


	public function Crear_ubicacion($urbanizacion, $cojunto_residencial, $barrio, $sector){

		$sql = "INSERT INTO ubicacion_terreno(urbanizacion, conjunto_residencial, barrio, sector) VALUES(?,?,?,?)";
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('ssss', $urbanizacion, $cojunto_residencial, $barrio, $sector);
		$ejecucion->execute();
		 return $this->conexion->insert_id;





	}


}

$ubicacion = new Ubicacion($conexion );



?>