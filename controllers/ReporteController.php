<?php
require_once '../config/database.php';

class ReporteController
{
    private $conn;

    public function __construct($conexion)
    {
        $this->conn = $conexion;
    }

    public function obtenerClientes()
    {
        $query = "SELECT * FROM clientes";
        return $this->conn->query($query)->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerProductos()
    {
        $query = "SELECT * FROM productos";
        return $this->conn->query($query)->fetch_all(MYSQLI_ASSOC);
    }
}
