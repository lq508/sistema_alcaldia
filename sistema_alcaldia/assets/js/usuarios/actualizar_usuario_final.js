class Actualizar_usuario_final{


	constructor(){
		this.Actualizar_usuario();
		this.Consultar_datos();
		this.Validar_cedula();
		this.Verificar_telefono_1();
		this.Verificar_telefono_2();
	}


	Validar_cedula() {
		let cedula = document.querySelector('#cedula');
		cedula.addEventListener('input', (evento) => {
			let valor = evento.target.value;
            var patron = /^\d*$/; // Expresión regular que permite solo dígitos
            if (!patron.test(valor)) {
            	alert(' En este campo no puede haber letras');
                evento.target.value = valor.replace(/\D/g, ''); // Remover todos los caracteres no numéricos
            } else {}
        });
		cedula.addEventListener('change', (evento) => {
			let valor_cedula = evento.target.value;
			if (valor_cedula < 0) {
				alert('cedula no valida');
				evento.target.value = '';
			} else if (valor_cedula.length < 7 || valor_cedula.length > 8) {
				alert('cedula no valida');
				evento.target.value = '';
			}
		});
		cedula.addEventListener('input', (evento) => {
			let valor_cedula = evento.target.value;
			if (valor_cedula.length > 8) {
				alert('cedula no valida');
				evento.target.value = '';
			}
		});
	}


	Actualizar_usuario(){
		let form_content = document.querySelector('.form_content');

		form_content.addEventListener('submit', async (evento)=>{

			evento.preventDefault();

			let datos = new FormData(evento.target);

			let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/usuarios_controlador/usuarios_controlador.php?accion=actualizar',{

				method:'POST',
				body:datos


			});

			let valor_json = await valor.json();

            console.log(valor_json);

            if(valor_json[0].status){

                window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


            } else {


                let alert_verificacion = document.querySelector('.alert');

                if(alert_verificacion){

                    alert_verificacion.remove();

                    let l_form = document.querySelector('.form_content');

                    let alert=document.createElement('div');
                    alert.classList.add('alert');

                    alert.innerHTML=valor_json[0].mensaje ;

                    l_form.prepend(alert);

                    setTimeout(() =>{

                        alert.style.left='200%';

                    },1000);

                } else {


                    let l_form = document.querySelector('.form_content');

                    let alert=document.createElement('div');
                    alert.classList.add('alert');

                    alert.innerHTML=valor_json[0].mensaje ;

                    l_form.prepend(alert);

                    setTimeout(() =>{

                        alert.style.left='400%';

                    },2000);




                }




            }





        });


	
	}

	async Consultar_datos(){


		let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/usuarios_controlador/usuarios_controlador.php?accion=consultar_datos_usuario');

		let valor_json = await valor.json();

		console.log(valor_json);

		let cedula = document.querySelector('#cedula');
		cedula.value = valor_json.cedula;

		let telefono_1 = document.querySelector('#telefono_1');
		telefono_1.value = valor_json.telefono1;

		let telefono_2 = document.querySelector('#telefono_2');
		telefono_2.value= valor_json.telefono2;

		let email = document.querySelector('#email');
		email.value = valor_json.correo;	

		let id_tipo_persona_2 = document.querySelectorAll('#id_tipo_persona_2  option');


		
		
		id_tipo_persona_2.forEach((valor)=>{

			console.log(valor.value);


			if(valor.value == valor_json.idpersona_tipo2){

				valor.selected=true;


			}


		});

		let status_persona = document.querySelectorAll('#status_persona option');
		status_persona.forEach((valor)=>{

			
			if(valor.value == valor_json.idstatus_pro2){

				valor.selected=true;


			}



		});




















	}


	Verificar_telefono_2() {
		let parte_segunda_telefono = document.querySelector("#telefono_2");
		parte_segunda_telefono.addEventListener("change", (evento) => {
			let telefono = evento.target.value;
			if (telefono.length < 11 || telefono.length > 11) {
				alert(" telefono no valido ");
				evento.target.value = "";
			}
		});
		parte_segunda_telefono.addEventListener('input', (evento) => {
			let valor = evento.target.value;
            var patron = /^\d*$/; // Expresión regular que permite solo dígitos
            if (!patron.test(valor)) {
            	alert(' En este campo no puede haber letras');
                evento.target.value = valor.replace(/\D/g, ''); // Remover todos los caracteres no numéricos
            }
        });
	}

	Verificar_telefono_1() {
		let parte_segunda_telefono = document.querySelector("#telefono_1");
		parte_segunda_telefono.addEventListener("change", (evento) => {
			let telefono = evento.target.value;
			if (telefono.length < 11 || telefono.length > 11) {
				alert(" telefono no valido ");
				evento.target.value = "";
			}
		});
		parte_segunda_telefono.addEventListener('input', (evento) => {
			let valor = evento.target.value;
            var patron = /^\d*$/; // Expresión regular que permite solo dígitos
            if (!patron.test(valor)) {
            	alert(' En este campo no puede haber letras');
                evento.target.value = valor.replace(/\D/g, ''); // Remover todos los caracteres no numéricos
            }
        });
	}









}


let consultar_propietarios_final = new Actualizar_usuario_final();