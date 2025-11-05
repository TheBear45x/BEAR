<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Formulario_categoria</title>
       <link rel="stylesheet" type="tesxt/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">


</head> 
    <body style="background-color: lightblue;">
        

<h2 class=fc>Formulario de categoria</h2>
<form id="formulario " action ="controladores/insertar_categoria.php" method ="POST">
  <div class="form-group">
    <label for="formGroupExampleInput" >Nombre</label>
    <input type="text" class="form-control" name ="nombre" id="formGroupExampleInput" >
  </div>

    <button type="submit" class="btn btn-success">Enviar </button>
        
  </div>
</form>

</body>
</html>