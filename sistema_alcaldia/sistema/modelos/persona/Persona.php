<?php

require "../../modelos/conexion.php";

class Persona{
	private $conexion = null;

	public function __construct($conexion){

		$this->conexion = $conexion;

	}


	public function Verificar_cedula($cedula){
		$consulta = "SELECT  * from persona where Persona.cedula=?";
		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s", $cedula);
		$ejecucion->execute();
		$resultado = mysqli_fetch_assoc($ejecucion->get_result());

		return $resultado;
	}

	public function Actualizar_persona( $cedula, $telefono_1, $telefono_2, $correo, $id_tipo_persona_2) {

		$sql = 'UPDATE Persona SET 
		telefono1 = ?, 
		telefono2 = ?, 
		correo = ?, 
		idtipo_persona2 = ?
            WHERE cedula = ?'; // Asumiendo que existe un campo ID

            $ejecucion = $this->conexion->prepare($sql);
            $ejecucion->bind_param('sssss', $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $cedula); 

            if ($ejecucion->execute()) {
            	return $ejecucion->affected_rows;
            } else {
            	return false;
            }
        }


        public function Buscar_persona_por_cedula($cedula){
        	$consulta = "SELECT  * from persona where Persona.cedula=?";
        	$ejecucion = $this->conexion->prepare($consulta);
        	$ejecucion->bind_param("s", $cedula);
        	$ejecucion->execute();
        	$resultado = mysqli_fetch_assoc($ejecucion->get_result());

        	return $resultado;
        }


        public function Eliminar_propietario($cedula){

        	$sql='UPDATE Persona SET eliminacion=1 WHERE cedula=? ';
        	$ejecucion = $this->conexion->prepare($sql);
        	$ejecucion->bind_param('s', $cedula);
        	$ejecucion->execute();





        }


        public function Crear_persona($cedula , $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $id_persona_tipo_2){

        	$sql = 'INSERT INTO Persona(cedula, telefono1, telefono2, correo, idtipo_persona2, idpersona_tipo2) VALUES(?,?,?,?,?,?)';

        	$ejecucion = $this->conexion->prepare($sql);
        	$ejecucion->bind_param('ssssss',$cedula , $telefono_1, $telefono_2, $correo, $id_tipo_persona_2, $id_persona_tipo_2 ); 
        	$ejecucion->execute();
        	return $this->conexion->insert_id;


        }

    }

    $persona = new Persona($conexion);


?>