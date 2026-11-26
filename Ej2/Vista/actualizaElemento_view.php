<!--FORMULARIO DE MODIFICACIÓN -->

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Modificar Elemento</title>
</head>

<body>
    <h1>Modificar elemento</h1>

    <!-- El action apunta al controlador que ejecutará el método update() del modelo -->
    <form action="../Controlador/updateElemento.php" method="POST">

        <!-- Campo oculto (hidden) imprescindible para enviar el ID sin que el usuario lo modifique -->
        <input type="hidden" name="id" value="<?= $data['elemento']->getId() ?>">

        <h3>Nombre</h3>
        <!-- Precargamos el valor actual llamando al getter del objeto guardado en $data -->
        <input type="text" size="40" name="nombre" value="<?= $data['elemento']->getNombre() ?>" required>

        <h3>Descripción</h3>
        <!-- Precargamos la descripción dentro de las etiquetas textarea -->
        <textarea name="descripcion" cols="60" rows="6"><?= $data['elemento']->getDescripcion() ?></textarea>

        <hr>
        <input type="submit" value="Aceptar">
    </form>
</body>

</html>