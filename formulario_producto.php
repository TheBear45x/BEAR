<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Formulario_producto</title>
       <link rel="stylesheet" type="tesxt/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">


</head> 
    <body>
        <?php
            include('menu.php');
            include('clases/categoria.php');
            $clase = new categoria();
            $resultado = $clase->mostrar();
        ?>
        <form action="controladores/insertar_producto.php" method="POST">
                <label>Nombre</label><br>
                <input type="text" name="nombre"><br>
                <label>Descripcion</label><br>
                <textarea name="descripcion" id="desc"></textarea><br>
                <label>color</label><br>
                <input type="color" value="color"><br>
                <label>Stock</label><br>
                <input type="number" name="stock"><br>
                <label>Stock minimo</label><br>
                <input type="number" name="min_stock"><br>
            <select name="fkcategoria">
                <option value="">Seleccione una opcion</option>
                    <?php
                        foreach ($resultado as $fila){
                            echo "<option value='".$fila['id']."' >".$fila['nombre']."</option>";
                        }
                    ?>
                <input>
            </select>

            <input type="submit" value="Guardar">
        </form>
    </body>
</html>