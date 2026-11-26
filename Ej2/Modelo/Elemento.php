<?php
// Incluimos obligatoriamente el fichero de conexión a la base de datos
require_once 'ConexionDB.php';

// Atributos de instancia privados (deben llamarse igual que las columnas de la tabla)

class Elemento
{
    private $id;
    private $nombre;
    private $descripcion;

    // Constructor con valores por defecto para permitir instanciar objetos vacíos o parciales (ej. solo con el id para borrar)

    function __construct($id = 0, $nombre = "", $descripcion = "")
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }

    // --- MÉTODOS GETTER (devuelven el valor de los atributos) ---

    public function getId()
    {
        return $this->id;
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    // --- MÉTODOS SETTER (modifican el valor de los atributos) ---

    public function setId($id)
    {
        $this->id = $id;
    }
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }
    // --- MÉTODOS DE INSTANCIA PARA OPERACIONES EN BD ---
    // Inserta el objeto actual como un nuevo registro en la tabla

    public function insert()
    {
        // Obtenemos la conexión llamando al método estático de la clase abstracta
        $conexion = EjemploDB::connectDB();

        // Preparamos la sentencia SQL INSERT (no incluimos el id si es autoincrementable) elemento es lo que me pidan. Si es alumno pongo alumno. En lo del insert into digo.

        $insercion = "INSERT INTO elemento (nombre, descripcion) VALUES ('$this->nombre', '$this->descripcion')";

        // Ejecutamos la consulta con exec()

        $conexion->exec($insercion);

        // Cerramos la conexion con null

        $conexion = null;
    }

    public function update()
    {
        $conexion = EjemploDB::connectDB();
        // Preparamos la sentencia SQL UPDATE usando los atributos del objeto
        $actualiza = "UPDATE elemento SET nombre= '$this->nombre', descripcion='$this->descripcion' WHERE id='$this->id'";
        $conexion->exec($actualiza);
        $conexion = null;
    }

    public function delete()
    {
        $conexion = EjemploDB::connectDB();
        $borrado = "DELETE FROM elemento WHERE id='$this->id'";
        $conexion->exec($borrado);
        $conexion = null;
    }

    // --- MÉTODOS DE CLASE (STATIC) PARA CONSULTAS ---

    // Devuelve un array de objetos Elemento con todas las filas de la tabla
    public static function getElementos()
    {
        $conexion = EjemploDB::connectDB();
        $seleccion = "SELECT id, nombre, descripcion FROM elemento";
        // Ejecutamos la consulta SELECT con query()
        $consulta = $conexion->query($seleccion);
        $elementos = [];

        // Recorremos cada fila devuelta transformándola en objeto con fetchObject()

        while ($registro = $consulta->fetchObject()) {
            $elementos[] = new Elemento($registro->id, $registro->nombre, $registro->descripcion);
        }
        $conexion = null;
        return $elementos;
    }

    // Busca un registro por su id y devuelve un objeto Elemento (o false si no existe)
    public static function getElementoById($id)
    {
        $conexion = EjemploDB::connectDB();
        $seleccion = "SELECT id, nombre, descripcion FROM elemento WHERE id=$id";

        $consulta = $conexion->query($seleccion);
        // Comprobamos si la consulta ha devuelto alguna fila
        if ($consulta->rowCount() > 0) {
            $registro = $consulta->fetchObject();
            $elemento = new Elemento($registro->id, $registro->nombre, $registro->descripcion);
            $conexion = null;
            return $elemento;
        } else {
            $conexion = null;
            return false;
        }
    }
}
