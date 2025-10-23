<?php
session_start();
header("Content-type: application/json");
require "../../modelos/codigo_catastral/Codigo_catastral.php";
require "../../modelos/techos/Techos.php";
require "../../modelos/ubicacion/Ubicacion.php";
	require "../../modelos/fichas/fichas.php";

require "../../modelos/propietarios/Propietarios.php";

require "../../modelos/direccion/Direccion.php";
require "../../modelos/otros_datos/Otros_datos.php";
require "../../modelos/usuario/Usuario.php";
require "../../modelos/limites/Limites.php";
require "../../modelos/coordenadas/Coordenadas.php";
require "../../modelos/croquis/Croquis.php";
require "../../modelos/calles/Calle.php";
require "../../modelos/situacion_parcela/Situacion_parcela.php";
require "../../modelos/persona/Persona.php";
require "../../modelos/datos_elaboracion/Datos_elaboracion.php";

class Fichas_controlador{

	private $codigo_catastral = null;
	private $techos = null;
	private $ubicacion = null;
	private $fichas = null;
	private $propietarios = null;
	private $direccion = null;
	private $otros_datos = null;
	private $usuario = null;
	private $limites = null;
	private $coordenadas = null;
	private $croquis = null;
	private $calles = null;
	private $situacion_parcela= null;
	private $persona = null;
	private $datos_elaboracion = null;


	public function __construct($codigo_catastral, $techos, $ubicacion, $fichas, $propietarios, $direccion, $otros_datos, $usuario, $limites, $coordenadas, $croquis, $calles, $situacion_parcela, $persona, $datos_elaboracion){

		$this->persona=$persona;

		$this->codigo_catastral = $codigo_catastral;
		$this->techos= $techos;
		$this->ubicacion= $ubicacion;
		$this->fichas = $fichas;
		$this->propietarios = $propietarios;
		$this->direccion = $direccion;
		$this->otros_datos = $otros_datos;
		$this->usuario= $usuario;
		$this->limites= $limites;
		$this->coordenadas = $coordenadas;
		$this->croquis= $croquis;
		$this->calles= $calles;
		$this->situacion_parcela=$situacion_parcela;
		$this->datos_elaboracion= $datos_elaboracion;

	}

	public function Crear_calles($calle1 , $calle2 , $calle3 , $calle4){

		return	$this->calles->Crear_calles($calle1 , $calle2 , $calle3 , $calle4);

	}

	public function Consultar_fichas($inicio){

		return	$this->fichas->Consultar_fichas($inicio);
	}

	public function Crear_codigo_catastral($estado_federal, $municipio,
		$parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad) {

		return $this->codigo_catastral->Crear_codigo_catastral($estado_federal, $municipio,
			$parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad);


	}

	public function Crear_techos($datos_techo){

		return $this->techos->Crear_techos($datos_techo);


	}

	public function Crear_fichas($control_archivo, $numero_catastral, $inscripcion_catastral , $observaciones, $id_cubierta, $id_topografia, $id_acceso, $id_forma, $id_entorno, $id_mejoras_terreno, $id_tenencia_terreno, $id_propietario, $id_regimen_propiedad, $id_direccion, $id_uso_actual, $id_tipo, $id_descripcion_uso, $id_tenencias_construccion, $id_soporte, $id_techo, $id_tipo_pared, $id_acabado, $id_estado_conversacion, $id_otros_datos, $fecha_actual, $id_usuario, $id_servicios_publicos, $id_codigo_catastral, $id_croquis, $id_situacion_parcela){

		$this->fichas->Crear_fichas($control_archivo, $numero_catastral, $inscripcion_catastral, $observaciones, $id_cubierta, $id_topografia, $id_acceso, $id_forma, $id_entorno, $id_mejoras_terreno, $id_tenencia_terreno,$id_propietario , $id_regimen_propiedad, $id_direccion, $id_uso_actual, $id_tipo, $id_descripcion_uso, $id_tenencias_construccion, $id_soporte, $id_techo, $id_tipo_pared, $id_acabado, $id_estado_conversacion, $id_otros_datos, $fecha_actual, $id_usuario, $id_servicios_publicos, $id_codigo_catastral, $id_croquis, $id_situacion_parcela);

		$respuesta = array();
		$_SESSION['accion_sistema']='¡Registro exitoso!';

		array_push($respuesta, ["status" => true, "mensaje" => "Registro exitoso"]);
		echo json_encode($respuesta, JSON_FORCE_OBJECT);
	} 

