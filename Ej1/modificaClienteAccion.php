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
    $conexion = new PDO("mysql:host=db;dbname=banco;charset=utf8", "root", "root");
  } catch (PDOException $e) {
    echo "No se ha podido establecer conexión con el servidor de bases de datos.<br>";
    die("Error: " . $e->getMessage());
  }

  $update = "UPDATE cliente SET nombre=\"$_POST[nombre]\", direccion=\"$_POST[direccion]\", telefono=\"$_POST[telefono]\" WHERE dni=\"$_POST[dni]\"";
  $conexion->exec($update);
  echo "Cliente modificado correctamente.<br>";
  $conexion = null;
  ?>
  <a href="index.php">Volver</a>
</body>
</html>