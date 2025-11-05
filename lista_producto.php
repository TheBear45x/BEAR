<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    </style>
</head>
<body>

<?php 
session_start(); 
?>

<?php
include("menu.php");
include("clases/producto.php");
$clase = new Producto();
$resultado = $clase->mostrar();
?>

<h2>Catalogo De Productos</h2>

<div class="container">

<?php
foreach($resultado as $item){

    if($item["estatus"]==1){
        $estatus = "Habilitado";
        $color_estatus = "white";
    }
    else{
        $estatus = "Deshabilitado";
        $color_estatus = "darkgray";
    }

?>

    <div class="col-3 cuadro" style="background-color: <?php echo $color_estatus; ?>">
        <div style="width: 10px; height: 10px; background-color: <?php echo $item["color"]; ?>; border-radius: 100%;"></div>
        <h3><?php echo $item["nombre"]; ?> (<?php echo $estatus; ?>)</h3>
        <p><?php echo $item["descripcion"]; ?></p>
        <a href="detalle_producto.php?producto=<?php echo $item["id"]; ?>" class="btn-success">Detalles</a>        
        <?php
        if(isset($_SESSION["tipo"]) && $_SESSION["tipo"] == 0){
            echo "<a>Editar</a>";
        }
        ?>
    </div>
<?php
}
?>
</div>
</body>
</html>