<?php
// Incluimos la clase del modelo
require_once '../Modelo/Elemento.php';

// Buscamos en la BD el registro seleccionado a partir del id recibido por URL ($_REQUEST o $_GET)
// y lo guardamos en $data['elemento'] para que la vista pueda rellenar los inputs
$data['elemento'] = Elemento::getElementoById($_REQUEST['id']);

// Cargamos la vista del formulario de modificación
include '../Vista/actualizaElemento_view.php';
