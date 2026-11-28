<?php
abstract class ConexionDB {
    private static $server = 'db';
    private static $db = 'tienda';
    private static $user = 'root';
    private static $password = 'root';

    public static function connectDB() {
        try {
            $conexion = new PDO("mysql:host=" . self::$server . ";dbname=" . self::$db . ";charset=utf8", self::$user, self::$password);
        } catch (PDOException $e) {
            echo "No se ha podido establecer conexión con el servidor";
            die("Error :" . $e->getMessage());
        }
        return $conexion;
    }
}

