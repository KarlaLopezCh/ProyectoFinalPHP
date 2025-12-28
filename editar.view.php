<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styleEditar.css">
    <title>Document</title>

</head>
<body>
    <h1>Editar Usuario</h1>

   <div class="formEditar">
    <form  action="editar.php?id=<?php echo $usuario['id']; ?>" method="POST">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="<?php echo $usuario['nombre']; ?>" required>
        </br>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo $usuario['email']; ?>" required>
        </br>
     <div class="botones">
    <button class="actualizar" type="submit">Actualizar</button> 
    <a href="index.php" class="volver">Cancelar</a>
</div>
    </form>
   </div>
   
   
   
</body>
</html>