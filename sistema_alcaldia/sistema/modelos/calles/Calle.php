<?php
require "../../modelos/conexion.php";


class Calles{
	private $conexion = null;


	public function __construct($conexion){

		$this->conexion = $conexion;

	}

	public function Actualizar_calles($calle1, $calle2, $calle3, $calle4, $id_calles){
    $sql = 'UPDATE calles SET calle1 = ?, calle2 = ?, calle3 = ?, calle4 = ? WHERE idcalles = ?';
    $ejecucion = $this->conexion->prepare($sql);
    $ejecucion->bind_param('ssssi', $calle1, $calle2, $calle3, $calle4, $id_calles);
    $ejecucion->execute();
    
    // Retornar true si la actualización fue exitosa, false en caso contrario
    return $ejecucion->affected_rows > 0;
}

	public function Crear_calles($calle1 , $calle2 , $calle3 , $calle4){
	$sql = 'INSERT INTO calles(calle1, calle2, calle3, calle4 ) VALUES(?,?,?,?) ';
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('ssss' , $calle1 , $calle2 , $calle3 , $calle4);
		$ejecucion->execute();
		return $this->conexion->insert_id;





	}


}

$calles = new Calles($conexion);

?>