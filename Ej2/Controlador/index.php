<?php
// Incluimos la clase del modelo para acceder a la base de datos
require_once '../Modelo/Elemento.php';

// Obtenemos todos los registros llamando al método estático del modelo
// y los guardamos en el array asociativo $data[] para pasárselos a la vista
$data['elementos'] = Elemento::getElementos();

// Cargamos la vista encargada de pintar el listado
include '../Vista/index_view.php';
