<?php
class Reporte
{
    private $conn;

    public function __construct($conexion)
    {
        $this->conn = $conexion;
    }

    public function obtenerProductos()
    {
        $query = "SELECT referencia, descripcion, 
                         (SELECT nombre FROM categoria WHERE id = p.categoria_id) AS categoria,
                         precio, stock 
                  FROM productos p";
        return $this->conn->query($query)->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerClientes()
    {
        $query = "SELECT * 
                  FROM clientes";
        return $this->conn->query($query)->fetch_all(MYSQLI_ASSOC);
    }
}
