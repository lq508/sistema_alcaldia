class Cerrar_sesion{

	constructor(){

		this.Cerrar_sesion();

	}

	 Cerrar_sesion(){

		let cerrar_session = document.querySelector('.cerrar_session');

		cerrar_session.addEventListener('click', async (evento)=>{



            let valor = await fetch("http://localhost/sistema_alcaldia/sistema/controladores/login_controlador/login_controlador.php?accion=cerrar_session",{
                method:"POST"


            });
            let valor_json = await valor.json();


            if(valor_json[0].status){

                window.location.href='http://localhost/sistema_alcaldia/';

            }





		});


	}

}

let cerrar_sesion = new Cerrar_sesion();