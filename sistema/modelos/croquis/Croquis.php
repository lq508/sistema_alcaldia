<?php

require "../../modelos/conexion.php";


class Croquis{

	private $conexion = null;

	public function __construct($conexion){
		$this->conexion = $conexion;


	}

	public function Actualizar_croquis($imagen, $area_terreno, $area_construccion, $id_croquis){
    $sql = 'UPDATE croquis SET imagen = ?, area_terreno = ?, area_construccion = ? WHERE idcroquis = ?';
    $ejecucion = $this->conexion->prepare($sql);
    $ejecucion->bind_param('ssss', $imagen, $area_terreno, $area_construccion, $id_croquis);
    $ejecucion->execute();
    
}


	public function Crear_croquis($imagen , $area_terreno, $area_construccion){

		$sql='INSERT INTO croquis(imagen , area_terreno, area_construccion ) VALUES(?,?,?)';

		$ejecucion= $this->conexion->prepare($sql);
		$ejecucion->bind_param('sss', $imagen , $area_terreno, $area_construccion); 
		$ejecucion->execute();
		 return $this->conexion->insert_id;


	}



}


$croquis = new Croquis($conexion);

?>