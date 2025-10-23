<?php

require('../../modelos/generar_pdf/fpdf186/fpdf.php');


$pdf = new FPDF('P', 'mm', array(216, 330));

class Reportes{

	private $pdf = null;

	public function __construct($pdf){
		$this->pdf = $pdf;

	}

	


	public function Generar_ficha($datos_ficha){

		$this->pdf->AddPage();
		$this->pdf->SetFont('Arial', 'B', 7);

		$this->pdf->Cell(65, 7 ,'ADSAKPD', 1,0,'C');	
		$this->pdf->Cell(65, 7 ,'ADSAKPD', 1,0,'C');	
		$this->pdf->Cell(65, 7 ,'ADSAKPD', 1,1,'C');	
		$this->pdf->Cell(195, 7 ,'DATOS GENERALES', 1,1,'L');	
		$this->pdf->Cell(33, 7 ,'Control archivo', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(30, 7 ,'Ficha Catastral N', 1,0,'L');	
		$this->pdf->Cell(30, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(30, 7 ,'Inscripcion Catrastral N', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'', 1,1,'L');	
		$this->pdf->Cell(300, 7 ,' ', 0,1,'L');	
		$this->pdf->Cell(33, 7 ,'PRIMERA VEZ',0 ,0,'L');	
		$this->pdf->Cell(7, 7 ,'',1 ,0,'L');	
		$this->pdf->Cell(80, 7 ,'RENOVACION', 0,0,'R');	
		$this->pdf->Cell(7, 7 ,'',1 ,0,'L');	
		$this->pdf->Cell(30, 7 ,'', 0,0,'R');	
		$this->pdf->Cell(80, 7 ,'FECHA:', 1,1,'L');	

		/*codigo anterior*/
		$this->pdf->Cell(200, 7 ,'Codigo anterior', 1,1,'L');	
		$this->pdf->Cell(20, 7 ,'E.Fed', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Mun', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Prr', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Amb', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Sec', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Man', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Par', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Sbp', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Niv', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Und', 1,1,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,1,'C');	





		/*codigo actual*/
		$this->pdf->Cell(200, 7 ,'Codigo actual', 1,1,'L');	
		$this->pdf->Cell(20, 7 ,'E.Fed', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Mun', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Prr', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Amb', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Sec', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Man', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Par', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Sbp', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Niv', 1,0,'C');	
		$this->pdf->Cell(20, 7 ,'Und', 1,1,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,0,'C');	
		$this->pdf->Cell(6.67, 6.67 ,'', 1,1,'C');	
		$this->pdf->Cell(300, 7 ,'', 0,1,'L');	

		$this->pdf->Cell(200, 7 ,'Direccion del inmueble', 1,1,'L');	
		$this->pdf->SetFontSize(7);

		$this->pdf->Cell(30, 7 ,'Parroquia', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Ciudad', 1,0,'L');	

		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Localidad', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Urb', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Conj Resd', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Barrio', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Sector', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	




		$this->pdf->Cell(10, 7 ,'Av', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	
		$this->pdf->Cell(10, 7 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	




		$this->pdf->Cell(300, 7 ,'', 0,1,'L');	
		$this->pdf->Cell(10, 7 ,'Entre ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Av', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	
		$this->pdf->Cell(10, 7 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	


		$this->pdf->Cell(300, 7 ,'', 0,1,'L');	
		$this->pdf->Cell(10, 7 ,'y ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Av', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	
		$this->pdf->Cell(10, 7 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	


		
		$this->pdf->Cell(300, 7 ,'', 0,1,'L');	
		$this->pdf->Cell(12, 7 ,'Edif', 1,0,'L');	
		$this->pdf->Cell(12, 7 ,'Apto', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(12, 7 ,'Qta', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(12, 7 ,'Casa', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(12, 7 ,'Rancho ', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(12, 7 ,'CC', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(12, 7 ,'Local C.', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(12, 7 ,'Ofc', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(12, 7 ,'Otro', 1,0,'L');	
		$this->pdf->Cell(40, 7 ,' ', 1,1,'L');	




		$this->pdf->Cell(300, 7 ,'Datos del ocupante', 1,1,'L');	
		$this->pdf->Cell(200, 7 ,'Nombre y apellido', 1,0,'L');	
		$this->pdf->Cell(33, 7 ,'PN: ', 1,0,'L');	
		$this->pdf->Cell(33, 7 ,'PJ: ', 1,1,'L');	
		$this->pdf->Cell(33, 7 ,'CEDULA/RIF: ', 1,0,'L');	
		$this->pdf->Cell(33, 7 ,'Ciudad/localidad: ', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'Urb', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Barrio', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Sector', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'L');	




		$this->pdf->Cell(300, 7 ,'Datos del propietario', 0,1,'L');	
		$this->pdf->Cell(200, 7 ,'Nombre y apellido', 1,0,'L');	
		$this->pdf->Cell(33, 7 ,'PN: ', 1,0,'L');	
		$this->pdf->Cell(33, 7 ,'PJ: ', 1,1,'L');	
		$this->pdf->Cell(33, 7 ,'CEDULA/RIF: ', 1,0,'L');	
		$this->pdf->Cell(33, 7 ,'Ciudad/localidad: ', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'Urb', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Barrio', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Sector', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'L');	
		$this->pdf->Cell(20, 7 ,'Av', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	
		$this->pdf->Cell(20, 7 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	
		$this->pdf->Cell(300, 7 ,'', 0,1,'L');	


		$this->pdf->Cell(10, 7 ,'Entre ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Av', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	
		$this->pdf->Cell(10, 7 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	

		$this->pdf->Cell(300, 7 ,'', 0,1,'L');	
		$this->pdf->Cell(10, 7 ,'y ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Av', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Clle', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Tmv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Prol', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Crrt', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cjn', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Pse', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Blv', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Vda', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Esc', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Snd', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	
		$this->pdf->Cell(10, 7 ,'Tcal', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Cno', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,1,'L');	


		$this->pdf->Cell(300, 7 ,'', 0,1,'L');	
		$this->pdf->Cell(10, 7 ,'Edif', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Apto', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Qta', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Casa', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Rancho ', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'CC', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Local C.', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Ofc', 1,0,'L');	
		$this->pdf->Cell(7, 7 ,' ', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'Otro', 1,0,'L');	
		$this->pdf->Cell(59, 7 ,' ', 1,1,'L');	

		$this->pdf->Cell(250, 7 ,'Nombre', 1,0,'L');	

		$this->pdf->Cell(33, 7 ,'Numero civico', 1,1,'L');	

		$this->pdf->Cell(33, 7 ,'Telefono', 1,0,'L');	
		$this->pdf->Cell(200, 7 ,'Pto/Ref', 1,0,'L');	

		$this->pdf->Cell(33, 7 ,'Numero civico', 1,0,'L');	
		$this->pdf->AddPage();





		$this->pdf->Cell(200, 7 ,'Datos generales de construcción civico', 1,1,'C');	











		$this->pdf->Cell(80, 7 ,'Tipo', 1,0,'C');	
		$this->pdf->Cell(40, 7 ,'Descripción de uso', 1,0,'C');	
		$this->pdf->Cell(40, 7 ,'Tenencia  Construcción', 1,0,'C');	
		$this->pdf->Cell(40, 7 ,'Regimen de propiedad', 1,1,'C');	


		$this->pdf->Cell(33, 7 ,'Quinta', 1,0,'C');	
		if($datos_ficha['idtipo3'] == 1){
			$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	

		} else {

			$this->pdf->Cell(7, 7 ,'', 1,0,'C');	


		}



		$this->pdf->Cell(33, 7 ,'Local comercial', 1,0,'C');	
		
		if($datos_ficha['idtipo3'] == 12){
			$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	

		} else {

			$this->pdf->Cell(7, 7 ,'', 1,0,'C');	


		}

		$this->pdf->Cell(33, 7 ,'Unifamiliar', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Propiedad', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Municipal propio', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	



		$this->pdf->Cell(33, 7 ,'Casa-Quinta', 1,0,'C');	

		if($datos_ficha['idtipo3'] == 2){
			$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	

		} else {

			$this->pdf->Cell(7, 7 ,'', 1,0,'C');	


		}


		$this->pdf->Cell(33, 7 ,'Galpon', 1,0,'C');	

		if($datos_ficha['idtipo3'] ==13){
			$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	

		} else {

			$this->pdf->Cell(7, 7 ,'', 1,0,'C');	


		}




		$this->pdf->Cell(33, 7 ,'Bifamiliar', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Arrendamiento', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Nacional', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	



		$this->pdf->Cell(33, 7 ,'Chalet', 1,0,'C');	
		if($datos_ficha['idtipo3'] == 3){
			$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	

		} else {

			$this->pdf->Cell(7, 7 ,'', 1,0,'C');	


		}



		$this->pdf->Cell(33, 7 ,'Vaqueras', 1,0,'C');	
		if($datos_ficha['idtipo3'] == 14){
			$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	

		} else {

			$this->pdf->Cell(7, 7 ,'', 1,0,'C');	


		}

		$this->pdf->Cell(33, 7 ,'Multifamiliar', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Comodato', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Estadal', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	





		$this->pdf->Cell(33, 7 ,'Town House', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Cochineras', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Comercio al detal', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Anticresis', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Priv Individual', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	



		$this->pdf->Cell(33, 7 ,'Casa tradicional', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Corrales y Anexos', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Comercio al Mayor', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Enfiteusis', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Priv Condominio', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	



		$this->pdf->Cell(33, 7 ,'Casa Convencional', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Bebederos', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Mercado libre', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Usufructo', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Otro', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	




		$this->pdf->Cell(33, 7 ,'Casa Economica', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Comederos', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Oficinas', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Derecho de Uso', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	




		$this->pdf->Cell(33, 7 ,'Rancho', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Tanques', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Industrial', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Derecho de Habitacion', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	



		$this->pdf->Cell(33, 7 ,'Edificio', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Otro', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Servicio', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Otro', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	


		$this->pdf->Cell(33, 7 ,'Apartamento', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Agropecuario', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	



		$this->pdf->Cell(33, 7 ,'Centro comercial', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'x', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'Otro', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(33, 7 ,'', 1,0,'C');	
		$this->pdf->Cell(7, 7 ,'', 1,1,'C');	


		/*datos extructurales de construccion*/
		$this->pdf->Cell(200, 7 ,'', 0,1,'C');	
		$this->pdf->Cell(100, 7 ,'Datos generales de construccion', 1,1,'C');	


		$this->pdf->Cell(50, 7 ,'Soporte', 1,0,'C');	
		$this->pdf->Cell(50, 7 ,'Techo', 1,0,'C');	
		$this->pdf->SetY(108);	
		$this->pdf->SetX(110);	

		$this->pdf->Cell(100,14 ,'Cubierta', 1,1,'C');	
		$this->pdf->SetX(10);	
		$this->pdf->Cell(40,7 ,'Concreto armado', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');	
		$this->pdf->Cell(40,7 ,'Concreto armado', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Madeja-Teja ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Acerolit ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,1,'C');	

		
		$this->pdf->Cell(40,7 ,'Metalica', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');	
		$this->pdf->Cell(40,7 ,'Metalica', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Placa-Teja ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Palma ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,1,'C');	



		$this->pdf->Cell(40,7 ,'Madera', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');	
		$this->pdf->Cell(40,7 ,'Madera', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Platabanda ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Machihembrado ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,1,'C');	



		$this->pdf->Cell(40,7 ,'Paredes de carga', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');	
		$this->pdf->Cell(40,7 ,'Varas', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Tejas/Caña Brava ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Otro ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,1,'C');	



		$this->pdf->Cell(40,7 ,'Prefabricado', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');	
		$this->pdf->Cell(40,7 ,'Cerchas', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Asbesto  ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,' ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,1,'C');	

		$this->pdf->Cell(40,7 ,'Machones', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');	
		$this->pdf->Cell(40,7 ,'Otro', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Aluminio  ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,' ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,1,'C');	


		$this->pdf->Cell(40,7 ,'Otro', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');	
		$this->pdf->Cell(40,7 ,'', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,'Zinc  ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,0,'C');
		$this->pdf->Cell(40,7 ,' ', 1,0,'C');	
		$this->pdf->Cell(10,7 ,'', 1,1,'C');	


		$this->pdf->Cell(200, 7 ,'', 0,1,'C');	

		$this->pdf->Cell(200, 7 ,'Datos complementarios de construccion', 1,1,'L');	
		$this->pdf->Cell(100, 7 ,'Paredes', 1,0,'L');	
		$this->pdf->Cell(100, 7 ,'Estado conservacion', 1,1,'L');	
		$this->pdf->Cell(70, 7 ,'Tipo', 1,0,'L');	
		$this->pdf->Cell(30, 7 ,'Acabado', 1,1,'L');	
		$this->pdf->Cell(25, 7 ,'Bloque de Cemento', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(25, 7 ,'Vidrio', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Friso Liso', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,1,'L');	


		$this->pdf->Cell(25, 7 ,'Bloque de Arcilla', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(25, 7 ,'Madera Acerrada', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Friso Rustico', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,1,'L');



		$this->pdf->Cell(25, 7 ,'Ladrillo', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(25, 7 ,'Sin paredes', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Sin Friso', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,1,'L');	

		$this->pdf->Cell(25, 7 ,'Adobe', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(25, 7 ,'Otro', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Obra limpia', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,1,'L');	

		$this->pdf->Cell(25, 7 ,'Tapia', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(25, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'Otro', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,1,'L');	



		$this->pdf->Cell(25, 7 ,'Bahareque', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(25, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,1,'L');	


		$this->pdf->Cell(25, 7 ,'Prefabricada', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(25, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'', 1,0,'L');	
		$this->pdf->Cell(10, 7 ,'', 1,1,'L');	


		$this->pdf->SetY(192);	
		$this->pdf->SetX(110);	

		$this->pdf->Cell(80, 7 ,'Excelente', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'', 1,1,'L');	
		$this->pdf->SetX(110);	


		$this->pdf->Cell(80, 7 ,'Bueno', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'', 1,1,'L');	
		$this->pdf->SetX(110);	


		$this->pdf->Cell(80, 7 ,'Regular', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'', 1,1,'L');	


		$this->pdf->SetX(110);	

		$this->pdf->Cell(80, 7 ,'Malo', 1,0,'L');	
		$this->pdf->Cell(20, 7 ,'', 1,1,'L');	
		$this->pdf->SetX(110);	
		$this->pdf->Cell(100, 7 ,'Otros datos', 1,1,'L');	
		$this->pdf->SetX(110);	

		$this->pdf->Cell(50, 7 ,'Año de construccion', 1,0,'L');	
		$this->pdf->Cell(50, 7 ,'Año de Refaccion', 1,1,'L');	

		$this->pdf->SetX(110);	

		$this->pdf->Cell(50, 7 ,'Refaccion', 1,0,'L');	
		$this->pdf->Cell(50, 7 ,'Edad efectiva', 1,1,'L');	
		
		$this->pdf->SetX(110);	


		$this->pdf->Cell(50, 7 ,'N de niveles', 1,0,'L');	
		$this->pdf->Cell(50, 7 ,'N de edificaciones', 1,1,'L');	






















		$this->pdf->Output();

	}


}


$reportes = new Reportes($pdf);




?>