	public function Crear_ubicacion($urbanizacion, $cojunto_residencial, $barrio, $sector){

		return $this->ubicacion->Crear_ubicacion($urbanizacion, $cojunto_residencial, $barrio, $sector);

	}

	public function Consultar_propietario_especifico($cedula_propietario){

		$propietario = $this->propietarios->Consultar_propietario_especifico($cedula_propietario);
		$id_propietario = $propietario['idpropietarios'];

		return $id_propietario;

	}

	public function Crear_direccion ($id_ubicacion_terreno , $id_edificacion, $nombre_edificacion, $numero_civico, $telefono , $punto_referencia){

		return $this->direccion->Crear_direccion($id_ubicacion_terreno , $id_edificacion, $nombre_edificacion, $numero_civico, $telefono , $punto_referencia);

	}

	public function Crear_otros_datos($ano_contruccion, $procentaje_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones){

		return $this->otros_datos-> Crear_otros_datos($ano_contruccion, $procentaje_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones);


	}

	public function Buscar_usuario($login){

		return $this->usuario->Buscar_usuario($login);

	}

	public function Crear_limites($frente , $norte , $sur , $este , $oeste){

		return $this->limites->Crear_limites($frente , $norte , $sur , $este , $oeste);

	}

	function descargarImagen($url, $carpetaDestino, $nombreArchivo = null) {
    // Validar que la URL sea válida
		if (!filter_var($url, FILTER_VALIDATE_URL)) {
			return false;
		}

    // Obtener el contenido de la imagen
		$imagenData = file_get_contents($url);

		if ($imagenData === false) {
			return false;
		}

    // Crear la carpeta si no existe
		if (!file_exists($carpetaDestino)) {
			mkdir($carpetaDestino, 0755, true);
		}

    // Determinar el nombre del archivo
		if ($nombreArchivo === null) {
			$extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
        $extension = $extension ?: 'jpg'; // Extensión por defecto
        $nombreArchivo = uniqid() . '.' . $extension;
    }
    
    // Ruta completa del archivo
    $rutaCompleta = '../../../assets' . '/' . $nombreArchivo;
    
    // Guardar la imagen
    if (file_put_contents($rutaCompleta, $imagenData)) {
    	return $rutaCompleta;
    }
    
    return false;
}


public function Crear_coordenadas($norte , $este , $huso){

	return $this->coordenadas->Crear_coordenadas($norte , $este , $huso);
}


public function Crear_croquis($imagen , $area_terreno, $area_construccion){

	return $this->croquis->Crear_croquis($imagen , $area_terreno, $area_construccion);

}


public function Consultar_ficha_especifica($id_ficha){

	return $this->fichas->Consultar_ficha_especifica($id_ficha);


}

public function Eliminar_ficha($id_ficha){

	$this->fichas->Eliminar_ficha($id_ficha);

}


public function Crear_situacion_parcela($idlimites2, $idcoordenadas2, $idcroquis, $iddatos_elaboracion2, $idcalles2){

	return $this->situacion_parcela->Crear_situacion_parcela($idlimites2, $idcoordenadas2, $idcroquis, $iddatos_elaboracion2, $idcalles2);


}

public function Buscar_persona_por_cedula($cedula){

	return $this->persona->Buscar_persona_por_cedula($cedula);

}

public function Crear_datos_elaboracion($fecha_primera_visita, $fecha_levantamiento, $id_persona){

	return  $this->datos_elaboracion->Crear_datos_elaboracion($fecha_primera_visita, $fecha_levantamiento, $id_persona);

}

public function Actualizar_fucha($control_archivo, $numero_catastral, $inscripcion_catastral, $fecha_ficha, $observaiones, $id_cubierta ,$id_topografia ,$id_servicios_publicos ,$id_acceso ,$id_forma ,$id_entorno ,$id_mejoras_terreno ,$id_tenencia_terreno ,$id_regimen_propiedad, $id_uso_actual,$id_tipo ,$id_descripcion_uso ,$id_tenencias_construccion ,$id_soporte ,$id_techo,$id_tipo_pared,$id_acabado, $id_estado_conversacion,$id_ficha){

	$this->fichas->Actualizar_fucha($control_archivo, $numero_catastral, $inscripcion_catastral, $fecha_ficha, $observaiones,$id_cubierta , $id_topografia , $id_servicios_publicos ,$id_acceso ,$id_forma , $id_entorno,$id_mejoras_terreno ,$id_tenencia_terreno ,$id_regimen_propiedad ,$id_uso_actual ,$id_tipo , $id_descripcion_uso,$id_tenencias_construccion ,$id_soporte ,$id_techo ,$id_tipo_pared,$id_acabado,$id_estado_conversacion , $id_ficha);

}


public function Actualizar_otros_datos($id, $ano_construccion, $porcentaje_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones){

	$this->otros_datos->Actualizar_otros_datos($id, $ano_construccion, $porcentaje_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones);


}

public function Actualizar_codigo_catastral($id, $estado_federal, $municipio, $parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad) {

	$this->codigo_catastral->Actualizar_codigo_catastral($id, $estado_federal, $municipio, $parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad);

}


public function Actualizar_direccion($id, $nombre_edificacion, $numero_civico, $telefono, $punto_referencia){

	$this->direccion->Actualizar_direccion($id,  $nombre_edificacion, $numero_civico, $telefono, $punto_referencia);

}

public function Consultar_situacion_parcela($id){

	return $this->situacion_parcela->Consultar_situacion_parcela($id);
}

public function Actualizar_limites($frente, $norte, $sur, $este, $oeste, $id_limites){

	$this->limites->Actualizar_limites($frente, $norte, $sur, $este, $oeste, $id_limites);
}

public function Actualizar_calles($calle1, $calle2, $calle3, $calle4, $id_calles){

	$this->calles->Actualizar_calles($calle1, $calle2, $calle3, $calle4, $id_calles);
}

public function Actualizar_datos_elaboracion($fecha_primera_visita, $fecha_levantamiento, $id_datos_elaboracion){
	$this->datos_elaboracion->Actualizar_datos_elaboracion($fecha_primera_visita, $fecha_levantamiento , $id_datos_elaboracion);

}
public function Actualizar_croquis($imagen, $area_terreno, $area_construccion, $id_croquis){

	$this->croquis->Actualizar_croquis($imagen, $area_terreno, $area_construccion, $id_croquis);

}

public function Actualizar_ubicacion($urbanizacion, $conjunto_residencial, $barrio, $sector, $id_ubicacion){
	$this->ubicacion->Actualizar_ubicacion($urbanizacion, $conjunto_residencial, $barrio, $sector, $id_ubicacion);
}

public function Consultar_direccion($id_direccion){

	return $this->direccion->Consultar_direccion($id_direccion);

}

public function Filtrar_fichas($ficha_filtrado){

	return $this->fichas->Filtrar_fichas($ficha_filtrado);


}


}



