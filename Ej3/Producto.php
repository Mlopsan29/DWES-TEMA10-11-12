<?php
require_once 'ConexionDB.php';

class Producto {
    private $id;
    private $nombre;
    private $precio;
    private $stock;

    public function __construct($id = null, $nombre = "", $precio = 0, $stock = 0) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getId() {
        return $this->id;
    }
    public function setId($id) {
        $this->id = $id;
    }
    public function getNombre() {
        return $this->nombre;
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }
    public function getPrecio() {
        return $this->precio;
    }
    public function setPrecio($precio){
        $this->precio = $precio;
    }
    public function getStock(){
        return $this->stock;
    }
    public function setStock($stock){
        $this->stock = $stock;
    }

    public function insert() {
        $conexion = ConexionDB::connectDB();
        $insercion = "INSERT INTO producto (nombre, precio, stock) VALUES ('$this->nombre', '$this->precio', '$this->stock')";
        $conexion->exec($insercion);
        $conexion = null;
    }

    public function update() {
        $conexion = ConexionDB::connectDB();
        $actualiza = "UPDATE producto SET nombre='$this->nombre', precio='$this->precio', stock='$this->stock' WHERE id='$this->id'";
        $conexion->exec($actualiza);
        $conexion = null;
    }
    public function delete() {
        $conexion = ConexionDB::connectDB();
        $borrado = "DELETE FROM producto WHERE nombre='$this->nombre'";
        $conexion->exec($borrado);
        $conexion = null;
    }
    public static function getProductos() {
        $conexion = ConexionDB::connectDB();
        $consulta = $conexion->query("SELECT id, nombre, precio, stock FROM producto");
        $productos = [];
        while ($fila = $consulta->fetchObject()){
            $productos[] = new Producto($fila->id, $fila->nombre, $fila->precio, $fila->stock);
        }
        $conexion = null;
        return $productos;
    }
    public static function getProductoByNombre($nombre) {
        $conexion = ConexionDB::connectDB();
        $consulta = $conexion->query("SELECT id, nombre, precio, stock FROM producto WHERE nombre='$nombre'");
        $fila = $consulta->fetchObject();
        if ($fila){
            $producto = new Producto($fila->id, $fila->nombre, $fila->precio, $fila->stock);
            $conexion = null;
            return $producto;
        }
        $conexion = null;
        return false;
    }
}