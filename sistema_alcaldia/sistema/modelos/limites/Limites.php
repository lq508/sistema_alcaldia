<?php
require "../../modelos/conexion.php";


class Limites{

	private $conexion = null; 

	public function __construct($conexion){
		$this->conexion = $conexion;

	}
	public function Actualizar_limites($frente, $norte, $sur, $este, $oeste, $id_limites){
		$sql = 'UPDATE limites SET frente = ?, norte = ?, sur = ?, este = ?, oeste = ? WHERE idlimites = ?';
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('ssssss', $frente, $norte, $sur, $este, $oeste, $id_limites);
		$ejecucion->execute();

    // Retornar true si la actualización fue exitosa, false en caso contrario
	}

	public function Crear_limites($frente , $norte , $sur , $este , $oeste){
		$sql = 'INSERT INTO limites(frente, norte, sur , este , oeste) VALUES(?,?,?,?,?) ';
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('sssss' , $frente , $norte , $sur , $este , $oeste);
		$ejecucion->execute();
		return $this->conexion->insert_id;






	}



}


$limites = new Limites($conexion);






?>