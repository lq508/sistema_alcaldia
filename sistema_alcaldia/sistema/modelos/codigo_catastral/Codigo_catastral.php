<?php
require "../../modelos/conexion.php";


class Codigo_catastral{

	private $conexion = null;


	public function __construct($conexion){

		$this->conexion = $conexion;



	}


    public function Actualizar_codigo_catastral($id, $estado_federal, $municipio, $parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad) {
    
    // Preparar la consulta SQL para actualizar datos
    $sql = "UPDATE codigo_catastral 
            SET estado_federal = ?, municipio = ?, parroquia = ?, ambito = ?, 
                sector = ?, manzana = ?, parcela = ?, subparcela = ?, 
                nivel = ?, unidad = ? 
            WHERE idcodigo_catastral = ?";
    

        // Preparar la sentencia
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('sssssssssss', $estado_federal, $municipio, $parroquia, $ambito, 
                         $sector, $manzana, $parcela, $subparcela, $nivel, $unidad, $id);
        
        // Ejecutar la consulta
        $stmt->execute();
        
        // Retornar el número de filas afectadas
        
 
}


	public function Crear_codigo_catastral($estado_federal, $municipio,
    $parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad) {
    
    // Preparar la consulta SQL para insertar datos
    $sql = "INSERT INTO codigo_catastral 
            (estado_federal, municipio, parroquia, ambito, sector, manzana, parcela, subparcela, nivel, unidad) 
            VALUES 
            (?,?,?,?,?,?,?,?,?,?)";
    
    try {
        // Preparar la sentencia
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('ssssssssss',$estado_federal, $municipio,
    $parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad);
        // Ejecutar la consulta
        $stmt->execute();
                 return $this->conexion->insert_id;

        // Retornar true si la inserción fue exitosa
    } catch (PDOException $e) {
        // Manejar error (puedes registrar el error o mostrar un mensaje)
        error_log("Error al insertar código catastral: " . $e->getMessage());
        return false;
    }
}






}


$codigo_catastral = new Codigo_catastral($conexion);


?>