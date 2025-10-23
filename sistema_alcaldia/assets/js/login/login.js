


class Login {

    constructor(directorio) {
        this.numero = null;

        this.directorio = directorio;
        this.Login_administrador();
    }






    Login_administrador(){

        let login_form = document.querySelector(".login__form");

        login_form.addEventListener("submit" , async (evento)=>{


            evento.preventDefault();

            let datos = new FormData(evento.target);

            

            let valor = await fetch(this.directorio + "sistema/controladores/login_controlador/login_controlador.php?accion=inicio_sesion_administrador",{
                method:"POST",
                body:datos



            });
            let valor_json = await valor.json();

            console.log(valor_json);

            if(valor_json[0].status){

                window.location.href='http://localhost/sistema_alcaldia/vistas/dashboard/';

            } else{

                let alert = document.createElement('div');
                alert.classList.add('alert');
                
                let boton_cierre = document.createElement('div');
                boton_cierre.innerHTML='x';
                boton_cierre.classList.add('boton_cierre');

                let mensaje_alert = document.createElement('div');
                mensaje_alert.classList.add('mensaje_alert');
                mensaje_alert.innerHTML='Usuario o contraseña incorrectos';



                alert.append(boton_cierre);
                alert.append(mensaje_alert);

                let login = document.querySelector('#loginAccessRegister');
                login.append(alert);


                setTimeout(()=>{

                    let alert = document.querySelector('.alert');
                    alert.style.left='200%';


                }, 2000);










            }

            





        });


    }








}


let login = new Login(directorio);


const passwordRegister = (loginPass, loginEye) =>{
   const input = document.getElementById(loginPass),
         iconEye = document.getElementById(loginEye)

   iconEye.addEventListener('click', () =>{
      // Change password to text
      input.type === 'password' ? input.type = 'text'
                                      : input.type = 'password'

      // Icon change
      iconEye.classList.toggle('ri-eye-fill')
      iconEye.classList.toggle('ri-eye-off-fill')
   })
}
passwordRegister('password','loginPassword');