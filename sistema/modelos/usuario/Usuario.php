<?php
require "../../modelos/conexion.php";

class Usuario
{
    private $conexion = null;
    private $ivlen = null;
    private $key = null;
    private $clave_especial = null;
    public function __construct($conexion)
    {
        $this->conexion = $conexion;

        $this->ivlen = openssl_cipher_iv_length($cipher = "AES-128-CBC");
        $this->key = "sadplasppsldśaplsaṕdlspadlasla";

    }

        public function Consultar_usuario_especifico($cedula){
             $consulta = "SELECT  * from persona INNER JOIN usuario ON Usuario.idpersona5 = Persona.idpersona  where Persona.cedula=?";
        $ejecucion = $this->conexion->prepare($consulta);
        $ejecucion->bind_param("s", $cedula);
        $ejecucion->execute();
        $resultado = mysqli_fetch_assoc($ejecucion->get_result());

        return $resultado;

    }

   

    public function Consultar_usuarios_datos($inicio){
     $sql='SELECT *  FROM Usuario  INNER JOIN Persona ON Usuario.idpersona5 = Persona.idpersona WHERE Persona.eliminacion IS NULL  AND rol != "super_user"  LIMIT 7 OFFSET ?';
     $ejecucion= $this->conexion->prepare($sql);
     $ejecucion->bind_param('s', $inicio);
     $ejecucion->execute();
     $resultado = $ejecucion->get_result();

     $resultado_final = array();

     while($rows = mysqli_fetch_assoc($resultado)){





        array_push($resultado_final , $rows);
       

    }

    return $resultado_final;    

}



public function Crear_usuario($login , $contrasena , $rol , $id_persona){
    $sql = 'INSERT INTO Usuario(login, contrasena , rol, idpersona5) VALUES(?,?,?,?)';


    $login_encriptado = $this->cifrar($login);
    $contrasena_encriptada = $this->cifrar($contrasena);

    $ejecucion = $this->conexion->prepare($sql);
    $ejecucion->bind_param('ssss',$login_encriptado, $contrasena_encriptada, $rol, $id_persona ); 
    $ejecucion->execute();
    return $this->conexion->insert_id;


}



public function Cambiar_contraseña($contraseña, $id_usuario)
{
    $contraseña_encriptada = $this->cifrar($contraseña);

    $consulta = "UPDATE Usuario SET contrasena=? WHERE id_usuario=?";
    $ejecucion = $this->conexion->prepare($consulta);
    $ejecucion->bind_param("ss", $contraseña_encriptada, $id_usuario);
    $resultado = $ejecucion->execute();
}

public function Buscar_nombre_usuario($id_usuario)
{
    $consulta = "SELECT  login from Usuario where id_usuario=?";
    $ejecucion = $this->conexion->prepare($consulta);
    $ejecucion->bind_param("s", $id_usuario);
    $ejecucion->execute();
    $resultado_encriptado = mysqli_fetch_assoc($ejecucion->get_result());
    $resultado = $this->decifrar($resultado_encriptado["login"]);
    return $resultado;
}




public function Buscar_ultimo_usuario()
{
    $consulta = "SELECT MAX(id_usuario) FROM Usuario";
    $resultado = $this->conexion->query($consulta)->fetch_assoc();

    return $resultado["MAX(id_usuario)"];

}

public function cifrar($mensaje)
{

    $cipher = "AES-128-CBC";

    $plaintext = "message to be encrypted";
    $iv = openssl_random_pseudo_bytes($this->ivlen);
    $ciphertext_raw = openssl_encrypt($mensaje, $cipher, $this->key, $options = OPENSSL_RAW_DATA, $iv);
    $hmac = hash_hmac('sha256', $ciphertext_raw, $this->key, $as_binary = true);
    $ciphertext = base64_encode($iv . $hmac . $ciphertext_raw);
    return $ciphertext;

}

public function decifrar($mensaje)
{

    $cipher = "AES-128-CBC";



    $c = base64_decode($mensaje);

    $iv = substr($c, 0, $this->ivlen);
    $hmac = substr($c, $this->ivlen, $sha2len = 32);
    $ciphertext_raw = substr($c, $this->ivlen + $sha2len);
    $original_plaintext = openssl_decrypt($ciphertext_raw, $cipher, $this->key, $options = OPENSSL_RAW_DATA, $iv);
    $calcmac = hash_hmac('sha256', $ciphertext_raw, $this->key, $as_binary = true);
        if (hash_equals($hmac, $calcmac)) // timing attack safe comparison
        {
            return $original_plaintext;
        } else {
            return false;

        }

    }

    public function Verificar_usuario($login, $contraseña)
    {

        if ($this->Buscar_usuario($login)) {

            $id_usuario = $this->Buscar_usuario($login);

            $consulta = "SELECT * FROM Usuario WHERE id_usuario=?";
            $ejecucion = $this->conexion->prepare($consulta);
            $ejecucion->bind_param("s", $id_usuario);
            $ejecucion->execute();
            $usuario_todo = mysqli_fetch_assoc($ejecucion->get_result());
            $contraseña_bd = $this->decifrar($usuario_todo["contrasena"]);

            if ($contraseña == $contraseña_bd) {
                return $id_usuario;
            } else {
                return false;
            }

        } else {
            return false;
        }

    }







    
    public function Iniciar_sesion($usuario, $contrasena){

        $consulta = "SELECT * FROM Usuario  ";
        $ejecucion = $this->conexion->prepare($consulta);
        $ejecucion->execute();
        $resultado = $ejecucion->get_result();

        while($rows = mysqli_fetch_assoc($resultado)){
         $contraseña_bd = $this->decifrar($rows["contrasena"]);
         $usuario_bd = $this->decifrar($rows['login']);

         if($usuario_bd == $usuario){

            if($contraseña_bd == $contrasena){

                return $rows['rol'];

            }


        }


    }

    return false;




} 


public function Buscar_usuario($login)
{


    $consulta = "SELECT * FROM Usuario  ";
    $ejecucion = $this->conexion->prepare($consulta);
    $ejecucion->execute();
    $resultado = $ejecucion->get_result();

    while($rows = mysqli_fetch_assoc($resultado)){
     $usuario_bd = $this->decifrar($rows['login']);


     if($usuario_bd == $login){

        return $rows['id_usuario'];

    }



}

return false;

}






public function __destruct() {
    $this->conexion->close();
}


}

$usuario = new Usuario($conexion);
