<?php
// Definimos la clase como abstracta porque no vamos a instanciar objetos de ella,
// solo llamaremos a su método estático para obtener la conexión PDO.

abstract class EjemploDB
{
    private static $server = 'db';
    private static $db = 'nombre_bd';
    private static $user = 'root';
    private static $password = 'root';

    public static function connectDB()
    {
        try {
            $connection = new PDO("mysql:host=" . self::$server . ";dbname=" . self::$db . ";charset=utf8", self::$user, self::$password);
        } catch (PDOException $e) {
            echo "No se ha podido establecer conexión con el servidor de base de datos";
            die("Error: " . $e->getMessage());
        }

        return $connection;
    }
}
