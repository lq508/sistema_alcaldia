class Abrir_menu{


	constructor(){

		this.Abrir();
	}

	Abrir(){
		let nav_item = document.querySelectorAll('.nav-item p');

		nav_item.forEach((valor)=>{

			valor.addEventListener('click', (evento)=>{

				evento.target.parentNode.parentNode.classList.toggle('active');


			});


		});


	}

}


let abrir_menu = new Abrir_menu();