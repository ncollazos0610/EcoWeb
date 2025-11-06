<?php
class Database
{
    public static function connect()
    {
        $host = "localhost";      // Servidor
        $user = "root";           // Usuario de MySQL (por defecto en XAMPP)
        $pass = "";               // Contraseña (vacía por defecto)
        $db = "dbtienda";       // Nombre de tu base de datos

        $conexion = new mysqli($host, $user, $pass, $db);

        if ($conexion->connect_error) {
            die("Error de conexión: " . $conexion->connect_error);
        }

        $conexion->set_charset("utf8");
        return $conexion;
    }
}
?>