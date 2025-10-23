
<?php
require('../header.php'); 

?>


<div class='container'>



	<div class="l-form">
		<form action="" class="form form_content">
			<h1 class="form__title">Crear usuarios </h1>

			<h2>Datos personales</h2>

			<div class="form__div">
				<input type="number" required name='cedula' id='cedula' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Cedula </label>
			</div>

			<div class="form__div">
				<input type="number" required name='telefono_1' id='telefono_1' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Telefono 1 </label>
			</div>

			<div class="form__div">
				<input type="number" required name='telefono_2' id='telefono_2' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Telefono 2 </label>
			</div>

			<div class="form__div">
				<input type="email" required name='correo' id='email' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Correo </label>
			</div>








			<div class="form__div">

				<select name='id_tipo_persona_2' required class='form__input'>
					<option value="" selected> Selecciona el tipo de persona</option>
					<option value="1">Usuario</option>
					<option value="2">Propietario</option>
					<option value="3">Ocupante</option>
					<option value="4">Empleado</option>

				</select>
				<label for="" class="form__label">Descripción de persona<span style='color:red;'> *</span></label>
			</div>


			<div class="form__div">

				<select name='id_persona_tipo_2' required class='form__input'>
					<option value="" selected>  Tipo de persona</option>
					<option value="1">Natural</option>
					<option value="2">Juridica</option>
					
				</select>
				<label for="" class="form__label">  Tipo de persona <span style='color:red;'> *</span></label>
			</div>

			<div class="form__div">

				<select name='status_persona' required class='form__input'>
					<option value="" selected> Selecciona el status de la persona</option>
					<option value="1">Actual</option>
					<option value="2">Antiguo</option>
					
				</select>
				<label for="" class="form__label">Status de la persona <span style='color:red;'> *</span></label>
			</div>

			<h2>Usuario</h2>


			<div class="form__div">
				<input type="text" required name='login' id='login' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Login</label>
			</div>

			<h2>Contraseña</h2>

			<div class="form__div">
				<input type="password" required name='contrasena' id='contraseña_usuario' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Contraseña  </label>
			</div>

			<div class="form__div">
				<input type="password" required name='contrasena_verificacion' id='contraseña_usuario_verificacion' class="form__input" placeholder=" ">
				<label for=""   class="form__label">Verifica la contraseña  </label>
			</div>

			<h2>Rol del usuario </h2>


			<div class="form__div">

				<select name='rol' required class='form__input'>
					<option value="" selected> Selecciona el tipo de persona</option>
					<option value="coordinador">Cordinador</option>
					<option value="director">Director </option>
					<option value="empleado">Empleado</option>


				</select>
				<label for="" class="form__label">Tipo de persona <span style='color:red;'> *</span></label>
			</div>

			<div class="form__div">
			
			</div>
			<div class="form__div">
			
			</div>



			<input type="submit" class="form__button" value="Registrar">
















		</form>
	</div>

	
</div>

<script src='http://localhost/sistema_alcaldia/assets/js/usuarios/crear_usuarios.js'>
	
</script>


<?php

require('../footer.php');


?>
