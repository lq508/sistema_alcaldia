<?php

require('../../modelos/generar_pdf/fpdf186/fpdf.php');
$orientation = 'P'

  $ancho_oficio = 216;  // mm
    $alto_oficio = 330;   // mm
    
    $pdf = new FPDF($orientation, 'mm', array($ancho_oficio, $alto_oficio));

class Reportes{

	private $pdf = null;

	public function __construct($pdf){
		$this->pdf = $pdf;

	}

	


	public function Generar_ficha(){

		$this->pdf->AddPage();
		$this->pdf->SetFont('Arial', 'B', 15);

		$this->pdf->Cell(100, 30 ,'ADSAKPD', 1,0,'C');	
		$this->pdf->Cell(100, 30 ,'ADSAKPD', 1,0,'C');	
		$this->pdf->Cell(100, 30 ,'ADSAKPD', 1,1,'C');	
		$this->pdf->Cell(300, 10 ,'DATOS GENERALES', 1,1,'L');	
		$this->pdf->Cell(50, 10 ,'Control archivo', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(70, 10 ,'Ficha Catastral N', 1,0,'L');	
		$this->pdf->Cell(70, 10 ,'', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'L');	
		$this->pdf->Cell(70, 10 ,'Inscripcion Catrastral N', 1,0,'L');	
		$this->pdf->Cell(20, 10 ,'', 1,1,'L');	
		$this->pdf->Cell(300, 10 ,' ', 0,1,'L');	
		$this->pdf->Cell(50, 10 ,'PRIMERA VEZ',0 ,0,'L');	
		$this->pdf->Cell(10, 10 ,'',1 ,0,'L');	
		$this->pdf->Cell(80, 10 ,'RENOVACION', 0,0,'R');	
		$this->pdf->Cell(10, 10 ,'',1 ,0,'L');	
		$this->pdf->Cell(70, 10 ,'', 0,0,'R');	
		$this->pdf->Cell(80, 10 ,'FECHA:', 1,1,'L');	

		/*codigo anterior*/
		$this->pdf->Cell(300, 10 ,'Codigo anterior', 1,1,'L');	
		$this->pdf->Cell(30, 10 ,'E.Fed', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Mun', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Prr', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Amb', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Sec', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Man', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Par', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Sbp', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Niv', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Und', 1,1,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,1,'C');	



		/*codigo actual*/
		$this->pdf->Cell(300, 10 ,'Codigo actual', 1,1,'L');	
		$this->pdf->Cell(30, 10 ,'E.Fed', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Mun', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Prr', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Amb', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Sec', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Man', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Par', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Sbp', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Niv', 1,0,'C');	
		$this->pdf->Cell(30, 10 ,'Und', 1,1,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'C');	
		$this->pdf->Cell(10, 10 ,'', 1,1,'C');
		$this->pdf->Cell(300, 10 ,'', 0,1,'L');	

		$this->pdf->Cell(300, 10 ,'Direccion del inmueble', 1,1,'L');	
		$this->pdf->SetFontSize(10);

		$this->pdf->Cell(70, 10 ,'Parroquia', 1,0,'L');	
		$this->pdf->Cell(30, 10 ,'Ciudad', 1,0,'L');	

		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(30, 10 ,'Localidad', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 10 ,'Urb', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(30, 10 ,'Conj Resd', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(30, 10 ,'Barrio', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(30, 10 ,'Sector', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	
		$this->pdf->Cell(15, 10 ,'Av', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	
		$this->pdf->Cell(15, 10 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	




		$this->pdf->Cell(300, 10 ,'', 0,1,'L');	
		$this->pdf->Cell(15, 10 ,'Entre ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Av', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	
		$this->pdf->Cell(15, 10 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	


		$this->pdf->Cell(300, 10 ,'', 0,1,'L');	
		$this->pdf->Cell(15, 10 ,'y ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Av', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	
		$this->pdf->Cell(15, 10 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	




		$this->pdf->Cell(300, 10 ,'', 0,1,'L');	
		$this->pdf->Cell(15, 10 ,'Edif', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Apto', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Qta', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Casa', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Rancho ', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'CC', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Local C.', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Ofc', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Otro', 1,0,'L');	
		$this->pdf->Cell(90, 10 ,' ', 1,1,'L');	



		$this->pdf->Cell(300, 10 ,'Datos del ocupante', 1,1,'L');	
		$this->pdf->Cell(200, 10 ,'Nombre y apellido', 1,0,'L');	
		$this->pdf->Cell(50, 10 ,'PN: ', 1,0,'L');	
		$this->pdf->Cell(50, 10 ,'PJ: ', 1,1,'L');	
		$this->pdf->Cell(50, 10 ,'CEDULA/RIF: ', 1,0,'L');	
		$this->pdf->Cell(50, 10 ,'Ciudad/localidad: ', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'Urb', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 10 ,'Barrio', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 10 ,'Sector', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'', 1,1,'L');	




		$this->pdf->Cell(300, 10 ,'Datos del propietario', 0,1,'L');	
		$this->pdf->Cell(200, 10 ,'Nombre y apellido', 1,0,'L');	
		$this->pdf->Cell(50, 10 ,'PN: ', 1,0,'L');	
		$this->pdf->Cell(50, 10 ,'PJ: ', 1,1,'L');	
		$this->pdf->Cell(50, 10 ,'CEDULA/RIF: ', 1,0,'L');	
		$this->pdf->Cell(50, 10 ,'Ciudad/localidad: ', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'Urb', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 10 ,'Barrio', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 10 ,'Sector', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,'', 1,1,'L');	
		$this->pdf->Cell(15, 10 ,'Av', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	
		$this->pdf->Cell(15, 10 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	
		$this->pdf->Cell(300, 10 ,'', 0,1,'L');	


		$this->pdf->Cell(15, 10 ,'Entre ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Av', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	
		$this->pdf->Cell(15, 10 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	


		$this->pdf->Cell(300, 10 ,'', 0,1,'L');	
		$this->pdf->Cell(15, 10 ,'y ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Av', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	
		$this->pdf->Cell(15, 10 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,1,'L');	




		$this->pdf->Cell(300, 10 ,'', 0,1,'L');	
		$this->pdf->Cell(15, 10 ,'Edif', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Apto', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Qta', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Casa', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Rancho ', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'CC', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Local C.', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Ofc', 1,0,'L');	
		$this->pdf->Cell(10, 10 ,' ', 1,0,'L');	
		$this->pdf->Cell(15, 10 ,'Otro', 1,0,'L');	
		$this->pdf->Cell(90, 10 ,' ', 1,1,'L');	

		$this->pdf->Cell(250, 10 ,'Nombre', 1,0,'L');	

		$this->pdf->Cell(50, 10 ,'Numero civico', 1,1,'L');	

		$this->pdf->Cell(50, 10 ,'Telefono', 1,0,'L');	
		$this->pdf->Cell(200, 10 ,'Pto/Ref', 1,0,'L');	

		$this->pdf->Cell(50, 10 ,'Numero civico', 1,0,'L');	

		$this->pdf->Output();

	}


}


$reportes = new Reportes($pdf);




?>