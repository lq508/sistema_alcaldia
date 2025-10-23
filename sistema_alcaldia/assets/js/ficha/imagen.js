

class Cambiar_imagen{


    constructor(){
        this.Preview();
        this.Enviar_imagen();
    }





 
    Enviar_imagen(){

        let form = document.querySelector(".cambiar_imagen_formulario form");

        form.addEventListener("submit",async (evento)=>{

            alert('hola');
            evento.preventDefault();

            let datos = new FormData(evento.target);
            datos.append("login", this.usuario);
            let valor = await fetch(this.directorio + "sistema/controladores/cambiar_imagen_controlador/cambiar_imagen_controlador.php?accion=cambiar_imagen", {

                method:"POST",
                body:datos


            });

            let valor_json = await valor.json();

            if(valor_json[0].status){


                window.location.href=this.directorio + "vistas/dashboard.php";



            }





        });


    }

    Preview(){

        let imagen = document.querySelector(".imagen2 ");
        console.log(imagen);
        imagen.addEventListener("change",function (evento){


            let almacenado_imagen = document.querySelector(".imagen_ficha");

            almacenado_imagen.style.height='200px';

            let content_imagen_verificacion = document.querySelector(".content_imagen");


            console.log(almacenado_imagen + " aqui esta el almacenado ");
            if(!content_imagen_verificacion){

            let content_imagen = document.createElement("img");

            content_imagen.src = URL.createObjectURL(this.files[0]);
            
            content_imagen.classList.add("content_imagen");

            almacenado_imagen.appendChild(content_imagen);

            } else {
                content_imagen_verificacion.src = URL.createObjectURL(this.files[0]);
            
                content_imagen_verificacion.classList.add("content_imagen");
    
    
            
    
    
    
            }

/*
            content_imagen.src = URL.createObjectURL(this.files[0]);
            
            content_imagen.classList.add("content_imagen");

            almacenado_imagen.appendChild(content_imagen);

        

*/










        });

    }




}

let cambiar_imagen = new Cambiar_imagen();