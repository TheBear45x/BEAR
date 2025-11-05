<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,intial-scale=1">
        <title></title>   
    </head>
    <body>
        <?php
            include('menu.php');
            include('clases/categoria.php');
            $clase = new categoria();
            $resultado = $clase->mostrar();
        ?>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Acciones</th>
                <?php
                    foreach ($resultado as $fila){
                ?>
                    <tr>
                        <td><?=$fila["nombre"]?></td>
                        <td>(proximamente...)</td>
                    </tr>
                <?php
                    }
                ?>

                <?php
                    foreach($resultado as $fila){
                        echo "<tr>
                        <td>".$fila['nombre']."</td>
                        <td>(Proximamente...)</td>
                        </tr>";
                    }
                ?>
            </tr>
        </table>
    </body>
</html>