<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=!">
        <title></title>
    </head>
    <body>
        <?php
            include ('menu.php');
            include ('clases/usuario.php');
            $clase = new Usuario();
            $resultado = $clase->mostrar();
        ?>
        <table>
            <tr>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Nommbre de Usuario</th>
                <th>Correo</th>
                <th>Estatus</th>
                <th>Opciones</th>
            </tr>
            <?php
                foreach($resultado as $fila){
            ?>
                <tr>
                    <td><?=$fila["foto"]?></td>
                    <td><?=$fila["nombre"]?></td>
                    <td><?=$fila["username"]?></td>
                    <td><?=$fila["correo"]?></td>
                    <td><?=$fila["estatus"]?></td>
                    <td>(proximamente...)</td>
                </tr>
            <?php
                }
            ?>
        </table>
    </body>
</html>