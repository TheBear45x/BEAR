<?php
$nombre =$_POST['nombre'];

include('../clases/categoria.php');

$class = new Categoria();

$reultado = $class->guardar($nombre);

if($reultado){
    echo 'Guardado';
}else{
    echo 'Error';
}

?>