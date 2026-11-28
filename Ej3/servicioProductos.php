<?php
require_once 'Producto.php';
$metodo = $_SERVER['REQUEST_METHOD'];
$codEstado = 200;
$mensaje = "OK";
$devolver = [];

if ($metodo == 'GET') {
    if(isset($_GET['nombre'])){
        $prod = Producto::getProductoByNombre($_GET['nombre']);
        $productos = [];
        if ($prod){
            $productos[] = $prod;
        }
    } else {
        $productos = Producto::getProductos();
    }

    if (count($productos) == 0) {
        $codEstado = 404;
        $mensaje = "NO HAY PRODUCTOS";
    } else {
        foreach ($productos as $producto) {
            $devolver[] = [
                'id' => $producto->getId(),
                'nombre' => $producto->getNombre(),
                'precio' => $producto->getPrecio(),
                'stock' => $producto->getStock()
            ];
        }
    }
} else if ($metodo == 'POST'){
    $producto = new Producto(null, $_REQUEST['nombre'], $_REQUEST['precio'], $_REQUEST['stock']);
    $producto->insert();
    $codEstado = 200;
    $mensaje = "Se ha dado de alta un producto";
    $devolver = ["mensaje" => $mensaje];
} else if ($metodo == 'PUT') {
    parse_str(file_get_contents("php://input"), $parametros);
    $nombre = $parametros['nombre'];
    $producto = Producto::getProductoByNombre($nombre);
    if ($producto) {
        $producto->setPrecio($parametros['precio']);
        $producto->setStock($parametros['stock']);
        $producto->update();
        $codEstado = 200;
        $mensaje = "PRODUCTO ACTUALIZADO CORRECTAMENTE";
        $devolver = ["mensaje" => $mensaje];
    } else {
        $codEstado = 404;
        $mensaje = "PRODUCTO NO ENCONTRADO";
        $devolver = ["mensaje" => $mensaje];
    }
} else if ($metodo == 'DELETE') {
    parse_str(file_get_contents("php://input"), $parametros);
    $nombre = $parametros['nombre'];
    $producto = Producto::getProductoByNombre($nombre);
    if ($producto) {
        $producto->delete();
        $codEstado = 200;
        $mensaje = "BORRADO CORRECTAMENTE";
        $devolver = ["mensaje" => $mensaje];
    } else {
        $codEstado = 404;
        $mensaje = "PRODUCTO NO ENCONTRADO";
        $devolver = ["mensaje" => $mensaje];
    }
}

header("HTTP/1.1 $codEstado $mensaje");
header("Content-Type: application/json;charset=utf-8");
echo json_encode($devolver);