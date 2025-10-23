

class Consultar_fichas{

	constructor(){
		this.foto_predeterminada=null;
		this.Consultar();
		this.Filtrar_por_cedula();
		this.Acttualizar_ficha();
		this.Preview_foto_predeterminada();
		this.Elegir_foto();

	}
	Elegir_foto(){

		let foto_predeterminada = document.querySelector('.foto_predeterminada');
		foto_predeterminada.addEventListener('click', (evento)=>{

			let content_maps  = document.querySelector('.content_maps ');
			content_maps.style.display='none';

			let foto_predeterminada_input= document.querySelector('.foto_predeterminada_input');
			foto_predeterminada_input.style.display='block';

			this.foto_predeterminada++;

		});


	}


	Preview_foto_predeterminada(){

		let foto_predeterminada_input = document.querySelector('.foto_predeterminada_input input');
		console.log(foto_predeterminada_input);

		foto_predeterminada_input.addEventListener('change',function (){


			let almacenado_imagen = document.querySelector('.imagen_ficha');
			let content_imagen_verificacion = document.querySelector(".content_imagen");

			if(!content_imagen_verificacion){

				let content_imagen = document.createElement("img");

				content_imagen.src = URL.createObjectURL(this.files[0]);

				content_imagen.classList.add("content_imagen");

				almacenado_imagen.appendChild(content_imagen);


			} else {
				content_imagen_verificacion.src = URL.createObjectURL(this.files[0]);

				content_imagen_verificacion.classList.add("content_imagen");






			}



		});


	}
	async Filtrar_por_cedula() {
		let cedula = document.querySelector('#cedula');
		cedula.addEventListener('input', (evento) => {

			let cedula = evento.target.value;
			let datos = new FormData();
			datos.append('cedula_propietario', cedula);
			fetch("http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=consultar_todos_por_cedula", {
				method: 'POST',
				body: datos
			}).then((valor) => {




				return valor.json();
			}).then((valor_json) => {
				let numero_de_elementos = Object.keys(valor_json);

				let tbody = document.querySelector('tbody');
				tbody.innerHTML='';

				console.log(valor_json);

				for(let i = 0 ; i < numero_de_elementos.length; i++){

					let tr = document.createElement('tr');
					let td_cedula = document.createElement('td');
					td_cedula.innerHTML=valor_json[i]['cedula'];

					let td_telefono_1 = document.createElement('td');
					td_telefono_1.innerHTML=valor_json[i]['telefono1'];

					console.log(valor_json[i]['telefono1']	); 

					let td_telefono_2 = document.createElement('td');
					td_telefono_2.innerHTML=valor_json[i]['telefono2'];

					let td_correo = document.createElement('td');
					td_correo.innerHTML=valor_json[i]['correo'];

					let td_boton_eliminar = document.createElement('td');
					td_boton_eliminar.innerHTML='Agregar'; 
					td_boton_eliminar.classList.add('boton_actualizar');


					td_boton_eliminar.addEventListener('click', (evento)=>{

						let cedula_propietario = document.querySelector('#cedula_propietario');

						cedula_propietario.value = evento.target.parentNode.children[0].innerHTML;



						let alert = document.createElement('div');
						alert.classList.add('alert');

						let boton_cierre = document.createElement('div');
						boton_cierre.innerHTML='x';
						boton_cierre.classList.add('boton_cierre');

						let mensaje_alert = document.createElement('div');
						mensaje_alert.classList.add('mensaje_alert');
						mensaje_alert.innerHTML='Propietario agregado';



						alert.append(boton_cierre);
						alert.append(mensaje_alert);

						let table_content_fichas  = document.querySelector('.table_content_fichas ');
						table_content_fichas.prepend(alert);


					} );

					


					tr.append(td_cedula);
					tr.append(td_telefono_1);
					tr.append(td_telefono_2);
					tr.append(td_correo);
					tr.append(td_boton_eliminar);
					tbody.append(tr); 

				}


			});
		});
	}


