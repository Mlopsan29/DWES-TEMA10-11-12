<?php
// Incluimos la clase del modelo para poder instanciar objetos y operar con la BD
require_once '../Modelo/Elemento.php';


// Recogemos el 'id' enviado por URL ($_GET['id']) y creamos un objeto auxiliar.
// Gracias a los valores por defecto del constructor, basta con pasarle el id.

$elementoAux = new Elemento($_GET['id']);

// Llamamos al método de instancia delete() del modelo para eliminarlo de la BD

$elementoAux->delete();

// Redirigimos de vuelta al controlador principal para refrescar el listado

header("Location: ../Controlador/index.php");
