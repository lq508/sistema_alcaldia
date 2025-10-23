<?php
require "../../modelos/conexion.php";


class Fichas{

	private $conexion = null;

	public function __construct($conexion){

		$this->conexion = $conexion;

	}

	public function Filtrar_fichas($ficha_filtrado)
  {


    $longitud = strlen((string)$ficha_filtrado);

    $consulta_fabricadores = "SELECT *
    FROM Ficha 
    WHERE eliminacion IS NULL AND  SUBSTRING(ficha.control_archivo, 1, ?) = ? LIMIT 7";
    $ejecucion = $this->conexion->prepare($consulta_fabricadores);
    $ejecucion->bind_param('ss' , $longitud , $ficha_filtrado);
    $ejecucion->execute();
    $resultado = $ejecucion->get_result();
    $resultado_completo = array();  
    while ($rows_fabricadores = mysqli_fetch_assoc($resultado)) {
      array_push($resultado_completo, $rows_fabricadores);
    }

    return $resultado_completo;

  }


	public function Eliminar_ficha($id_ficha){


		$sql='UPDATE ficha SET eliminacion=1 WHERE ficha.idficha=? ';
		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('s', $id_ficha);
		$ejecucion->execute();

		



	}




	public function Consultar_fichas($inicio){
		$sql='SELECT * FROM ficha where eliminacion is null  LIMIT 7 OFFSET ? ';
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


	public function Actualizar_fucha($control_archivo, $numero_catastral, $inscripcion_catastral, $fecha_ficha, $observaiones, $id_cubierta,$id_topografia ,$id_servicios_publicos ,$id_acceso , $id_forma,$id_entorno ,$id_mejoras_terreno, $id_tenencia_terreno,$id_regimen_propiedad , $id_uso_actual,$id_tipo ,$id_descripcion_uso ,$id_tenencias_construccion ,$id_soporte ,$id_techo,$id_tipo_pared, $id_acabado,$id_estado_conversacion,  $id_ficha){


		$sql='UPDATE ficha SET control_archivo=?, numero_catastral=?, inscripcion_catastral=?, fecha_ficha=?, observaciones=?, idcubierta2=?, idtopografia3=?, idservicios_publicos3=?, idacceso3=?, idforma3=?, identorno3=?, idmejoras_terreno3=?, idtenencias_terreno3=?, idregimen_propiedad3=?, iduso_actual3=?, idtipo3=?, iddescripcion_uso3=?, idtenencia_construccion3=?, idsoporte3=?,idtecho3=?, idtipo_pared3=?, idacabado3=?, idestado_conservacion3=?  WHERE idficha=?';

		$ejecucion= $this->conexion->prepare($sql);
		$ejecucion->bind_param('ssssssssssssssssssssssss',$control_archivo, $numero_catastral, $inscripcion_catastral, $fecha_ficha, $observaiones,$id_cubierta ,$id_topografia , $id_servicios_publicos,$id_acceso,$id_forma ,$id_entorno,$id_mejoras_terreno,$id_tenencia_terreno, $id_regimen_propiedad ,$id_uso_actual,$id_tipo ,$id_descripcion_uso,$id_tenencias_construccion,$id_soporte,$id_techo,$id_tipo_pared,$id_acabado,$id_estado_conversacion ,$id_ficha );
		$ejecucion->execute();



	}


	public function Crear_fichas($control_archivo, $numero_catastral, $inscripcion_catastral, $observaiones, $id_cubierta, $id_topografia, $id_acceso, $id_forma, $id_entorno, $id_mejoras_terreno,$id_tenencia_terreno, $id_propietario, $id_regimen_propiedad, $id_direccion, $id_uso_actual, $id_tipo, $id_descripcion_uso, $id_tenencias_construccion, $id_soporte, $id_techo , $id_tipo_pared, $id_acabado, $id_estado_conversacion, $id_otros_datos, $fecha_actual, $id_usuario, $id_servicios_publicos, $id_codigo_catastral, $id_croquis, $id_situacion_parcela){
		$sql = 'INSERT INTO ficha(control_archivo, numero_catastral, inscripcion_catastral, observaciones, idcubierta2, idtopografia3, idacceso3, idforma3,identorno3, idmejoras_terreno3,idtenencias_terreno3, id_propietario, idregimen_propiedad3, iddireccion5, iduso_actual3, idtipo3, iddescripcion_uso3, idtenencia_construccion3, idsoporte3, idtecho3, idtipo_pared3, idacabado3, idestado_conservacion3, idotros_datos3, fecha_ficha, idusuario2, idservicios_publicos3, idcodigo_catastral2, id_croquis, iddituacion_parcela2 ) VALUES(?,?,?,?,?, ?,?, ?,?,?,?,?,?,?,?,?,?, ?, ?,?,?,?, ?, ?,?, ?, ?, ?,?,?)';


		$ejecucion = $this->conexion->prepare($sql);
		$ejecucion->bind_param('ssssssssssssssssssssssssssssss', $control_archivo, $numero_catastral, $inscripcion_catastral, $observaiones, $id_cubierta, $id_topografia, $id_acceso,$id_forma, $id_entorno, $id_mejoras_terreno, $id_tenencia_terreno, $id_propietario, $id_regimen_propiedad, $id_direccion, $id_uso_actual, $id_tipo, $id_descripcion_uso, $id_tenencias_construccion, $id_soporte, $id_techo, $id_tipo_pared, $id_acabado, $id_estado_conversacion, $id_otros_datos, $fecha_actual, $id_usuario, $id_servicios_publicos, $id_codigo_catastral, $id_croquis, $id_situacion_parcela);
		$ejecucion->execute();





	}


	public function Consultar_ficha_especifica($id_ficha){
		$consulta = "SELECT * FROM ficha  where idficha=? ";
		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s", $id_ficha);
		$ejecucion->execute();
		$resultado = mysqli_fetch_assoc($ejecucion->get_result());

		$consulta = "SELECT Direccion.nombre_edificacion, Direccion.numero_civico, Direccion.telefono, Direccion.punto_referencia, Direccion.idedificacion2 FROM Direccion INNER JOIN ficha ON Direccion.iddireccion = ficha.iddireccion5  where ficha.idficha=? ";
		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s", $id_ficha);
		$ejecucion->execute();
		array_push($resultado , ['direccion' => mysqli_fetch_assoc($ejecucion->get_result()) ]);

		$consulta = "SELECT otros_datos.ano_construccion, otros_datos.porcentaje_refaccion , otros_datos.n_niveles, otros_datos.ano_refaccion, otros_datos.edad_efectiva, otros_datos.n_edificaciones FROM otros_datos INNER JOIN ficha ON otros_datos.idotros_datos = ficha.idotros_datos3  where ficha.idficha=? ";
		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s", $id_ficha);
		$ejecucion->execute();
		array_push($resultado , ['otros_datos' => mysqli_fetch_assoc($ejecucion->get_result()) ]);


		$consulta = "SELECT estado_federal, municipio, parroquia, ambito, sector, manzana, parcela, subparcela, nivel, unidad FROM codigo_catastral INNER JOIN ficha ON codigo_catastral.idcodigo_catastral = ficha.idcodigo_catastral2  where ficha.idficha=? ";
		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s", $id_ficha);
		$ejecucion->execute();
		array_push($resultado , ['codigo_catastral' => mysqli_fetch_assoc($ejecucion->get_result()) ]);


		$consulta = "SELECT cedula, telefono1, telefono2, correo FROM persona INNER JOIN propietarios ON persona.idpersona=propietarios.idpersona3 WHERE propietarios.idpropietarios= ?  ";


		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s", $resultado['id_propietario']);
		$ejecucion->execute();
		array_push($resultado , ['propietario' => mysqli_fetch_assoc($ejecucion->get_result()) ]);


		$consulta = "SELECT imagen, area_terreno, area_construccion FROM croquis INNER JOIN ficha ON croquis.idcroquis=ficha.id_croquis WHERE ficha.idficha= ?  ";


		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s", $id_ficha);
		$ejecucion->execute();
		array_push($resultado , ['croquis' => mysqli_fetch_assoc($ejecucion->get_result()) ]);


		/*consultando situacion parcela*/

		$consulta = "SELECT idlimites2, iddatos_elaboracion2, idcalles2 FROM situacion_parcela INNER JOIN ficha ON ficha.iddituacion_parcela2=situacion_parcela.idsituacion_parcela where ficha.idficha=? ";


		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s", $id_ficha);
		$ejecucion->execute();



		$consulta_situacion_parcela = mysqli_fetch_assoc($ejecucion->get_result());



		$consulta = "SELECT *  FROM limites  where limites.idlimites=? ";


		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s",$consulta_situacion_parcela['idlimites2']);
		$ejecucion->execute();
		$limites = mysqli_fetch_assoc($ejecucion->get_result());


		array_push($resultado , ['limites' => $limites] );


		$consulta = "SELECT *  FROM datos_elaboracion  where datos_elaboracion.iddatos_elaboracion=? ";


		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s",$consulta_situacion_parcela['iddatos_elaboracion2']);
		$ejecucion->execute();
		$limites = mysqli_fetch_assoc($ejecucion->get_result());



		array_push($resultado , ['datos_elaboracion' => $limites] );

		$consulta = "SELECT *  FROM calles  where calles.idcalles=? ";


		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s",$consulta_situacion_parcela['idcalles2']);
		$ejecucion->execute();
		$calles = mysqli_fetch_assoc($ejecucion->get_result());

		array_push($resultado , ['calles' => $calles] );
		/*ubicacion*/

		$consulta = "SELECT urbanizacion, conjunto_residencial, barrio, sector  FROM ubicacion_terreno INNER JOIN direccion ON direccion.idubicacion_terreno2=ubicacion_terreno.idubicacion_terreno where direccion.iddireccion=?";


		$ejecucion = $this->conexion->prepare($consulta);
		$ejecucion->bind_param("s",$resultado['iddireccion5']);
		$ejecucion->execute();
		$ubicacion = mysqli_fetch_assoc($ejecucion->get_result());

		array_push($resultado , ['ubicacion' => $ubicacion] );










		return $resultado;

	}

}


$fichas = new Fichas($conexion);


?>