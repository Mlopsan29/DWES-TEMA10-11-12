<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Clientes</title>
</head>
<body>
  <h2>
    Base de datos del banco <br>
    Tabla <u>clientes</u><br>
  </h2>

 <?php
try {
    $conexion = new PDO("mysql:host=db;dbname=banco;charset=utf8", "root", "root"); //Poner root en el examen. Aqui no tiene nada la pwd por el xampp.
} catch (PDOException $e) {
    echo "No se ha podido establecer conexión con el servidor.";
    die ("Error: " . $e->getMessage());
}

$consulta = $conexion->query("SELECT dni, nombre, telefono, direccion FROM cliente");
?>


<table border="1">
    <tr>
      <td><b>DNI</b></td>
      <td><b>Nombre</b></td>
      <td><b>Dirección</b></td>
      <td><b>Teléfono</b></td>
      <td></td>
      <td></td>
    </tr>

    <?php
    while ($cliente = $consulta->fetchObject()) {
    ?>
      <tr>
        <td><?= $cliente->dni ?></td>
        <td><?= $cliente->nombre ?></td>
        <td><?= $cliente->direccion ?></td>
        <td><?= $cliente->telefono ?></td>
        <td>

        <!--  DELETE --> 
          <form action="bajaCliente.php" method="post">
            <input type="hidden" name="dni" value="<?= $cliente->dni ?>">
            <input type="submit" value="Eliminar">
          </form>
        </td>
    <td>
        <!--  UPDATE -->
        <form action="modificaClienteFormulario.php" method="post">
            <input type="hidden" name="dni" value="<?= $cliente->dni ?>">
            <input type="hidden" name="nombre" value="<?= $cliente->nombre ?>">
            <input type="hidden" name="direccion" value="<?= $cliente->direccion ?>">
            <input type="hidden" name="telefono" value="<?= $cliente->telefono ?>">
            <input type="submit" value="Modificar">
          </form>
    </td>
      </tr>
      <?php
    }
    ?>

    <!--  INSERT -->
    <tr>
      <form action="altaClienteAccion.php" method="post">
        <td><input type="text" name="dni" required></td>
        <td><input type="text" name="nombre"></td>
        <td><input type="text" name="direccion"></td>
        <td><input type="tel" name="telefono"></td>
        <td colspan="2"><input type="submit" value="Nuevo cliente"></td>
      </form>
    </tr>
  </table>

  <br>
  Número de clientes: <?= $consulta->rowCount() ?>
  <?php $conexion = null; ?>
</body>
</html>