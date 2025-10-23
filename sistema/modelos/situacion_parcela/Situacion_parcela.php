	<?php
require "../../modelos/conexion.php";


class Situacion_parcela{
	private $conexion = null;


	public function __construct($conexion){

		$this->conexion = $conexion;

	}


	public function Consultar_situacion_parcela($id){
    $sql = 'SELECT idlimites2, idcoordenadas2, idcroquis2, iddatos_elaboracion2, idcalles2 
            FROM situacion_parcela 
            WHERE idsituacion_parcela = ?';
    
    $ejecucion = $this->conexion->prepare($sql);
    $ejecucion->bind_param('s', $id);
    $ejecucion->execute();
    
    $resultado = $ejecucion->get_result();
    
    if($resultado->num_rows > 0) {
        return $resultado->fetch_assoc();
    } else {
        return null;
    }
}


public function Crear_situacion_parcela($idlimites2, $idcoordenadas2, $idcroquis, $iddatos_elaboracion2, $idcalles2){
    $sql = 'INSERT INTO situacion_parcela(idlimites2, idcoordenadas2, idcroquis2, iddatos_elaboracion2, idcalles2) VALUES(?,?,?,?,?)';
    $ejecucion = $this->conexion->prepare($sql);
    $ejecucion->bind_param('sssss', $idlimites2, $idcoordenadas2, $idcroquis, $iddatos_elaboracion2, $idcalles2);
    $ejecucion->execute();
    return $this->conexion->insert_id;





}

	

}

$situacion_parcela = new Situacion_parcela($conexion);

?>