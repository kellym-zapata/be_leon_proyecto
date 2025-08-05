<?php
class Stock
{
    private $conn;

    public function __construct($conexion)
    {
        $this->conn = $conexion;
    }

    public function obtenerPorReferencia($referencia)
    {
        $query = "SELECT p.referencia, p.descripcion, c.nombre AS categoria, p.precio, p.stock
                  FROM productos p
                  LEFT JOIN categoria c ON p.categoria_id = c.id
                  WHERE p.referencia = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $referencia);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function actualizarStock($referencia, $nuevoStock)
    {
        $query = "UPDATE productos SET stock = ? WHERE referencia = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("is", $nuevoStock, $referencia);
        return $stmt->execute();
    }

    public function obtenerTodos()
    {
        $query = "SELECT p.referencia, p.descripcion, c.nombre AS categoria, p.precio, p.stock
                  FROM productos p
                  LEFT JOIN categoria c ON p.categoria_id = c.id";
        return $this->conn->query($query)->fetch_all(MYSQLI_ASSOC);
    }
}
