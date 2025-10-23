class Crear_propietarios{ 

	constructor(){
		this.Validar_cedula();
		this.Verificar_telefono_1();
		this.Verificar_telefono_2();
		this.Registrar_propietario();

	}


	Registrar_propietario(){


		let form_content = document.querySelector('.form_content');

		form_content.addEventListener('submit', async (evento)=>{

			evento.preventDefault();

			let datos = new FormData(evento.target);

			let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/propietarios_controlador/propietarios_controlador.php?accion=crear',{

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




}

let crear_propietarios = new Crear_propietarios();