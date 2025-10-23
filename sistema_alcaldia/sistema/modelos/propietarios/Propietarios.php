<?php

require "../../modelos/conexion.php";


class Propietarios{

	private $conexion = null;

	public 	function __construct($conexion){
		$this->conexion = $conexion;

	}

	public function Eliminar_propietario($cedula){

		$sql='UPDATE Persona SET eliminacion=1 WHERE cedula=? ';
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('s', $cedula);
		$ejecucion->execute();

		



	}



	public function Consultar_propietario_especifico($cedula){
		     $consulta = "SELECT  * from persona INNER JOIN propietarios ON Persona.idpersona=propietarios.idpersona3  where Persona.cedula=?";
        $ejecucion = $this->conexion->prepare($consulta);
        $ejecucion->bind_param("s", $cedula);
        $ejecucion->execute();
      	$resultado = mysqli_fetch_assoc($ejecucion->get_result());

        return $resultado;

	}


  public function Consultar_propietarios_por_cedula($cedula_filtrado)
  {


    $longitud = strlen((string)$cedula_filtrado);

    $consulta_fabricadores = "SELECT *
    FROM Persona INNER JOIN propietarios ON Persona.idpersona=propietarios.idpersona3
    WHERE eliminacion IS NULL AND  SUBSTRING(Persona.cedula, 1, ?) = ? LIMIT 7";
    $ejecucion = $this->conexion->prepare($consulta_fabricadores);
    $ejecucion->bind_param('ss' , $longitud , $cedula_filtrado);
    $ejecucion->execute();
    $resultado = $ejecucion->get_result();
    $resultado_completo = array();  
    while ($rows_fabricadores = mysqli_fetch_assoc($resultado)) {
      array_push($resultado_completo, $rows_fabricadores);
    }

    return $resultado_completo;

  }



	public function Consultar_propietarios($inicio){
		$sql='SELECT * FROM Persona INNER JOIN propietarios ON Persona.idpersona=propietarios.idpersona3  WHERE eliminacion IS NULL LIMIT 7 OFFSET ? ';
		$ejecucion= $this->conexion->prepare($sql);
		$ejecucion->bind_param('s', $inicio);
		$ejecucion->execute();
		$resultado = $ejecucion->get_result();

		$resultado_final = array();

		while($rows = mysqli_fetch_assoc($resultado)){
			array_push($resultado_final , $rows);


		}


		return $resultado_final;



	}

	public function Crear_propietarios($id_persona , $id_status_pro_2, $id_tipo_pro_2){

		$sql='INSERT INTO propietarios(idpersona3 , idstatus_pro2, idtipo_pro2) VALUES(?,?,?)';

		$ejecucion= $this->conexion->prepare($sql);
		$ejecucion->bind_param('sss', $id_persona , $id_status_pro_2, $id_tipo_pro_2); 
		$ejecucion->execute();


	}

}


$propietarios = new Propietarios($conexion);

?>