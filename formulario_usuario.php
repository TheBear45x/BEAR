<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario_usuario</title>
 <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">

</head>
    <body style="background-color: lightblue;">

    <h2>Formulario de usuario</h2>
    <form id="formulario" action= "controladores/insertar_usuario.php" method="POST" enctype="multipart/form-data">
  <div class="form-group">
    <label for="formGroupExampleInput">Nombre</label>
    <input type="text" name ="nombre" class="form-control" id="formGroupExampleInput">
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput2">Username</label>
    <input type="text" name ="username" class="form-control" id="formGroupExampleInput2" >
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput">Clave</label>
    <input type="password" name = "pass"class="form-control" id="formGroupExampleInput2" >
      <div class="form-group">
 
  <label >estatus</label>
  <small>activo</small>
  <input type="radio" name="activo" value="a">
  <small>no activo</small>
  <input type="radio"  name="estatus" value="d">

    <div class="form-group">
    <label for="exampleFormControlFile1">Ingresa foto</label>
    <input type="file"  name = "foto" class="form-control-file" id="exampleFormControlFile1">
 <div class="form-group">
    <label for="formGroupExampleInput2">Correo</label>
    <input type="text" name="correo" class="form-control" id="formGroupExampleInput2" >
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput2">tipo</label>
    <input type="text" name="tipo" class="form-control" id="formGroupExampleInput2" >
  </div>
        <button type="submit" class="btn btn-success">Enviar </button>
  <form >

</body>
</html>