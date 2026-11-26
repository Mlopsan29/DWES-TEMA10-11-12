<?php
// Incluimos la clase del modelo
require_once '../Modelo/Elemento.php';

// Instanciamos un objeto auxiliar con los datos recibidos por $_POST desde el formulario.
// Pasamos "" o 0 en el id porque en MySQL es autoincrementable.
$elementoAux = new Elemento(0, $_POST['nombre'], $_POST['descripcion']);

// Llamamos al método de instancia insert() para guardarlo en la base de datos
$elementoAux->insert();

// Redirigimos al controlador principal para volver al listado actualizado
header("Location: ../Controlador/index.php");
