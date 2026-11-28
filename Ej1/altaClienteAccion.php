<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title></title>
</head>
<body>
<?php
try {
    $conexion = new PDO("mysql:host=db;dbname=banco;charset=utf8", "root", "root"); //Poner root en el examen. Aqui no tiene nada la pwd por el xampp.
} catch (PDOException $e) {
    echo "No se ha podido establecer conexión con el servidor.";
    die("Error: " . $e->getMessage());
}

$insercion = "INSERT INTO cliente (dni, nombre, direccion, telefono) VALUES ('$_POST[dni]','$_POST[nombre]','$_POST[direccion]','$_POST[telefono]')";
$conexion->exec($insercion);
echo "Cliente dado de alta correctamente. <br>";
$conexion = null;
?>
<a href="index.php">Volver</a>
</body>
</html>