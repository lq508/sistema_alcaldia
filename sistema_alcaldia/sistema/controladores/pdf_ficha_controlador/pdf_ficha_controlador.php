<?php

require('../../modelos/reportes/reportes.php');

class Pdf_ficha_controlador{
	private $reportes = null;

	public function __construct($reportes){
		$this->reportes= $reportes;



	
	}

	public function Generar_ficha(){

		$this->reportes->Generar_ficha();



	}



}


$pdf_ficha_controlador = new Pdf_ficha_controlador($reportes);

if($_GET['accion'] == 'generar_pdf_ficha'){


	$pdf_ficha_controlador->Generar_ficha();



}





?>

