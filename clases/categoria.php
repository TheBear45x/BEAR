<?php

class Categoria{

    function __construct(){
        require_once('conexion.php');
        $this->conexion = new Conexion();
    }

    function guardar($nombre){
        $consulta = "INSERT INTO categoria (id, nombre) VALUES(null, '{$nombre}')";
        $respuesta = $this->conexion->query($consulta);
        return $respuesta;
    }

    function mostrar(){
        $consulta = "SELECT * FROM categoria";
        $respuesta = $this->conexion->query($consulta);
        return $respuesta;
    }
}

?>