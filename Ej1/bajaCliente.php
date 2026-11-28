<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title></title>
</head>
<body>
  <?php
  // Conexión a la base de datos
  try {
    $conexion = new PDO("mysql:host=db;dbname=banco;charset=utf8", "root", "root"); //Poner root en el examen. Aqui no tiene nada la pwd por el xampp.
  } catch (PDOException $e) {
    echo "No se ha podido establecer conexión con el servidor de bases de datos.<br>";
    die("Error: " . $e->getMessage());
  }

  $delete = "DELETE FROM cliente WHERE dni='$_POST[dni]'";
  $conexion->exec($delete);
  echo "Cliente eliminado correctamente. <br>";
  $conexion = null;
  ?>
  <a href="index.php">Volver</a>
</body>
</html>