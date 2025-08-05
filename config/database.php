<?php
class Database {
    public static function conectar() {
        $host = "localhost";
        $usuario = "root";
        $contrasena = "";
        $bd = "be_leon_db";

        $conn = mysqli_connect($host, $usuario, $contrasena, $bd);

        if (!$conn) {
            die("Conexión fallida: " . mysqli_connect_error());
        }

        return $conn;
    }
}
