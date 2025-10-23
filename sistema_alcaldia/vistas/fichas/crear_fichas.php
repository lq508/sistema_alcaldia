
<?php
require('../header.php'); 

?>


<div class='container'>


	<link href="https://js.radar.com/v4.5.3/radar.css" rel="stylesheet">
	<script src="https://js.radar.com/v4.5.3/radar.min.js"></script>
</head>



<div class="l-form "  >







	<form action="" class="form form_content" enctype="multipart/form-data">
		<input type="text" style="display: none;" value="<?php echo $_SESSION['login']?>" name="login">

		<h1 class="form__title">Crear fichas </h1>

		<div class="form__div filtro_cedula_fichas">
			<input type="number"  name='cedula' id='cedula' class="form__input" placeholder=" ">
			<label for=""   class="form__label">Filtrar por cedula </label>
		</div>


		<div class="table_content_fichas table_content">
			<h2>Selecciona un  propietario</h2>
			<input type="" name="cedula_propietario" id='cedula_propietario' style='display: none;'>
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

			<h2>Dirección</h2>


			<div class="form__div">
				<input type="text" required name='estado_federal' id='estado_federal' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Estado federal </label>
			</div>

			<div class="form__div">
				<input type="text" required name='municipio' id='municipio' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Municipio </label>
			</div>

			<div class="form__div">
				<input type="text" required name='parroquia' id='parroquia' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Parroquia </label>
			</div>




			<h2>Codigo catastral</h2>

			<div class="form__div">
				<input type="text" required name='estado_federal' id='estado_federal' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Estado federal </label>
			</div>

			<div class="form__div">
				<input type="text" required name='municipio' id='municipio' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Municipio </label>
			</div>

			<div class="form__div">
				<input type="text" required name='parroquia' id='parroquia' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Parroquia </label>
			</div>

			<div class="form__div">
				<input type="text" required name='ambito' id='ambito' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Ambito </label>
			</div>

			<div class="form__div">
				<input type="text" required name='sector' id='sector' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Sector </label>
			</div>

			<div class="form__div">
				<input type="text" required name='manzana' id='manzana' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Manzana </label>
			</div>

			<div class="form__div">
				<input type="text" required name='parcela' id='parcela' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Parcela </label>
			</div>



			<div class="form__div">
				<input type="text" required name='subparcela' id='subparcela' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Sub parcela </label>
			</div>

			<div class="form__div">
				<input type="text" required name='nivel' id='nivel' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Nivel </label>
			</div>

			<div class="form__div">
				<input type="text" required name='unidad' id='unidad' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Unidad </label>
			</div>


			<h2>Ubicación</h2>

			<div class="form__div">
				<input type="text" required name='urbanizacion'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Urbanización </label>
			</div>
			<div class="form__div">
				<input type="text" required name='conjunto_residencial'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Conjunto residencial </label>
			</div>

			<div class="form__div">
				<input type="text" required name='barrio'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Barrio </label>
			</div>

			<div class="form__div">
				<input type="text" required name='sector'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Sector </label>
			</div>


			<h2>Datos de la ficha</h2>

			<div class="form__div">
				<input type="text" required name='control_archivo'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Control de archivo </label>
			</div>

			<div class="form__div">
				<input type="text" required name='numero_catastral'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Numero catastral </label>
			</div>

			<div class="form__div">
				<input type="text" required name='inscripcion_catastral'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Inscripción catastral </label>
			</div>

			<div class="form__div">
				<input type="text" required name='observaciones'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Observaciones </label>
			</div>

			<h2>Direccion </h2>

			<div class="form__div">

				<select name='id_edificacion_del_terreno' required class='form__input'>
					<option value="" selected> Selecciona la cubierta</option>
					<option value="1">Edificio</option>
					<option value="2">Apartamento</option>
					<option value="3">Quinta</option>
					<option value="4">Casa</option>
					<option value="5">Centro comercial</option>
					<option value="6">Local comercial</option>
					<option value="7">Oficina</option>


				</select>
				<label for="" class="form__label">Datos de la edificacion del terreno <span style='color:red;'> *</span></label>
			</div>

			<div class="form__div">
				<input type="text" required name='nombre_edificacion'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Nombre edificación </label>
			</div>

			<div class="form__div">
				<input type="number" required name='numero_civico'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Numero civico </label>
			</div>

			<div class="form__div">
				<input type="number" required name='telefono'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Telefono </label>
			</div>

			<div class="form__div">
				<input type="text" required name='punto_referencia'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Punto de referencia	 </label>
			</div>


			<h2>Situacion parcela</h2>



			<div class="form__div ">

				<input type="text" required name='frente'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Frente	 </label>

			</div>

			<div class="form__div ">

				<input type="text" required name='norte'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Norte	 </label>

			</div>

			<div class="form__div ">

				<input type="text" required name='sur'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Sur	 </label>

			</div>

			<div class="form__div ">

				<input type="text" required name='este'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Este	 </label>

			</div>

			<div class="form__div ">

				<input type="text" required name='oeste'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Oeste	 </label>

			</div>

			<div class="form__div ">

				<input type="text" required name='huso'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Huso	 </label>

			</div>

			<h2>Calles</h2>
			<div class="form__div ">

				<input type="text" required name='calle1'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Calle 1	 </label>

			</div>

			<div class="form__div ">

				<input type="text" required name='calle2'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Calle 2	 </label>

			</div>

			<div class="form__div ">

				<input type="text" required name='calle3'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Calle 3	 </label>

			</div>


			<div class="form__div ">

				<input type="text" required name='calle4'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Calle 4	 </label>

			</div>

			<h2>Datos de elaboración</h2>

			<div class="form__div ">

				<input type="date" required name='fecha_primera_visita'  class="form__input" placeholder=" ">
				<label for=""   class="form__label"> Primera visita	 </label>

			</div>


			<div class="form__div ">

				<input type="date" required name='fecha_levantamiento'  class="form__input" placeholder=" ">
				<label for=""   class="form__label"> Fecha de levantamiento	 </label>

			</div>



			<h2>Datos del croquis</h2>

			<div class="form__div ">

				<input type="text" required name='area_terreno'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Area terreno	 </label>

			</div>


			<div class="form__div ">

				<input type="text" required name='area_construccion'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Area construccion	 </label>

			</div>
				<div class="form__div">
				
			</div>



			<div class="form__div">
					<input type="button"  required name='area_construccion'  class="form__input foto_predeterminada" value="Elegir una foto del sistema">
					
			</div>



			<div class="form__div imagen_ficha">

				
			</div>

			<div class="form__div content_maps ">

				<div class="controls" aria-label="Controles del mapa y croquis">
					<label for="input-coords">Ingresar coordenadas (lat,lng):</label>
					<input type="text" id="input-coords" aria-describedby="coords-help" />
					<button id="btn-centrar" aria-label="Centrar mapa en coordenadas" type="button">
						<span class="material-icons" aria-hidden="true">my_location</span> Centrar
					</button>
					
					<button id="btn-limpiar " aria-label="Borrar croquis" class='generar_capture' type="button">
						<span class="material-icons" aria-hidden="true">delete</span> Generar captura
					</button>
				</div>
				<div id="map" role="region" aria-label="Mapa de Google para croquis"></div>
			

			</div>

			<div class="form__div  foto_predeterminada_input" style='display: none;'>

				<input type="file" required name='imagen'  class="form__input" placeholder=" ">
				<label for=""   class="form__label">Imagen predeterminada	 </label>

			</div>







			<h2>Cubierta</h2>

			<div class="form__div">

				<select name='id_cubierta' required class='form__input'>
					<option value="" selected> Selecciona la cubierta</option>
					<option value="1"> Madera- Teja</option>
					<option value="2"> Placa - Teja</option>
					<option value="3">Platabanda</option>
					<option value="4"> Tejas/Caña Brava</option>
					<option value="5"> Asbesto</option>
					<option value="6"> Aluminio</option>
					<option value="7"> Zinc</option>
					<option value="8"> Acerolit</option>
					<option value="9"> Palma</option>
					<option value="10"> Machimbrado</option>
					<option value="11"> Otro</option>

				</select>
				<label for="" class="form__label">Datos de la cubierta <span style='color:red;'> *</span></label>
			</div>


			<h2>Topografia</h2>
			<div class="form__div">

				<select name='id_topografia' required class='form__input'>
					<option value="" selected> Selecciona la topografia</option>
					<option value="1">Plano</option>
					<option value="2">Sobre nivel</option>
					<option value="3">Bajo nivel</option>
					<option value="4">Corte</option>
					<option value="5">Relleno</option>
					<option value="6">Inclinado </option>
					<option value="7">Irregular</option>

				</select>
				<label for="" class="form__label">Datos de la topografia <span style='color:red;'> *</span></label>
			</div>

			<h2>Servicios publicos</h2>
			<div class="form__div">

				<select name='id_servicios_publicos' required class='form__input'>
					<option value="" selected> Selecciona el servicio publico</option>
					<option value="1">Acueducto</option>
					<option value="2">Cloacas</option>
					<option value="3">Drenaje artificial</option>
					<option value="4">Electricidad residencial</option>
					<option value="5">Electricidad industrial</option>
					<option value="6">Alumbrado publico</option>
					<option value="7">Vialidad</option>
					<option value="8">Pavimento</option>
					<option value="9">Acera</option>
					<option value="10">Transporte</option>
					<option value="11">Telefono</option>
					<option value="12">Cobertura celular</option>
					<option value="13">Cable TV</option>
					<option value="14">Correos y telegrafo</option>
					<option value="15">Gas</option>
					<option value="16">Aseo</option>
					<option value="17">Escuelas</option>
					<option value="18">Medicaturas</option>
					<option value="19">Riego</option>
					<option value="20">Otro</option>

				</select>
				<label for="" class="form__label">Datos de la topografia <span style='color:red;'> *</span></label>
			</div>

			<h2>Acceso</h2>
			<div class="form__div">

				<select name='id_acceso' required class='form__input'>
					<option value="id_acceso" selected> Selecciona el acceso</option>
					<option value="1">Calle pavimentada</option>
					<option value="2">Calle engrazonada</option>
					<option value="3">Calle de la tierra</option>
					<option value="4">Escalera de pavimento</option>
					<option value="5">Escalera tierra</option>
					<option value="6">Otro </option>

				</select>
				<label for="" class="form__label">Datos del acceso <span style='color:red;'> *</span></label>
			</div>

			<h2>Forma</h2>
			<div class="form__div">

				<select name='id_forma' required class='form__input'>
					<option value="" selected> Selecciona el acceso</option>
					<option value="1">Regular</option>
					<option value="2">Irregular</option>
					<option value="3">Muy irregular</option>


				</select>
				<label for="" class="form__label">Datos de la forma <span style='color:red;'> *</span></label>
			</div>


			<h2>Entorno</h2>
			<div class="form__div">

				<select name='id_entorno' required class='form__input'>
					<option value="" selected> Selecciona el entorno</option>
					<option value="1">Zona urbanizada</option>
					<option value="2">Zona no urbanizada</option>
					<option value="3">Rio/quebrada</option>
					<option value="4">Barranco/talud</option>
					<option value="5">Otro</option>


				</select>
				<label for="" class="form__label">Datos del entorno <span style='color:red;'> *</span></label>
			</div>

			<h2>Mejoras terreno</h2>
			<div class="form__div">

				<select name='id_mejoras_terreno' required class='form__input'>
					<option value="" selected> Selecciona el entorno</option>
					<option value="1">Muro de contención</option>
					<option value="2">Nivelacion</option>
					<option value="3">Cercado</option>
					<option value="4">Pozo septico</option>
					<option value="5">Lagunas artificiales</option>
					<option value="6">Otro</option>


				</select>
				<label for="" class="form__label">Datos de las mejoras <span style='color:red;'> *</span></label>
			</div>

			<h2>Tenencias terreno </h2>
			<div class="form__div">

				<select name='id_tenencia_terreno' required class='form__input'>
					<option value="" selected> Selecciona la tenencias del terreno</option>
					<option value="1">Propiedad</option>
					<option value="2">Arrendamiento</option>
					<option value="3">Comodato</option>
					<option value="4">Anticresis</option>
					<option value="5">Enfiteusis</option>
					<option value="6">Usufructo</option>
					<option value="7">Derechos de uso</option>

					<option value="8">Derechos de la habitacion</option>
					<option value="9">Otros/tejidos</option>

				</select>
				<label for="" class="form__label">Datos del entorno <span style='color:red;'> *</span></label>
			</div>

			<h2>Regimen de propiedad </h2>

			<div class="form__div">

				<select name='id_tenencia_terreno' required class='form__input'>
					<option value="" selected> Selecciona el regimen de propiedad</option>
					<option value="1">Ejido</option>
					<option value="2">Municipal propio</option>
					<option value="3">Nacional</option>
					<option value="4">Baldio</option>
					<option value="5">Estadal</option>
					<option value="6">Privado individual</option>
					<option value="7">Privado condominio</option>

					<option value="8">Otro</option>

				</select>
				<label for="" class="form__label">Datos del entorno <span style='color:red;'> *</span></label>
			</div>

			<h2>Uso actual </h2>
			<div class="form__div">

				<select name='id_uso_actual' required class='form__input'>
					<option value="" selected> Selecciona la uso actual</option>
					<option value="1">Residencial</option>
					<option value="2">Comercial</option>
					<option value="3">Industrial</option>
					<option value="4">Recreativo/Deportivo</option>
					<option value="5">Asitencial/Salud</option>
					<option value="6">Educacional</option>
					<option value="7">Turistico</option>

					<option value="8">Social/Cultural</option>
					<option value="9">Gubernamental/Institucional</option>
					<option value="10">Religioso</option>
					<option value="11">Pesquero</option>
					<option value="12">Agroindustrial</option>
					<option value="13">Agroforestal</option>
					<option value="14">Agricola</option>
					<option value="15">Pecuario</option>
					<option value="16">Forestal</option>
					<option value="17">Minero</option>
					<option value="18">Sin uso</option>
					<option value="19">Otro</option>

				</select>
				<label for="" class="form__label">Datos del uso actual <span style='color:red;'> *</span></label>
			</div>
			<h2>Tipo </h2>


			<div class="form__div">

				<select name='id_tipo' required class='form__input'>
					<option value="" selected> Selecciona el tipo</option>
					<option value="1">Quinta</option>
					<option value="2">Casa - Quinta</option>
					<option value="3">Chalet</option>
					<option value="4">Town House</option>
					<option value="5">Casa Tradicional</option>
					<option value="6">Casa Convencional</option>
					<option value="7">Casa Económica</option>
					<option value="8">Rancho</option>
					<option value="9">Edificio</option>
					<option value="10">Apartamento</option>
					<option value="11">Centro Comercial</option>
					<option value="12">Local Comercial</option>
					<option value="13">Galpón</option>
					<option value="14">Vaqueras</option>
					<option value="15">Cochineras</option>
					<option value="16">Corrales y Anexos</option>
					<option value="17">Bebederos</option>
					<option value="18">Comederos</option>
					<option value="19">Tanques</option>
					<option value="20">Otro</option>

				</select>
				<label for="" class="form__label">Datos del tipo <span style='color:red;'> *</span></label>
			</div>


			<h2>Descripción del uso </h2>


			<div class="form__div">

				<select name='id_descripcion_uso' required class='form__input'>
					<option value="">-- Seleccione una opción --</option>
					<option value="1">Unifamiliar</option>
					<option value="2">Difamiliar</option>
					<option value="3">Multifamiliar</option>
					<option value="4">Comercio al Detal</option>
					<option value="5">Comercio al Mayor</option>
					<option value="6">Mercado Libre</option>
					<option value="7">Oficinas</option>
					<option value="8">Industrial</option>
					<option value="9">Servicio</option>
					<option value="10">Agropecuario</option>
					<option value="11">Otro</option>

				</select>
				<label for="" class="form__label">Datos de la descripción del uso <span style='color:red;'> *</span></label>
			</div>

			<h2>Tenencia de  construcción </h2>


			<div class="form__div">

				<select name='id_tenencias_construccion' required class='form__input'>
					<option value="">-- Seleccione una opción --</option>
					<option value="1">Propiedad</option>
					<option value="2">Arrendamiento</option>
					<option value="3">Comodato</option>
					<option value="4">Anticresis</option>
					<option value="5">Enfileusis</option>
					<option value="6">Usufructo</option>
					<option value="7">Derecho de Uso</option>
					<option value="8">Derecho de Habitación</option>
					<option value="9">Otro</option>

				</select>
				<label for="" class="form__label">Datos de la tenencia de construcción <span style='color:red;'> *</span></label>
			</div>


			<h2>Regimen de propiedad </h2>


			<div class="form__div">

				<select name='id_regimen_propiedad' required class='form__input'>
					<option value="">-- Seleccione una opción --</option>
					<option value="1">Propiedad</option>
					<option value="2">Arrendamiento</option>
					<option value="3">Comodato</option>
					<option value="4">Anticresis</option>
					<option value="5">Enfileusis</option>
					<option value="6">Usufructo</option>
					<option value="7">Derecho de Uso</option>
					<option value="8">Derecho de Habitación</option>
					<option value="9">Otro</option>

				</select>
				<label for="" class="form__label">Datos del regimen de propiedad <span style='color:red;'> *</span></label>
			</div>


			<h2>Soporte </h2>


			<div class="form__div">

				<select name='id_soporte' required class='form__input'>
					<option value="">-- Seleccione una opción --</option>
					<option value="1">Concreto Armado</option>
					<option value="2">Metalica</option>
					<option value="3">Madera </option>
					<option value="4">Paredes de carga</option>
					<option value="5">Prefabricado</option>
					<option value="6">Machones</option>
					<option value="7">Otro</option>


				</select>
				<label for="" class="form__label">Datos del soporte <span style='color:red;'> *</span></label>
			</div>


			<h2>Techo </h2>


			<div class="form__div">

				<select name='id_techo' required class='form__input'>
					<option value="">-- Seleccione una opción --</option>
					<option value="1">Concreto Armado</option>
					<option value="2">Metalica</option>
					<option value="3">Madera </option>
					<option value="4">Varas</option>
					<option value="5">Cerchas</option>
					<option value="6">Otro</option>


				</select>
				<label for="" class="form__label">Datos del soporte <span style='color:red;'> *</span></label>
			</div>


			<h2>Tipo de pared </h2>


			<div class="form__div">

				<select name='id_tipo_pared' required class='form__input'>
					<option value="">-- Seleccione una opción --</option>
					<option value="1">Bloque de Cemento</option>
					<option value="2">Bloque de Arcilla</option>
					<option value="3">Ladrillo</option>
					<option value="4">Adobe</option>
					<option value="5">Tapia</option>
					<option value="6">Bahareque</option>
					<option value="7">Prefabricada</option>
					<option value="8">Vidrio</option>
					<option value="9">Madera Aserrada</option>
					<option value="10">Sin Paredes</option>
					<option value="11">Otro</option>



				</select>
				<label for="" class="form__label">Datos del soporte <span style='color:red;'> *</span></label>
			</div>

			<h2>Acabado </h2>


			<div class="form__div">

				<select name='id_acabado' required class='form__input'>
					<option value="">-- Seleccione una opción --</option>
					<option value="1">Friso Liso</option>
					<option value="2">Friso Rustico</option>
					<option value="3">Sin friso</option>
					<option value="4">Obra limpia</option>
					<option value="5">Otro</option>



				</select>
				<label for="" class="form__label">Datos del soporte <span style='color:red;'> *</span></label>
			</div>


			<h2>Estado conservación </h2>


			<div class="form__div">

				<select name='id_estado_conversacion' required class='form__input'>
					<option value="">-- Seleccione una opción --</option>
					<option value="1">Excelente</option>
					<option value="2">Bueno</option>
					<option value="3">Regular</option>
					<option value="4">Malo</option>



				</select>
				<label for="" class="form__label">Datos del soporte <span style='color:red;'> *</span></label>
			</div>

			<h2>Otros datos </h2>


			<div class="form__div">
				<input type="text" required name='ano_construccion'  class="form__input" placeholder=" ">
				<label for=""   class="form__label"> año de construcción </label>
			</div>



			<div class="form__div">
				<input type="text" required name='porcentaje_de_refaccion'  class="form__input" placeholder=" ">
				<label for=""   class="form__label"> porcentaje de refacción </label>
			</div>

			<div class="form__div">
				<input type="text" required name='n_niveles'  class="form__input" placeholder=" ">
				<label for=""   class="form__label"> n niveles </label>
			</div>

			<div class="form__div">
				<input type="text" required name='ano_refaccion'  class="form__input" placeholder=" ">
				<label for=""   class="form__label"> año de refacción </label>
			</div>


			<div class="form__div">
				<input type="text" required name='edad_efectiva'  class="form__input" placeholder=" ">
				<label for=""   class="form__label"> edad efectiva </label>
			</div>

			<div class="form__div">
				<input type="text" required name='n_edificaciones'  class="form__input" placeholder=" ">
				<label for=""   class="form__label"> numero de edificaciones </label>
			</div>








			<input type="submit" class="form__button" value="Registrar">
		</form>



	</div>

	<script src='http://localhost/sistema_alcaldia/assets/js/ficha/crear_ficha.js'>

	</script>

	<script src='http://localhost/sistema_alcaldia/assets/js/ficha/google_maps.js'>

	</script>





	<script async defer
	src="https://maps.googleapis.com/maps/api/js?callback=inicializarMapa&libraries=drawing"
	></script>

	<?php

	require('../footer.php');


	?>
