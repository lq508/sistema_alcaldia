

class Eliminar_propietarios_inicio{

	constructor(){
		this.Consultar_propietarios();
		this.pagina=0;
		this.Adelante();
		this.Atras();	
		this.Filtrar_por_cedula();

		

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
					td_boton_eliminar.innerHTML='Eliminar'; 
					td_boton_eliminar.classList.add('boton_elimnar');


					td_boton_eliminar.addEventListener('click',async (evento)=>{

						let cedula_propietario = evento.target.parentNode.children[0].innerHTML;

						let datos = new FormData();
						datos.append('cedula_propietario', cedula_propietario);

						let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=eliminar', {
							method:'POST',
							body:datos


						});

						let valor_json = await valor.json();



						if(valor_json[0].status){

							window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


						}








						console.log(valor_json);



					});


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
				td_boton_eliminar.innerHTML='Eliminar'; 
				td_boton_eliminar.classList.add('boton_elimnar');


				td_boton_eliminar.addEventListener('click',async (evento)=>{

					let cedula_propietario = evento.target.parentNode.children[0].innerHTML;

					let datos = new FormData();
					datos.append('cedula_propietario', cedula_propietario);

					let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=eliminar', {
						method:'POST',
						body:datos


					});

					let valor_json = await valor.json();


					
					if(valor_json[0].status){

						window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


					}






					

					console.log(valor_json);



				});


				tr.append(td_cedula);
				tr.append(td_telefono_1);
				tr.append(td_telefono_2);
				tr.append(td_correo);
				tr.append(td_boton_eliminar);
				tbody.append(tr); 

			}


		});

	}

	async Consultar_propietarios(){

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
			td_boton_eliminar.innerHTML='Eliminar'; 
			td_boton_eliminar.classList.add('boton_elimnar');


			td_boton_eliminar.addEventListener('click',async (evento)=>{

				let cedula_propietario = evento.target.parentNode.children[0].innerHTML;

				let datos = new FormData();
				datos.append('cedula_propietario', cedula_propietario);

				let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=almacenar_datos_propietario_consulta', {
					method:'POST',
					body:datos


				});

				let valor_json = await valor.json();



				if(valor_json[0].status){

					window.location.href='http://localhost/sistema_alcaldia/vistas/propietarios/actualizar/actualizar_propietarios_final.php';


				}








				console.log(valor_json);



			});



			tr.append(td_cedula);
			tr.append(td_telefono_1);
			tr.append(td_telefono_2);
			tr.append(td_correo);
			tr.append(td_boton_eliminar);
			tbody.append(tr); 


		}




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
				td_boton_eliminar.innerHTML='Eliminar'; 
				td_boton_eliminar.classList.add('boton_elimnar');

				td_boton_eliminar.addEventListener('click',async (evento)=>{

					let cedula_propietario = evento.target.parentNode.children[0].innerHTML;

					let datos = new FormData();
					datos.append('cedula_propietario', cedula_propietario);

					let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=eliminar', {
						method:'POST',
						body:datos


					});

					let valor_json = await valor.json();



					if(valor_json[0].status){

						window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


					}








					console.log(valor_json);



				});



				tr.append(td_cedula);
				tr.append(td_telefono_1);
				tr.append(td_telefono_2);
				tr.append(td_correo);
				tr.append(td_boton_eliminar);
				tbody.append(tr); 

			}


		});

	}

	async Consultar_propietarios(){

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
			td_boton_eliminar.innerHTML='Eliminar'; 
			td_boton_eliminar.classList.add('boton_elimnar');

			td_boton_eliminar.addEventListener('click',async (evento)=>{

				let cedula_propietario = evento.target.parentNode.children[0].innerHTML;

				let datos = new FormData();
				datos.append('cedula_propietario', cedula_propietario);

				let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=eliminar', {
					method:'POST',
					body:datos


				});

				let valor_json = await valor.json();



				if(valor_json[0].status){

					window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


				}








				console.log(valor_json);



			});




			tr.append(td_cedula);
			tr.append(td_telefono_1);
			tr.append(td_telefono_2);
			tr.append(td_correo);
			tr.append(td_boton_eliminar);
			tbody.append(tr); 


		}




	}


}


let eliminar_propietarios_inicio = new Eliminar_propietarios_inicio();