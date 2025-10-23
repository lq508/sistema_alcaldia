
class Crear_usuarios{ 

	constructor(){
        this.Validacion_contraseña();

        this.Validar_cedula();
        this.Verificar_telefono_1();
        this.Verificar_telefono_2();
        this.Registrar_usuarios();
    }

    Verificacion_contraseña() {
        let contraseña_usuario = document.querySelector("#contraseña_usuario");
        let contraseña_usuario_verificacion = document.querySelector("#contraseña_usuario_verificacion");
        if (contraseña_usuario.value == contraseña_usuario_verificacion.value) {
            return true;
        } else {
            return false;
        }
    }

    Validacion_contraseña() {
        let contraseña = document.querySelector("#contraseña_usuario");
        console.log(contraseña);
        contraseña.addEventListener("blur", (evento) => {
            let expression_para_letras = /^[a-z]/;
            let expression_para_letras_mayusculas = /^[A-Z]/;
            let expression_para_numeros = /^[0-9]/;
            let expression_para_caracteres_especiales = /^[\-\_\.\*\%\@\$\=\,]/;
            let numeros = 0;
            let letras = 0;
            let letras_mayusculas = 0;
            let caracteres_especiales = 0;
            let valor_contraseña = evento.target.value;
            if (valor_contraseña.length < 8 || valor_contraseña.length > 16) {
                alert(" La contraseña debe tener minimo 8 elementos y maximo 16");
                this.contraseña_logitud = false;
            } else {
                this.contraseña_logitud = true;
                for (let i = 0; i < valor_contraseña.length; i++) {
                    if (expression_para_letras.test(valor_contraseña[i])) {
                        letras++;
                    }
                    if (expression_para_letras_mayusculas.test(valor_contraseña[i])) {
                        letras_mayusculas++;
                    }
                    if (expression_para_numeros.test(valor_contraseña[i])) {
                        numeros++;
                    }
                    if (expression_para_caracteres_especiales.test(valor_contraseña[i])) {
                        caracteres_especiales++;
                    }
                }
                if (caracteres_especiales >= 1 && letras >= 5 && numeros >= 1 && letras_mayusculas >= 1) {
                    this.contraseña_tipologia = true;
                } else {
                    this.contraseña_tipologia = false;
                    alert(" La contraseña debe tener al menos 5 letras minusculas, 1 letra mayuscula, 1 numero, y 1 caracter especial");
                }
            }
        });
    }


    Registrar_usuarios(){


      let form_content = document.querySelector('.form_content');

      form_content.addEventListener('submit', async (evento)=>{
         evento.preventDefault();


         if(this.Verificacion_contraseña()){

            let datos = new FormData(evento.target);

            let valor = await fetch('http://localhost/sistema_alcaldia/sistema/controladores/usuarios_controlador/usuarios_controlador.php?accion=crear',{

                method:'POST',
                body:datos


            });

            let valor_json = await valor.json();


            if(valor_json[0].status){

                window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';


            } else{

              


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


        } else {

            alert('La contraseñas no coinciden');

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

let crear_usuarios = new Crear_usuarios();