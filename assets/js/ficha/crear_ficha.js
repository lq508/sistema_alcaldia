
class Crear_ficha{

	constructor(){
		this.pagina=0;
		this.foto_predeterminada=null;
		this.Elegir_foto();
		this.Preview_foto_predeterminada();
		this.Filtrar_por_cedula();
		this.Crear_ficha();
		this.Adelante();
		this.Agregar_propietarios();
		this.Atras();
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

	Atras(){
		let boton_adelante = document.querySelector('.boton_atras');
		boton_adelante.addEventListener('click',async ()=>{
			let datos = new FormData();

			if(this.pagina > 0){

				this.pagina= this.pagina - 7;

			}
			datos.append('inicio', this.pagina);

			let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=consultar_propietarios',{

				method:'POST',
				body:datos

			});

			let valor_json = await valor.json();

			console.log(valor_json);
			let numero_de_elementos = Object.keys(valor_json);

			let tbody = document.querySelector('tbody');
			tbody.innerHTML='';

			for(let i = 0 ; i < numero_de_elementos.length; i++){

				let tr = document.createElement('tr');
				let td_cedula = document.createElement('td');
				td_cedula.innerHTML=valor_json[i]['cedula'];

				let td_telefono_1 = document.createElement('td');
				td_telefono_1.innerHTML=valor_json[i]['telefono1'];

				let td_telefono_2 = document.createElement('td');
				td_telefono_2.innerHTML=valor_json[i]['telefono2'];

				let td_correo = document.createElement('td');
				td_correo.innerHTML=valor_json[i]['correo'];

				let td_boton_eliminar = document.createElement('td');
				td_boton_eliminar.innerHTML='Agregar'; 
				td_boton_eliminar.classList.add('boton_actualizar');

				td_boton_eliminar.addEventListener('click', ()=>{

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

	}


	Adelante(){

		let boton_adelante = document.querySelector('.boton_adelante');
		boton_adelante.addEventListener('click',async ()=>{
			let datos = new FormData();
			this.pagina+=7;
			datos.append('inicio', this.pagina);

			let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=consultar_propietarios',{

				method:'POST',
				body:datos

			});

			let valor_json = await valor.json();

			console.log(valor_json);
			let numero_de_elementos = Object.keys(valor_json);

			let tbody = document.querySelector('tbody');
			tbody.innerHTML='';

			for(let i = 0 ; i < numero_de_elementos.length; i++){

				let tr = document.createElement('tr');
				let td_cedula = document.createElement('td');
				td_cedula.innerHTML=valor_json[i]['cedula'];

				let td_telefono_1 = document.createElement('td');
				td_telefono_1.innerHTML=valor_json[i]['telefono1'];

				let td_telefono_2 = document.createElement('td');
				td_telefono_2.innerHTML=valor_json[i]['telefono2'];

				let td_correo = document.createElement('td');
				td_correo.innerHTML=valor_json[i]['correo'];

				let td_boton_eliminar = document.createElement('td');
				td_boton_eliminar.innerHTML='Agregar'; 
				td_boton_eliminar.classList.add('boton_actualizar');



				td_boton_eliminar.addEventListener('click', ()=>{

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

	async Agregar_propietarios(){

		let datos = new FormData();
		datos.append('inicio', 0);

		let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=consultar_propietarios',{

			method:'POST',
			body:datos

		});

		let valor_json = await valor.json();

		console.log(valor_json);
		let numero_de_elementos = Object.keys(valor_json);

		let tbody = document.querySelector('tbody');

		for(let i = 0 ; i < numero_de_elementos.length; i++){

			let tr = document.createElement('tr');
			let td_cedula = document.createElement('td');
			td_cedula.innerHTML=valor_json[i]['cedula'];

			let td_telefono_1 = document.createElement('td');
			td_telefono_1.innerHTML=valor_json[i]['telefono1'];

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




	}

	async 	Crear_ficha(){


		let form_content = document.querySelector('.form_content');
		
		form_content.addEventListener('submit', async (evento)=>{

			evento.preventDefault();

			

			let fecha = new Date();
			let mes_actual = fecha.getMonth() + 1;
			let hoy = new Date();
			let fecha_envio = fecha.getFullYear() + "-" + mes_actual + "-" + fecha.getDate();

			

			let cedula_propietario = document.querySelector('#cedula_propietario').value;

			alert(cedula_propietario);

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

						let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=crear',{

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

					let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=crear',{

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



}

let crear_ficha= new Crear_ficha();