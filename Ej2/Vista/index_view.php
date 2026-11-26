<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Listado de elementos</title>
</head>

<body>
    <h1>Gestión de Elementos</h1>

    <!-- Enlace al controlador que abre el formulario de alta -->
    <a href="../Controlador/nuevoElemento.php">Nuevo elemento</a>
    <hr>

    <?php
    // Recorremos el array $data['elementos'] que nos preparó Controlador/index.php
    foreach ($data['elementos'] as $elemento) {
    ?>
        <!-- Mostramos los datos de cada objeto usando sus getters -->
        <h3><?= $elemento->getNombre() ?></h3>
        <p><?= $elemento->getDescripcion() ?></p>

        <!-- Enlaces a los controladores de modificar y borrar pasando el ID por URL (GET) -->
        <a href="../Controlador/actualizaElemento.php?id=<?= $elemento->getId() ?>">Modificar</a>
        <a href="../Controlador/borrarElemento.php?id=<?= $elemento->getId() ?>">Borrar</a>
        <hr>
    <?php
    }
    ?>
</body>

</html>