	async 	Acttualizar_ficha(){


		let form_content = document.querySelector('.form_content');
		
		form_content.addEventListener('submit', async (evento)=>{

			evento.preventDefault();

			

			let fecha = new Date();
			let mes_actual = fecha.getMonth() + 1;
			let hoy = new Date();
			let fecha_envio = fecha.getFullYear() + "-" + mes_actual + "-" + fecha.getDate();

			

			let cedula_propietario = document.querySelector('#cedula_propietario').value;

			if(!cedula_propietario){
				alert('debe selecccionar un propietario');
			} else{

				let datos = new FormData(evento.target);
				datos.append('fecha_actual', fecha_envio);

				if(!this.foto_predeterminada){
					let imagen = document.querySelector('.imagen_ficha img').src;


					if(!imagen){

						alert('Debe ubicar el croquis');

					}  else {


						datos.append('url_imagen', imagen);

						let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=actualizar_ficha',{

							method:'POST',
							body:datos


						});




						let valor_json = await valor.json();



						console.log(valor_json);

						if(valor_json[0].status){

							window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


						}




					}


				} else {

					datos.append('foto_predeterminada', true);

					let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=actualizar_ficha',{

						method:'POST',
						body:datos


					});




					let valor_json = await valor.json();



					console.log(valor_json);

					if(valor_json[0].status){

						window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


					}


				}




			}

			





		});


	}

	async Consultar(){


		let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=consultar_ficha_especifica',{

			method:'POST'
		});


		let valor_json = await valor.json();

		console.log(valor_json);

		/*urbanizacion*/

		let urbanizacion =document.querySelector('#urbanizacion');
		urbanizacion.value = valor_json[8]['ubicacion'].urbanizacion;

		let barrio =document.querySelector('#barrio');
		barrio.value = valor_json[8]['ubicacion'].barrio;


		let conjunto_residencial =document.querySelector('#conjunto_residencial');
		conjunto_residencial.value = valor_json[8]['ubicacion'].conjunto_residencial;


		

		/*calles*/

		let calle1 = document.querySelector('#calle1');
		calle1.value = valor_json[7]['calles'].calle1;

		let calle2 = document.querySelector('#calle2');
		calle2.value = valor_json[7]['calles'].calle2;

		let calle3 = document.querySelector('#calle3');
		calle3.value = valor_json[7]['calles'].calle3;

		let calle4 = document.querySelector('#calle4');
		calle4.value = valor_json[7]['calles'].calle4;



		/*limites*/


		let frente = document.querySelector('#frente');
		frente.value = valor_json[5].limites.frente;


		let norte = document.querySelector('#norte');
		norte.value = valor_json[5].limites.norte;


		let sur = document.querySelector('#sur');
		sur.value = valor_json[5].limites.sur;

		let este = document.querySelector('#este');
		este.value = valor_json[5].limites.este;


		let oeste = document.querySelector('#oeste');
		oeste.value = valor_json[5].limites.oeste;

		/*fechas */


		let fecha_primera_visita = document.querySelector('#fecha_primera_visita');
		fecha_primera_visita.value = valor_json[6].datos_elaboracion.fecha_primera_visita;

		let fecha_levantamiento = document.querySelector('#fecha_levantamiento');
		fecha_levantamiento.value = valor_json[6].datos_elaboracion.fecha_levantamiento;









		/*agregando propietario*/


		console.log(valor_json);

		let tbody = document.querySelector('tbody');

		let tr = document.createElement('tr');
		let td_cedula = document.createElement('td');
		td_cedula.innerHTML=valor_json[3].propietario.cedula;

		let td_telefono_1 = document.createElement('td');
		td_telefono_1.innerHTML=valor_json[3].propietario.telefono1;

		let td_telefono_2 = document.createElement('td');
		td_telefono_2.innerHTML=valor_json[3].propietario.telefono2;

		let td_correo = document.createElement('td');
		td_correo.innerHTML=valor_json[3].propietario.correo;

		let td_boton_eliminar = document.createElement('td');
		td_boton_eliminar.innerHTML='Agregar'; 
		td_boton_eliminar.classList.add('boton_actualizar');


		td_boton_eliminar.addEventListener('click', (evento)=>{

			let cedula_propietario = document.querySelector('#cedula_propietario');

			cedula_propietario.value = evento.target.parentNode.children[0].innerHTML;



			let alert = document.createElement('div');
			alert.classList.add('alert');

			let boton_cierre = document.createElement('div');
			boton_cierre.innerHTML='x';
			boton_cierre.classList.add('boton_cierre');

			let mensaje_alert = document.createElement('div');
			mensaje_alert.classList.add('mensaje_alert');
			mensaje_alert.innerHTML='Propietario agregado';



			alert.append(boton_cierre);
			alert.append(mensaje_alert);

			let table_content_fichas  = document.querySelector('.table_content_fichas ');
			table_content_fichas.prepend(alert);


		} );

		tr.append(td_cedula);
		tr.append(td_telefono_1);
		tr.append(td_telefono_2);
		tr.append(td_correo);
		tr.append(td_boton_eliminar);
		tbody.append(tr); 





		let area_terreno = document.querySelector('#area_terreno');
		area_terreno.value=valor_json[4].croquis.area_terreno;

		let area_construccion = document.querySelector('#area_construccion');
		area_construccion.value = valor_json[4].croquis.area_construccion;

		/*agregando imagen */


		let almacenado_imagen = document.querySelector(".imagen_ficha");
		let url_imagen =  valor_json[4].croquis.imagen;	
		almacenado_imagen.style.height='200px';
		let content_imagen = document.createElement("img");

		content_imagen.src = url_imagen;
		
		content_imagen.classList.add("content_imagen");

		almacenado_imagen.appendChild(content_imagen);




		let estado_federal = document.querySelector('#estado_federal');
		estado_federal.value = valor_json[2].codigo_catastral.estado_federal;

		let municipio = document.querySelector('#municipio');
		municipio.value = valor_json[2].codigo_catastral.municipio;

		let parroquia = document.querySelector('#parroquia');
		parroquia.value = valor_json[2].codigo_catastral.parroquia;

		let ambito = document.querySelector('#ambito');
		ambito.value = valor_json[2].codigo_catastral.ambito;


		let sector = document.querySelector('#sector');
		sector.value = valor_json[2].codigo_catastral.sector;


		let manzana = document.querySelector('#manzana');
		manzana.value = valor_json[2].codigo_catastral.manzana;

		let parcela = document.querySelector('#parcela');
		parcela.value = valor_json[2].codigo_catastral.parcela;

		let subparcela = document.querySelector('#subparcela');
		subparcela.value = valor_json[2].codigo_catastral.subparcela;

		let nivel = document.querySelector('#nivel');
		nivel.value = valor_json[2].codigo_catastral.nivel;

		let unidad = document.querySelector('#unidad');
		unidad.value = valor_json[2].codigo_catastral.unidad;



		let n_edificaciones= document.querySelector('#n_edificaciones');
		n_edificaciones.value = valor_json[1].otros_datos.n_edificaciones;

		

		let edad_efectiva= document.querySelector('#edad_efectiva');
		edad_efectiva.value = valor_json[1].otros_datos.edad_efectiva;



		let ano_refaccion= document.querySelector('#ano_refaccion');
		ano_refaccion.value = valor_json[1].otros_datos.ano_refaccion;

		let n_niveles= document.querySelector('#n_niveles');
		n_niveles.value = valor_json[1].otros_datos.n_niveles;




		let ano_construccion = document.querySelector('#ano_construccion');
		ano_construccion.value = valor_json[1].otros_datos.ano_construccion;

		let porcentaje_de_refaccion = document.querySelector('#porcentaje_de_refaccion');
		porcentaje_de_refaccion.value = valor_json[1].otros_datos.porcentaje_refaccion;


		let id_edificacion_del_terreno = document.querySelectorAll('#id_edificacion_del_terreno option');

		id_edificacion_del_terreno.forEach((valor)=>{

			if(valor.value == valor_json[0].direccion.idedificacion2 ){

				valor.selected=true;
			}


		});



		let id_cubierta = document.querySelectorAll('#id_cubierta option');


		let control_archivo = document.querySelector('#control_archivo');
		control_archivo.value= valor_json.control_archivo;


		let numero_catastral = document.querySelector('#numero_catastral');
		numero_catastral.value= valor_json.numero_catastral;

		let inscripcion_catastral = document.querySelector('#inscripcion_catastral');
		inscripcion_catastral.value= valor_json.inscripcion_catastral;

		let observaciones = document.querySelector('#observaciones');
		observaciones.value= valor_json.observaciones;






		let nombre_edificacion = document.querySelector('#nombre_edificacion');
		nombre_edificacion.value = valor_json[0].direccion.nombre_edificacion;


		let numero_civico = document.querySelector('#numero_civico');
		numero_civico.value = valor_json[0].direccion.numero_civico;


		let telefono = document.querySelector('#telefono');
		telefono.value = valor_json[0].direccion.telefono;


		let punto_referencia = document.querySelector('#punto_referencia');
		punto_referencia.value = valor_json[0].direccion.punto_referencia;








		id_cubierta.forEach((valor)=>{	

			console.log(valor);

			if(valor.value == valor_json.idcubierta2){

				valor.selected = true;

			}


		});

		let id_topografia = document.querySelectorAll('#id_topografia option');



		id_topografia.forEach((valor)=>{	

			console.log(valor);

			if(valor.value == valor_json.idtopografia3){

				valor.selected = true;

			}


		});

		let id_servicios_publicos = document.querySelectorAll('#id_servicios_publicos option');



		id_servicios_publicos.forEach((valor)=>{	

			console.log(valor);

			if(valor.value == valor_json.idservicios_publicos3){

				valor.selected = true;

			}


		});

		let id_acceso = document.querySelectorAll('#id_acceso option');



		id_acceso.forEach((valor)=>{	

			console.log(valor);

			if(valor.value == valor_json.idacceso3){

				valor.selected = true;

			}


		});

		let id_forma = document.querySelectorAll('#id_forma option');



		id_forma.forEach((valor)=>{	

			console.log(valor);

			if(valor.value == valor_json.idforma3){

				valor.selected = true;

			}


		});


		let id_entorno = document.querySelectorAll('#id_entorno option');



		id_entorno.forEach((valor)=>{	

			console.log(valor);

			if(valor.value == valor_json.identorno3){

				valor.selected = true;

			}


		});


		let id_mejoras_terreno = document.querySelectorAll('#id_mejoras_terreno option');



		id_mejoras_terreno.forEach((valor)=>{	


			if(valor.value == valor_json.idmejoras_terreno3){

				valor.selected = true;

			}


		});



		let id_tenencia_terreno = document.querySelectorAll('#id_tenencia_terreno option');



		id_tenencia_terreno.forEach((valor)=>{	


			if(valor.value == valor_json.idtenencias_terreno3){

				valor.selected = true;

			}


		});

		let id_regimen_propiedad = document.querySelectorAll('#id_regimen_propiedad option');



		id_regimen_propiedad.forEach((valor)=>{	


			if(valor.value == valor_json.idregimen_propiedad3){

				valor.selected = true;

			}


		});

		let id_uso_actual = document.querySelectorAll('#id_uso_actual option');



		id_uso_actual.forEach((valor)=>{	


			if(valor.value == valor_json.iduso_actual3){

				valor.selected = true;

			}


		});


		let id_tipo = document.querySelectorAll('#id_tipo option');



		id_tipo.forEach((valor)=>{	


			if(valor.value == valor_json.idtipo3){

				valor.selected = true;

			}


		});


		let id_descripcion_uso = document.querySelectorAll('#id_descripcion_uso option');



		id_descripcion_uso.forEach((valor)=>{	


			if(valor.value == valor_json.iddescripcion_uso3){

				valor.selected = true;

			}


		});

		let id_tenencias_construccion = document.querySelectorAll('#id_tenencias_construccion option');



		id_tenencias_construccion.forEach((valor)=>{	


			if(valor.value == valor_json.idtenencia_construccion3){

				valor.selected = true;

			}


		});



		let id_soporte = document.querySelectorAll('#id_soporte option');



		id_soporte.forEach((valor)=>{	


			if(valor.value == valor_json.idsoporte3){

				valor.selected = true;

			}


		});


		let id_techo = document.querySelectorAll('#id_techo option');



		id_techo.forEach((valor)=>{	


			if(valor.value == valor_json.idtecho3){

				valor.selected = true;

			}


		});


		let id_tipo_pared = document.querySelectorAll('#id_tipo_pared option');



		id_tipo_pared.forEach((valor)=>{	


			if(valor.value == valor_json.idtipo_pared3){

				valor.selected = true;

			}


		});


		let id_acabado = document.querySelectorAll('#id_acabado option');



		id_acabado.forEach((valor)=>{	


			if(valor.value == valor_json.idacabado3){

				valor.selected = true;

			}


		});


		
		let id_estado_conversacion = document.querySelectorAll('#id_estado_conversacion option');



		id_estado_conversacion.forEach((valor)=>{	


			if(valor.value == valor_json.idestado_conservacion3){

				valor.selected = true;

			}


		});











	}


}

let consultar_fichas = new Consultar_fichas();