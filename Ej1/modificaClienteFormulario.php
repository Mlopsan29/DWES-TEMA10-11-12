<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title></title>
</head>
<body>
  <h1>Base de datos <u>banco</u></h1>
  <h2>Modificación de cliente</h2>
  <form action="modificaClienteAccion.php" method="post">
    DNI <input type="text" name="dni" value="<?= $_POST['dni'] ?>" readonly><br>
    Nombre <input type="text" name="nombre" value="<?= $_POST['nombre'] ?>"><br>
    Dirección <input type="text" name="direccion" value="<?= $_POST['direccion'] ?>"><br>
    Teléfono <input type="tel" name="telefono" value="<?= $_POST['telefono'] ?>"><br>
    <input type="submit" value="Aceptar">
  </form>
</body>
</html>