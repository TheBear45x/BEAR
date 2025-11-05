<?php

class Usuario{

    function __construct(){
        require_once('conexion.php');
        $this->conexion = new Conexion();
    }

    function guardar($nombre, $username, $pass, $correo, $foto, $tipo){
        $consulta = "INSERT INTO usuario (id, nombre, username, pass, estatus, correo, foto, tipo) VALUES(null, '{$nombre}', '{$username}', '{$pass}', 1, '{$correo}', '{$foto}', '{$tipo}')";
        $respuesta = $this->conexion->query($consulta);
        return $respuesta;
    }

    function mostrar(){
        $consulta="SELECT * FROM usuario";
        $respuesta = $this->conexion->query($consulta);
        return $respuesta;
    }
}

?>