<?php
class Precio
{
    private $conn;

    public function __construct($conexion)
    {
        $this->conn = $conexion;
    }

    // Obtener producto por referencia (incluyendo nombre de categoría)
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

    // Actualizar precio del producto
    public function actualizarPrecio($referencia, $nuevoPrecio)
    {
        $query = "UPDATE productos SET precio = ? WHERE referencia = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ds", $nuevoPrecio, $referencia);
        return $stmt->execute();
    }

    // Obtener todos los productos con sus precios
    public function obtenerTodos()
    {
        $query = "SELECT p.referencia, p.descripcion, c.nombre AS categoria, p.precio, p.stock
                  FROM productos p
                  LEFT JOIN categoria c ON p.categoria_id = c.id";
        return $this->conn->query($query)->fetch_all(MYSQLI_ASSOC);
    }
}
