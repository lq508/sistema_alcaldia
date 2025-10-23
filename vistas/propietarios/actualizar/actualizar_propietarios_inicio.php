<?php
require('../../header.php'); 

?>


<div class='container'>



	<div class="l-form">
		<form action="" class="form form_content">

			<div class="form__div">
				<input type="number" required name='cedula' id='cedula' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Filtrar por cedula </label>
			</div>
		</form>
		
		<div class="table_content">



			<h2>Actualizar propietarios</h2>


			<table>
				<thead>
					<tr>
						<th>Cédula</th>

						<th>Teléfono 1</th>
						<th>Teléfono 2</th>

						<th>Correo</th>
						<th>Acción</th>
					</tr>
				</thead>
				<tbody>


					<tfoot>
						<td colspan="7"></td>
					</tfoot>    
				</table>

				<div class="content-paginacion">
					<ul class="pagination">

						<div class='boton_siguiente boton_atras'>
							<
						</div>


						<div class='boton_siguiente boton_adelante'>
							>
						</div>

					</ul>
				</div>
			</div>
		</div>


	</div>

	<script src='http://localhost/sistema_alcaldia/assets/js/propietarios/actualizar_propietarios_inicio.js'>

	</script>


	<?php

	require('../../footer.php');


	?>
