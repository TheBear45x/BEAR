<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="controladores/iniciar_sesion.php" method="POST">
        <h2>Iniciar Sesión</h2>

        <label for="">Nombre de usuario o correo: </label>
        <input type="text" name="user"><br>

        <label for="">Contraseña: </label>
        <input type="text" name="contra"><br><br>

        <input type="submit" value="Ingresar">

    </form>
</body>
</html>