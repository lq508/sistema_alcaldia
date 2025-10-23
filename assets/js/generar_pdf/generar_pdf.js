

class Generar_propietarios_inicio{

	constructor(){
		this.Consultar_fichas();
		this.pagina=0;
		this.Adelante();
		this.Atras();	
		//this.Filtrar_por_cedula();
		this.Filtrar_por_codigo();
		

	}
	async Filtrar_por_codigo() {
		let cedula = document.querySelector('#cedula');
		cedula.addEventListener('input', (evento) => {
			let cedula = evento.target.value;
			let datos = new FormData();
			datos.append('control_archivo', cedula);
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
					td_boton_elimnar.innerHTML='Generar pdf'; 
					td_boton_elimnar.classList.add('boton_actualizar');
					td_boton_elimnar.addEventListener('click',async (evento)=>{


				let id_ficha = evento.target.parentNode.children[0].innerHTML;

				alert(id_ficha);
				let datos = new FormData();
				datos.append('id_ficha', id_ficha);



				let valor_almacenado =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=almacenar_datos_ficha_consulta', {
					method:'POST',
					body:datos


				});

				let valor_json_almacenado = await valor_almacenado.json();


						let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/pdf_ficha_controlador/pdf_ficha_controlador.php?accion=generar_pdf_ficha', {
							method:'POST',
							body:datos


						});


						let valor_json = await valor.json();
						console.log(valor_json);

						/*

						let descarga = await valor.blob();

						console.log(descarga);


						let a = document.createElement("a");

						a.href = window.URL.createObjectURL(descarga);

						a.download = "ficha.pdf";
						a.click();

						*/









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

	async Filtrar_por_cedula() {
		let cedula = document.querySelector('#cedula');
		cedula.addEventListener('input', (evento) => {

			let cedula = evento.target.value;
			let datos = new FormData();
			datos.append('cedula_propietario', cedula);
			fetch("http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=consultar_fichas", {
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
					td_telefono_1.innerHTML=valor_json[i]['control_archivo'];

					console.log(valor_json[i]['control_archivo']	); 

					let td_telefono_2 = document.createElement('td');
					td_telefono_2.innerHTML=valor_json[i]['numero_catastral'];

					let td_inscripcion_catastral = document.createElement('td');
					td_inscripcion_catastral.innerHTML=valor_json[i]['inscripcion_catastral'];

					let td_boton_eliminar = document.createElement('td');
					td_boton_eliminar.innerHTML='Generar'; 
					td_boton_eliminar.classList.add('boton_actualizar');


					td_boton_eliminar.addEventListener('click',async (evento)=>{

						let cedula_propietario = evento.target.parentNode.children[0].innerHTML;

						let datos = new FormData();
						datos.append('cedula_propietario', cedula_propietario);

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
					tr.append(td_inscripcion_catastral);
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
				let td_cedula = document.createElement('td');
				td_cedula.innerHTML=valor_json[i]['cedula'];

				let td_telefono_1 = document.createElement('td');
				td_telefono_1.innerHTML=valor_json[i]['control_archivo'];

				let td_telefono_2 = document.createElement('td');
				td_telefono_2.innerHTML=valor_json[i]['numero_catastral'];

				let td_inscripcion_catastral = document.createElement('td');
				td_inscripcion_catastral.innerHTML=valor_json[i]['inscripcion_catastral'];

				let td_boton_eliminar = document.createElement('td');
				td_boton_eliminar.innerHTML='Generar'; 
				td_boton_eliminar.classList.add('boton_actualizar');

				
				td_boton_eliminar.addEventListener('click',async (evento)=>{


				let id_ficha = evento.target.parentNode.children[0].innerHTML;

				alert(id_ficha);
				let datos = new FormData();
				datos.append('id_ficha', id_ficha);



				let valor_almacenado =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=almacenar_datos_ficha_consulta', {
					method:'POST',
					body:datos


				});

				let valor_json_almacenado = await valor_almacenado.json();


					let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/pdf_ficha_controlador/pdf_ficha_controlador.php?accion=generar_pdf_ficha', {
						method:'POST',
						body:datos


					});

					let descarga = await valor.blob();

					console.log(descarga);


					let a = document.createElement("a");

					a.href = window.URL.createObjectURL(descarga);

					a.download = "ficha.pdf";
					a.click();








					console.log(valor_json);



				});


				
				let id_ficha = document.createElement('td');
				id_ficha.style.display='none'; 
				id_ficha.innerHTML=valor_json[i]['idficha'];
				tr.append(id_ficha);


				tr.append(td_telefono_1);
				tr.append(td_telefono_2);
				tr.append(td_inscripcion_catastral);
				tr.append(td_boton_eliminar);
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
			let td_cedula = document.createElement('td');
			td_cedula.innerHTML=valor_json[i]['cedula'];

			let td_telefono_1 = document.createElement('td');
			td_telefono_1.innerHTML=valor_json[i]['control_archivo'];

			let td_telefono_2 = document.createElement('td');
			td_telefono_2.innerHTML=valor_json[i]['numero_catastral'];

			let td_inscripcion_catastral = document.createElement('td');
			td_inscripcion_catastral.innerHTML=valor_json[i]['inscripcion_catastral'];

			let td_boton_eliminar = document.createElement('td');
			td_boton_eliminar.innerHTML='Generar'; 
			td_boton_eliminar.classList.add('boton_actualizar');


			td_boton_eliminar.addEventListener('click',async (evento)=>{

				let cedula_propietario = evento.target.parentNode.children[0].innerHTML;

				let datos = new FormData();
				datos.append('cedula_propietario', cedula_propietario);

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
			tr.append(td_inscripcion_catastral);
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
				let td_cedula = document.createElement('td');
				td_cedula.innerHTML=valor_json[i]['control_archivo'];

				let td_telefono_1 = document.createElement('td');
				td_telefono_1.innerHTML=valor_json[i]['control_archivo'];

				let td_telefono_2 = document.createElement('td');
				td_telefono_2.innerHTML=valor_json[i]['numero_catastral'];

				let td_inscripcion_catastral = document.createElement('td');
				td_inscripcion_catastral.innerHTML=valor_json[i]['inscripcion_catastral'];

				let td_boton_eliminar = document.createElement('td');
				td_boton_eliminar.innerHTML='Generar'; 
				td_boton_eliminar.classList.add('boton_actualizar');


				td_boton_eliminar.addEventListener('click',async (evento)=>{


				let id_ficha = evento.target.parentNode.children[0].innerHTML;

				alert(id_ficha);
				let datos = new FormData();
				datos.append('id_ficha', id_ficha);



				let valor_almacenado =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=almacenar_datos_ficha_consulta', {
					method:'POST',
					body:datos


				});

				let valor_json_almacenado = await valor_almacenado.json();




					let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/pdf_ficha_controlador/pdf_ficha_controlador.php?accion=generar_pdf_ficha', {
						method:'POST',
						body:datos


					});

					let descarga = await valor.blob();

					console.log(descarga);


					let a = document.createElement("a");

					a.href = window.URL.createObjectURL(descarga);

					a.download = "ficha.pdf";
					a.click();








					console.log(valor_json);



				});

				


				let id_ficha = document.createElement('td');
				id_ficha.style.display='none'; 
				id_ficha.innerHTML=valor_json[i]['idficha'];
				tr.append(id_ficha);

				tr.append(td_telefono_1);
				tr.append(td_telefono_2);
				tr.append(td_inscripcion_catastral);
				tr.append(td_boton_eliminar);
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

			let td_inscripcion_catastral = document.createElement('td');
			td_inscripcion_catastral.innerHTML=valor_json[i]['inscripcion_catastral'];

			let td_boton_eliminar = document.createElement('td');
			td_boton_eliminar.innerHTML='Generar pdf'; 
			td_boton_eliminar.classList.add('boton_actualizar');

			td_boton_eliminar.addEventListener('click',async (evento)=>{


				let id_ficha = evento.target.parentNode.children[0].innerHTML;

				alert(id_ficha);
				let datos = new FormData();
				datos.append('id_ficha', id_ficha);



				let valor_almacenado =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/fichas_controlador/fichas_controlador.php?accion=almacenar_datos_ficha_consulta', {
					method:'POST',
					body:datos


				});

				let valor_json_almacenado = await valor_almacenado.json();




				let valor =  await fetch('http://localhost/sistema_alcaldia/sistema/controladores/pdf_ficha_controlador/pdf_ficha_controlador.php?accion=generar_pdf_ficha', {
					method:'POST',
					body:datos


				});




				
				let descarga = await valor.blob();

				console.log(descarga);


				let a = document.createElement("a");

				a.href = window.URL.createObjectURL(descarga);

				a.download = "ficha.pdf";
				a.click();


				





				console.log(valor_json);



			});



			let id_ficha = document.createElement('td');
			id_ficha.style.display='none'; 
			id_ficha.innerHTML=valor_json[i]['idficha'];
			tr.append(id_ficha);

			tr.append(td_telefono_1);
			tr.append(td_telefono_2);
			tr.append(td_inscripcion_catastral);
			tr.append(td_boton_eliminar);
			tbody.append(tr); 


		}




	}


}


let eliminar_propietarios_inicio = new Generar_propietarios_inicio();