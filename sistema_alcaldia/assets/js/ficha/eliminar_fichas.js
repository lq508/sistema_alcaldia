

class Eliminar_propietarios_inicio{

	constructor(){
		this.Consultar_fichas();
		this.pagina=0;
		this.Adelante();
		this.Atras();	
		//this.Filtrar_por_control_archivo();
		this.Filtrar_por_codigo();

		

	}
	async Filtrar_por_codigo() {
		let control_archivo = document.querySelector('#control_archivo');
		control_archivo.addEventListener('input', (evento) => {
			let control_archivo = evento.target.value;
			let datos = new FormData();
			datos.append('control_archivo', control_archivo);
			fetch("http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=filtrar_ficha", {
				method: 'POST',
				body: datos
			}).then((valor) => {




				return valor.json();
			}).then((valor_json) => {
				console.log(valor_json);
				let numero_de_elementos = Object.keys(valor_json);

				let tbody = document.querySelector('tbody');
				tbody.innerHTML='';
				for(let i = 0 ; i < numero_de_elementos.length; i++){

					let tr = document.createElement('tr');
					
					let td_telefono_1 = document.createElement('td');
					td_telefono_1.innerHTML=valor_json[i]['control_archivo'];

					let td_telefono_2 = document.createElement('td');
					td_telefono_2.innerHTML=valor_json[i]['numero_catastral'];

					let td_numero_catastral = document.createElement('td');
					td_numero_catastral.innerHTML=valor_json[i]['numero_catastral'];

					let td_boton_elimnar = document.createElement('td');
					td_boton_elimnar.innerHTML='Eliminar'; 
					td_boton_elimnar.classList.add('boton_elimnar');

					td_boton_elimnar.addEventListener('click',async (evento)=>{

						let id_ficha = evento.target.parentNode.children[0].innerHTML;

						let datos = new FormData();
						datos.append('id_ficha', id_ficha);

						console.log(id_ficha);

						let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=eliminar_ficha', {
							method:'POST',
							body:datos


						});


						let valor_json = await valor.json();
						console.log(valor_json);

						if(valor_json[0].status){


							window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';



						}








					});



					let id_ficha = document.createElement('td');
					id_ficha.style.display='none'; 
					id_ficha.innerHTML=valor_json[i]['idficha'];
					tr.append(id_ficha);

					
					tr.append(td_telefono_1);
					tr.append(td_telefono_2);
					tr.append(td_numero_catastral);
					tr.append(td_boton_elimnar);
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

			let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=consultar_fichas',{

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
				let td_control_archivo = document.createElement('td');
				td_control_archivo.innerHTML=valor_json[i]['control_archivo'];

				let td_telefono_1 = document.createElement('td');
				td_telefono_1.innerHTML=valor_json[i]['telefono1'];

				let td_telefono_2 = document.createElement('td');
				td_telefono_2.innerHTML=valor_json[i]['telefono2'];

				let td_numero_catastral = document.createElement('td');
				td_numero_catastral.innerHTML=valor_json[i]['numero_catastral'];

				let td_boton_elimnar = document.createElement('td');
				td_boton_elimnar.innerHTML='Eliminar'; 
				td_boton_elimnar.classList.add('boton_elimnar');


				td_boton_elimnar.addEventListener('click',async (evento)=>{

					let id_ficha = evento.target.parentNode.children[0].innerHTML;

					let datos = new FormData();
					datos.append('id_ficha', id_ficha);

					console.log(id_ficha);

					let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=eliminar_ficha', {
						method:'POST',
						body:datos


					});


					let valor_json = await valor.json();
					console.log(valor_json);

					if(valor_json[0].status){


						window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';



					}








				});

				let id_ficha = document.createElement('td');
				id_ficha.style.display='none'; 
				id_ficha.innerHTML=valor_json[i]['idficha'];
				tr.append(id_ficha);

				tr.append(td_telefono_1);
				tr.append(td_telefono_2);
				tr.append(td_numero_catastral);
				tr.append(td_boton_elimnar);
				tbody.append(tr); 

			}


		});

	}

	async Consultar_propietarios(){

		let datos = new FormData();
		datos.append('inicio', 0);

		let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=consultar_propietarios',{

			method:'POST',
			body:datos

		});

		let valor_json = await valor.json();

		console.log(valor_json);
		let numero_de_elementos = Object.keys(valor_json);

		let tbody = document.querySelector('tbody');

		for(let i = 0 ; i < numero_de_elementos.length; i++){

			let tr = document.createElement('tr');
			let td_control_archivo = document.createElement('td');
			td_control_archivo.innerHTML=valor_json[i]['control_archivo'];

			let td_telefono_1 = document.createElement('td');
			td_telefono_1.innerHTML=valor_json[i]['telefono1'];

			let td_telefono_2 = document.createElement('td');
			td_telefono_2.innerHTML=valor_json[i]['telefono2'];

			let td_numero_catastral = document.createElement('td');
			td_numero_catastral.innerHTML=valor_json[i]['numero_catastral'];

			let td_boton_elimnar = document.createElement('td');
			td_boton_elimnar.innerHTML='Eliminar'; 
			td_boton_elimnar.classList.add('boton_elimnar');


			td_boton_elimnar.addEventListener('click',async (evento)=>{

				let control_archivo_propietario = evento.target.parentNode.children[0].innerHTML;

				let datos = new FormData();
				datos.append('control_archivo_propietario', control_archivo_propietario);

				let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=eliminar', {
					method:'POST',
					body:datos


				});

				let valor_json = await valor.json();



				if(valor_json[0].status){

					window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


				}








				console.log(valor_json);



			});



			
			tr.append(td_telefono_1);
			tr.append(td_telefono_2);
			tr.append(td_numero_catastral);
			tr.append(td_boton_elimnar);
			tbody.append(tr); 


		}




	}






	Adelante(){

		let boton_adelante = document.querySelector('.boton_adelante');
		boton_adelante.addEventListener('click',async ()=>{
			let datos = new FormData();
			this.pagina+=7;
			datos.append('inicio', this.pagina);

			let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=consultar_fichas',{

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
				let td_control_archivo = document.createElement('td');
				td_control_archivo.innerHTML=valor_json[i]['control_archivo'];

				let td_telefono_1 = document.createElement('td');
				td_telefono_1.innerHTML=valor_json[i]['telefono1'];

				let td_telefono_2 = document.createElement('td');
				td_telefono_2.innerHTML=valor_json[i]['telefono2'];

				let td_numero_catastral = document.createElement('td');
				td_numero_catastral.innerHTML=valor_json[i]['numero_catastral'];

				let td_boton_elimnar = document.createElement('td');
				td_boton_elimnar.innerHTML='Eliminar'; 
				td_boton_elimnar.classList.add('boton_elimnar');

				td_boton_elimnar.addEventListener('click',async (evento)=>{

					let id_ficha = evento.target.parentNode.children[0].innerHTML;

					let datos = new FormData();
					datos.append('id_ficha', id_ficha);

					console.log(id_ficha);

					let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=eliminar_ficha', {
						method:'POST',
						body:datos


					});


					let valor_json = await valor.json();
					console.log(valor_json);

					if(valor_json[0].status){


						window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';



					}








				});




				
				tr.append(td_telefono_1);
				tr.append(td_telefono_2);
				tr.append(td_numero_catastral);
				tr.append(td_boton_elimnar);
				tbody.append(tr); 

			}


		});

	}

	async Consultar_fichas(){

		let datos = new FormData();
		datos.append('inicio', 0);

		let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=consultar_fichas',{

			method:'POST',
			body:datos

		});

		let valor_json = await valor.json();

		console.log(valor_json);
		let numero_de_elementos = Object.keys(valor_json);

		let tbody = document.querySelector('tbody');

		for(let i = 0 ; i < numero_de_elementos.length; i++){

			let tr = document.createElement('tr');
			
			let td_telefono_1 = document.createElement('td');
			td_telefono_1.innerHTML=valor_json[i]['control_archivo'];

			let td_telefono_2 = document.createElement('td');
			td_telefono_2.innerHTML=valor_json[i]['numero_catastral'];

			let td_numero_catastral = document.createElement('td');
			td_numero_catastral.innerHTML=valor_json[i]['numero_catastral'];

			let td_boton_elimnar = document.createElement('td');
			td_boton_elimnar.innerHTML='Eliminar'; 
			td_boton_elimnar.classList.add('boton_elimnar');

			td_boton_elimnar.addEventListener('click',async (evento)=>{

				let id_ficha = evento.target.parentNode.children[0].innerHTML;

				let datos = new FormData();
				datos.append('id_ficha', id_ficha);

				console.log(id_ficha);

				let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=eliminar_ficha', {
					method:'POST',
					body:datos


				});


				let valor_json = await valor.json();
				console.log(valor_json);

				if(valor_json[0].status){


					window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';



				}








			});



			let id_ficha = document.createElement('td');
			id_ficha.style.display='none'; 
			id_ficha.innerHTML=valor_json[i]['idficha'];
			tr.append(id_ficha);

			
			tr.append(td_telefono_1);
			tr.append(td_telefono_2);
			tr.append(td_numero_catastral);
			tr.append(td_boton_elimnar);
			tbody.append(tr); 


		}




	}


}


let eliminar_propietarios_inicio = new Eliminar_propietarios_inicio();