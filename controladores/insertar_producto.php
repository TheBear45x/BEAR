<?php 
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $color = $_POST['descripcion'];
    $stock = $_POST['stock'];
    $min_stock = $_POST['min_stock'];
    $fkcategoria = $_POST['fkcategoria'];

    include('../clases/producto.php');
    $clase = new Producto();
    $resultado = $clase->guardar($nombre, $descripcion, $color, $stock, $min_stock, $fkcategoria);

    if($resultado){
    echo "Guardado";
    }else{
    echo "Error";
    }


?>