$fichas_controlador = new Fichas_controlador($codigo_catastral, $techos, $ubicacion, $fichas, $propietarios, $direccion, $otros_datos, $usuario, $limites, $coordenadas, $croquis, $calles, $situacion_parcela, $persona,  $datos_elaboracion);

if($_GET['accion'] =='consultar_fichas'){
	$inicio = $_POST['inicio'];
	$fichas = $fichas_controlador->Consultar_fichas($inicio);
	$respuesta = array();

	array_push($respuesta, $fichas);
	echo json_encode($fichas, JSON_FORCE_OBJECT);
}

if($_GET['accion'] =='filtrar_ficha'){

	$control_archivo = $_POST['control_archivo'];
	$resultado = $fichas_controlador->Filtrar_fichas($control_archivo);

	echo json_encode($resultado, JSON_FORCE_OBJECT);

}

if($_GET['accion'] =='crear'){


	

	if(!isset($_POST['foto_predeterminada'])){
		$url_imagen = $_POST['url_imagen'];
		$url_imagen_definitivo = $fichas_controlador->descargarImagen($url_imagen, 'assets', null);


	} else {

		$image = $_FILES["imagen"]["name"];
		$ruta = $_FILES["imagen"]["tmp_name"];		
		$numero = rand(1, 1000);
		$nombre_imagen = $numero . $image;
		$destino = "../../../assets/" . $numero . $image;
		copy($ruta, $destino);


	}



	

	$estado_federal = isset($_POST['estado_federal']) ? $_POST['estado_federal'] : null;
	$municipio      = isset($_POST['municipio']) ? $_POST['municipio'] : null;
	$parroquia     = isset($_POST['parroquia']) ? $_POST['parroquia'] : null;
	$ambito        = isset($_POST['ambito']) ? $_POST['ambito'] : null;
	$sector        = isset($_POST['sector']) ? $_POST['sector'] : null;
	$manzana       = isset($_POST['manzana']) ? $_POST['manzana'] : null;
	$parcela       = isset($_POST['parcela']) ? $_POST['parcela'] : null;
	$subparcela    = isset($_POST['subparcela']) ? $_POST['subparcela'] : null;
	$nivel         = isset($_POST['nivel']) ? $_POST['nivel'] : null;
	$unidad        = isset($_POST['unidad']) ? $_POST['unidad'] : null;

	$urbanizacion = $_POST['urbanizacion'];
	$conjunto_residencial = $_POST['conjunto_residencial'];
	$barrio = $_POST['barrio'];
	$sector = $_POST['sector'];
	$control_archivo = $_POST['control_archivo'];
	$numero_catastral = $_POST['numero_catastral'];
	$inscripcion_catastral = $_POST['inscripcion_catastral'];
	$observaciones = $_POST['observaciones'];
	$id_cubierta = $_POST['id_cubierta'];
	$id_topografia = $_POST['id_topografia'];
	$id_acceso = $_POST['id_acceso'];
	$id_forma = $_POST['id_forma'];
	$id_entorno= $_POST['id_entorno'];
	$id_mejoras_terreno = $_POST['id_mejoras_terreno'];
	$id_tenencia_terreno = $_POST['id_tenencia_terreno'];
	$cedula_propietario = $_POST['cedula_propietario'];
	$id_regimen_propiedad = $_POST['id_regimen_propiedad'];


	/*Datos de la direccion*/
	$id_edificacion_del_terreno = $_POST['id_edificacion_del_terreno'];
	$nombre_edificacion = $_POST['nombre_edificacion'];
	$numero_civico = $_POST['numero_civico'];
	$telefono = $_POST['telefono'];
	$punto_referencia = $_POST['punto_referencia'];

	$id_uso_actual = $_POST['id_uso_actual'];
	$id_tipo = $_POST['id_tipo'];

	$id_descripcion_uso = $_POST['id_descripcion_uso'];
	$id_tenencias_construccion = $_POST['id_tenencias_construccion']; 
	$id_regimen_propiedad = $_POST['id_regimen_propiedad'];

	$id_soporte = $_POST['id_soporte'];
	$id_techo = $_POST['id_techo'];
	$id_tipo_pared = $_POST['id_tipo_pared'];
	$id_acabado = $_POST['id_acabado'];
	$id_estado_conversacion = $_POST['id_estado_conversacion'];

	/*Otros datos*/
	$ano_construccion = $_POST['ano_construccion'];
	$porcentaje_de_refaccion = $_POST['porcentaje_de_refaccion'];
	$n_niveles = $_POST['n_niveles'];
	$ano_refaccion = $_POST['ano_refaccion'];
	$edad_efectiva = $_POST['edad_efectiva'];
	$n_edificaciones = $_POST['n_edificaciones'];
	$fecha_actual = $_POST['fecha_actual'];
	$login = $_POST['login'];
	$id_servicios_publicos = $_POST['id_servicios_publicos'];

	/*limites*/

	$frente = $_POST['frente'];
	$norte = $_POST['norte'];
	$sur = $_POST['sur'];
	$este  = $_POST['este'];
	$oeste = $_POST['oeste'];

	/*coordenadas*/
	$huso = $_POST['huso'];

	/*calles*/
	$calle1 = $_POST['calle1'];
	$calle2 = $_POST['calle2'];
	$calle3 = $_POST['calle3'];
	$calle4 = $_POST['calle4'];

	/*croquis*/

	$area_terreno = $_POST['area_terreno'];
	$area_construccion = $_POST['area_construccion'];

	/*datos elaboracion*/

	$fecha_primera_visita = $_POST['fecha_primera_visita'];
	$fecha_levantamiento = $_POST['fecha_levantamiento'];



	$id_persona = $fichas_controlador->Buscar_persona_por_cedula($cedula_propietario);
	$id_datos_elaboracion=	$fichas_controlador->Crear_datos_elaboracion($fecha_primera_visita, $fecha_levantamiento, $id_persona['idpersona']);


	$id_calles = $fichas_controlador->Crear_calles($calle1 , $calle2 , $calle3 , $calle4);

	if(!isset($_POST['foto_predeterminada'])){

		$id_croquis = $fichas_controlador->Crear_croquis($url_imagen_definitivo, $area_terreno, $area_construccion);


	} else {

		$url_imagen_definitivo = $destino;
		$id_croquis = $fichas_controlador->Crear_croquis($url_imagen_definitivo, $area_terreno, $area_construccion);


	}



	$id_limites = $fichas_controlador->Crear_limites($frente , $norte , $sur , $este , $oeste);
	$id_coordenadas = $fichas_controlador->Crear_coordenadas($norte , $este , $huso);

	$id_situacion_parcela = $fichas_controlador->Crear_situacion_parcela($id_limites, $id_coordenadas, $id_croquis, $id_datos_elaboracion, $id_calles);

	$id_propietario = $fichas_controlador->Consultar_propietario_especifico($cedula_propietario);

	$id_usuario = $fichas_controlador->Buscar_usuario($login);


	$id_codigo_catastral = $fichas_controlador->Crear_codigo_catastral($estado_federal, $municipio,
		$parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad);

	$id_ubicacion = $fichas_controlador->Crear_ubicacion($urbanizacion, $conjunto_residencial, $barrio, $sector);

	$id_direccion = $fichas_controlador->Crear_direccion($id_ubicacion , $id_edificacion_del_terreno, $nombre_edificacion, $numero_civico, $telefono , $punto_referencia);


	$id_otros_datos = $fichas_controlador->Crear_otros_datos($ano_construccion, $porcentaje_de_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones);

	$fichas_controlador->Crear_fichas($control_archivo, $numero_catastral, $inscripcion_catastral, $observaciones, $id_cubierta, $id_topografia, $id_acceso, $id_forma,$id_entorno, $id_mejoras_terreno, $id_tenencia_terreno, $id_propietario, $id_regimen_propiedad, $id_direccion, $id_uso_actual, $id_tipo, $id_descripcion_uso, $id_tenencias_construccion, $id_soporte, $id_techo, $id_tipo_pared, $id_acabado, $id_estado_conversacion, $id_otros_datos, $fecha_actual, $id_usuario, $id_servicios_publicos, $id_codigo_catastral, $id_croquis, $id_situacion_parcela);	





}

