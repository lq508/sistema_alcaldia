<?php
try {
    $conexion = new mysqli("localhost", "root", "", "ft_castro");
    $conexion->set_charset("utf8");
} catch (Exception $e) {
    echo "Ocurrio un error  " . $e->getMessage();
}



?>