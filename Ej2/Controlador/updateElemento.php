<?php
// Incluimos la clase del modelo
require_once '../Modelo/Elemento.php';

// Creamos un objeto auxiliar con el id oculto y los nuevos datos enviados por $_POST
$elementoAux = new Elemento($_REQUEST['id'], $_POST['nombre'], $_POST['descripcion']);

// Llamamos al método de instancia update() para modificar el registro en la BD
$elementoAux->update();

// Redirigimos de vuelta al controlador principal
header("Location: ../Controlador/index.php");
