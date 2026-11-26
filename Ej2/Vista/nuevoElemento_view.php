<!-- FORMULARIO DE ALTA -->

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Nuevo Elemento</title>
</head>

<body>
    <h1>Alta de nuevo elemento</h1>

    <!-- El action apunta siempre al controlador encargado de procesar y grabar los datos -->
    <form action="../Controlador/grabaElemento.php" method="POST">

        <h3>Nombre</h3>
        <!-- El atributo 'name' coincide con el campo que recogerá $_POST en el controlador -->
        <input type="text" size="40" name="nombre" required>

        <h3>Descripción</h3>
        <textarea name="descripcion" cols="60" rows="6"></textarea>

        <hr>
        <input type="submit" value="Aceptar">
    </form>
</body>

</html>