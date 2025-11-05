<?php
$username= $_POST['user'];
$clave = $_POST['contra'];
include('../clases/usuario.php');
$clase= new Usuario();
$resultado = $clase->__login($username, $clave);
$datos = mysqli_fetch_assoc($resultado);

if(mysqli_num_rows($resultado) > 0){//Función para validar cuantos registros envio mySQL
    session_start();//Indicar que es un inicio de sesion. Se pone en las demas pantallas para que sepa qud la sesion (continia)
    //variables de sesión: $_SESSION['nombreVariable']=$VaiableDatos['campoBD'];
    $_SESSION['idusuario']=$datos['id'];
    $_SESSION['username']=$datos['username'];
    $_SESSION['correo']=$datos['correo'];
    $_SESSION['tipo']=$tipo['tipo'];
    if($_SESSION['tipo'] == 0){
        header('location:../index.php');
    }else{
        header('location:../formulario_producto.php');
    }
    header('location:../index.php');
}else{
    //header: para mandar a otro documento
    header('location:../loguin.php');
}

?>