if($_GET['accion'] =='eliminar_ficha'){

	$id_ficha = $_POST['id_ficha'];
	$fichas_controlador->Eliminar_ficha($id_ficha);
	$respuesta = array();
	array_push($respuesta, ["status" => true, "mensaje" => "Ficha eliminada"]);
	$_SESSION['accion_sistema']='¡Ficha eliminada!';

	echo json_encode($respuesta, JSON_FORCE_OBJECT);


}


if($_GET['accion'] =='consultar_ficha_especifica'){


	$id_ficha = $_SESSION['id_ficha_consulta'];
	$fichas = $fichas_controlador->Consultar_ficha_especifica($id_ficha);
	echo json_encode($fichas, JSON_FORCE_OBJECT);


}



if($_GET['accion']=='almacenar_datos_ficha_consulta'){
	$_SESSION['id_ficha_consulta'] = $_POST['id_ficha']; 
	$respuesta = array();

	array_push($respuesta, ["status" => true, "mensaje" => "Almacenar ficha"]);
	echo json_encode($respuesta, JSON_FORCE_OBJECT);




}


if($_GET['accion'] =='actualizar_ficha'){

	if(!isset($_POST['foto_predeterminada'])){
		$url_imagen = $_POST['url_imagen'];
		$url_imagen_definitivo = $fichas_controlador->descargarImagen($url_imagen, 'assets', null);


	} else {

		$image = $_FILES["imagen"]["name"];
		$ruta = $_FILES["imagen"]["tmp_name"];		
		$numero = rand(1, 1000);
		$nombre_imagen = $numero . $image;
		$destino = "../../../assets/" . $numero . $image;
		copy($ruta, $destino);


	}


	$id_ficha_actualizacion = $_SESSION['id_ficha_consulta'];
	$estado_federal = isset($_POST['estado_federal']) ? $_POST['estado_federal'] : null;
	$municipio      = isset($_POST['municipio']) ? $_POST['municipio'] : null;
	$parroquia     = isset($_POST['parroquia']) ? $_POST['parroquia'] : null;
	$ambito        = isset($_POST['ambito']) ? $_POST['ambito'] : null;
	$sector        = isset($_POST['sector']) ? $_POST['sector'] : null;
	$manzana       = isset($_POST['manzana']) ? $_POST['manzana'] : null;
	$parcela       = isset($_POST['parcela']) ? $_POST['parcela'] : null;
	$subparcela    = isset($_POST['subparcela']) ? $_POST['subparcela'] : null;
	$nivel         = isset($_POST['nivel']) ? $_POST['nivel'] : null;
	$unidad        = isset($_POST['unidad']) ? $_POST['unidad'] : null;

	$urbanizacion = $_POST['urbanizacion'];
	$conjunto_residencial = $_POST['conjunto_residencial'];
	$barrio = $_POST['barrio'];
	$sector = $_POST['sector'];
	$control_archivo = $_POST['control_archivo'];
	$numero_catastral = $_POST['numero_catastral'];
	$inscripcion_catastral = $_POST['inscripcion_catastral'];
	$observaciones = $_POST['observaciones'];
	$id_cubierta = $_POST['id_cubierta'];
	$id_topografia = $_POST['id_topografia'];
	$id_acceso = $_POST['id_acceso'];
	$id_forma = $_POST['id_forma'];
	$id_entorno= $_POST['id_entorno'];
	$id_mejoras_terreno = $_POST['id_mejoras_terreno'];
	$id_tenencia_terreno = $_POST['id_tenencia_terreno'];
	$cedula_propietario = $_POST['cedula_propietario'];
	$id_regimen_propiedad = $_POST['id_regimen_propiedad'];


	/*Datos de la direccion*/
	$id_edificacion_del_terreno = $_POST['id_edificacion_del_terreno'];
	$nombre_edificacion = $_POST['nombre_edificacion'];
	$numero_civico = $_POST['numero_civico'];
	$telefono = $_POST['telefono'];
	$punto_referencia = $_POST['punto_referencia'];

	$id_uso_actual = $_POST['id_uso_actual'];
	$id_tipo = $_POST['id_tipo'];

	$id_descripcion_uso = $_POST['id_descripcion_uso'];
	$id_tenencias_construccion = $_POST['id_tenencias_construccion']; 
	$id_regimen_propiedad = $_POST['id_regimen_propiedad'];

	$id_soporte = $_POST['id_soporte'];
	$id_techo = $_POST['id_techo'];
	$id_tipo_pared = $_POST['id_tipo_pared'];
	$id_acabado = $_POST['id_acabado'];
	$id_estado_conversacion = $_POST['id_estado_conversacion'];

	/*Otros datos*/
	$ano_construccion = $_POST['ano_construccion'];
	$porcentaje_de_refaccion = $_POST['porcentaje_de_refaccion'];
	$n_niveles = $_POST['n_niveles'];
	$ano_refaccion = $_POST['ano_refaccion'];
	$edad_efectiva = $_POST['edad_efectiva'];
	$n_edificaciones = $_POST['n_edificaciones'];
	$fecha_actual = $_POST['fecha_actual'];
	$login = $_POST['login'];
	$id_servicios_publicos = $_POST['id_servicios_publicos'];

	/*limites*/

	$frente = $_POST['frente'];
	$norte = $_POST['norte'];
	$sur = $_POST['sur'];
	$este  = $_POST['este'];
	$oeste = $_POST['oeste'];

	/*coordenadas*/
	$huso = $_POST['huso'];

	/*calles*/
	$calle1 = $_POST['calle1'];
	$calle2 = $_POST['calle2'];
	$calle3 = $_POST['calle3'];
	$calle4 = $_POST['calle4'];

	/*croquis*/

	$area_terreno = $_POST['area_terreno'];
	$area_construccion = $_POST['area_construccion'];

	/*datos elaboracion*/

	$fecha_primera_visita = $_POST['fecha_primera_visita'];
	$fecha_levantamiento = $_POST['fecha_levantamiento'];

	$ficha_consultada = $fichas_controlador->Consultar_ficha_especifica($id_ficha_actualizacion);

	$fichas_controlador->Actualizar_fucha($control_archivo, $numero_catastral, $inscripcion_catastral, $fecha_actual, $observaciones,$id_cubierta ,$id_topografia ,$id_servicios_publicos, $id_acceso,$id_forma ,$id_entorno ,$id_mejoras_terreno ,$id_tenencia_terreno ,$id_regimen_propiedad ,$id_uso_actual ,$id_tipo ,$id_descripcion_uso ,$id_tenencias_construccion ,$id_soporte ,$id_techo, $id_tipo_pared, $id_estado_conversacion,$id_acabado,$id_estado_conversacion,$id_ficha_actualizacion);


	$fichas_controlador->Actualizar_otros_datos($ficha_consultada['idotros_datos3'] ,$ano_construccion, $porcentaje_de_refaccion, $n_niveles, $ano_refaccion, $edad_efectiva, $n_edificaciones);

	$fichas_controlador->Actualizar_codigo_catastral($ficha_consultada['idcodigo_catastral2'], $estado_federal, $municipio, $parroquia, $ambito, $sector, $manzana, $parcela, $subparcela, $nivel, $unidad);

	$fichas_controlador->Actualizar_direccion($ficha_consultada['iddireccion5'], $nombre_edificacion, $numero_civico, $telefono, $punto_referencia);

	$situacion_parcela_consultada= $fichas_controlador->Consultar_situacion_parcela($ficha_consultada['iddituacion_parcela2']);


	$fichas_controlador->Actualizar_limites($frente, $norte, $sur, $este, $oeste, $situacion_parcela_consultada['idlimites2']);
	$fichas_controlador->Actualizar_calles($calle1, $calle2, $calle3, $calle4, $situacion_parcela_consultada['idcalles2']);

	$fichas_controlador->Actualizar_datos_elaboracion($fecha_primera_visita, $fecha_levantamiento, $situacion_parcela_consultada['iddatos_elaboracion2']);


	if(!isset($_POST['foto_predeterminada'])){

		$id_croquis = $fichas_controlador->Actualizar_croquis($url_imagen_definitivo, $area_terreno, $area_construccion, $situacion_parcela_consultada['idcroquis2']);


	} else {

		$url_imagen_definitivo = $destino;
		$id_croquis = $fichas_controlador->Actualizar_croquis($url_imagen_definitivo, $area_terreno, $area_construccion, $situacion_parcela_consultada['idcroquis2']);


	}


	$fichas_controlador->Actualizar_croquis($url_imagen_definitivo, $area_terreno, $area_construccion, $situacion_parcela_consultada['idcroquis2']);


	$direccion_consultada = $fichas_controlador->Consultar_direccion($ficha_consultada['iddireccion5']);



	$fichas_controlador->Actualizar_ubicacion($urbanizacion, $conjunto_residencial, $barrio, $sector, $direccion_consultada['idubicacion_terreno2']);

	$respuesta = array();
	$_SESSION['accion_sistema']='¡Actualizacion exitosa!';

	array_push($respuesta, ["status" => true, "mensaje" => "¡Actualizacion exitosa!"]);
	echo json_encode($respuesta, JSON_FORCE_OBJECT);





}


?>