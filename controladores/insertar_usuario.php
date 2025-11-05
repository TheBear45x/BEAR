<?php

$nombre = $_POST['nombre'];
$username = $_POST['username'];
$pass = $_POST['pass'];
$correo = $_POST['correo'];
$tipo = $_POST['tipo'];

$foto=$_FILES['foto']['name'];
$ruta = $_FILES['foto']['tmp_name'];

move_uploaded_file($ruta, '../imagenes/'.$foto);

include('../clases/usuario.php');
$clase = new Usuario();

$resultado = $clase->guardar($nombre, $username, $pass, $correo, $foto, $tipo);

if($resultado){
    echo "Guardado";
}else{
    echo "Error";
}