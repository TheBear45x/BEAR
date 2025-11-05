<?php

class Producto {

    function __construct() {
        require_once('conexion.php');
        $this->conexion = new Conexion();
    }
    function guardar($nombre, $descripcion, $color, $stock, $min_stock, $fkcategoria) {
        $consulta = "INSERT INTO producto (id, nombre, descripcion, color, stock, min_stock, fkcategoria, fecha_registro) 
                     VALUES (null, '{$nombre}', '{$descripcion}', '{$color}', '{$stock}', '{$min_stock}', '{$fkcategoria}', NOW() )";
        $respuesta = $this->conexion->query($consulta);
        return $respuesta;
    }

    function mostrar() {
        $consulta = "SELECT p.*, c.nombre as nombre_categoria FROM producto p INNER JOIN categoria c ON p.fkcategoria = c.id";
        $respuesta = $this->conexion->query($consulta);
        return $respuesta;
    }
}

?>