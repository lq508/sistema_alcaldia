class Consultar_propietarios_final{


	constructor(){

		this.Consultar_datos();
		this.Actualizar_propietarios();
	}

	Actualizar_propietarios(){
		let form_content = document.querySelector('.form_content');

		form_content.addEventListener('submit', async (evento)=>{

			evento.preventDefault();

			let datos = new FormData(evento.target);

			let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=actualizar',{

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

		let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=consultar_datos_propietario');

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






}


let consultar_propietarios_final = new Consultar_propietarios_final();