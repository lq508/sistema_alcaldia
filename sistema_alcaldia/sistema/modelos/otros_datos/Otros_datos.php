<?php

require "../../modelos/conexion.php";

class Otros_datos{
	private $conexion = null;

	public function __construct($conexion){

		$this->conexion = $conexion;

	}


	public function Actualizar_otros_datos($id, $ano_construccion, $porcentaje_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones){

    $sql = 'UPDATE Otros_datos SET ano_construccion = ?, porcentaje_refaccion = ?, n_niveles = ?, ano_refaccion = ?, edad_efectiva = ?, n_edificaciones = ? WHERE idotros_datos = ?';

    $ejecucion = $this->conexion->prepare($sql);
    $ejecucion->bind_param('sssssss', $ano_construccion, $porcentaje_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones, $id); 
    $ejecucion->execute();
    
}

	

	public function Crear_otros_datos($ano_contruccion, $procentaje_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones){

		$sql = 'INSERT INTO Otros_datos(ano_construccion, porcentaje_refaccion, n_niveles, ano_refaccion, edad_efectiva, n_edificaciones) VALUES(?,?,?,?,?,?)';

		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('ssssss',$ano_contruccion, $procentaje_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones ); 
		$ejecucion->execute();
		return $this->conexion->insert_id;


	}

}

$otros_datos = new Otros_datos($conexion);


?>