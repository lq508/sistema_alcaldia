<?php
session_start();

header("Content-type: application/json");
require('../../modelos/reportes/reportes.php');
require "../../modelos/fichas/fichas.php";

class Pdf_ficha_controlador{
	private $reportes = null;
	private $fichas = null;

	public function __construct($reportes, $fichas){
		$this->reportes= $reportes;
		$this->fichas = $fichas;



	
	}

	public function Consultar_ficha_especifica($id_ficha){

		return $this->fichas->Consultar_ficha_especifica($id_ficha);

	}	

	public function Generar_ficha($datis_ficha){

		$this->reportes->Generar_ficha($datis_ficha);



	}



}


$pdf_ficha_controlador = new Pdf_ficha_controlador($reportes, $fichas);

if($_GET['accion'] == 'generar_pdf_ficha'){

	$id_ficha = $_SESSION['id_ficha_consulta'];

	$ficha = $pdf_ficha_controlador->Consultar_ficha_especifica($id_ficha);

	$pdf_ficha_controlador->Generar_ficha($ficha);



}





?>

