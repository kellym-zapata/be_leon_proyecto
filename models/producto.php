<?php
require_once '../config/database.php';

class Producto {
    private $conn;

    public function __construct($conexion) {
        $this->conn = $conexion;
    }

    // Obtener todos los productos con sus nombres de categoría y clase
    public function obtenerTodos() {
        $query = "SELECT p.*, c.nombre AS categoria, cl.nombre AS clase 
                  FROM productos p 
                  LEFT JOIN categoria c ON p.categoria_id = c.id 
                  LEFT JOIN clase cl ON p.clase_id = cl.id";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Contar total de productos (útil para estadísticas)
    public function contarProductos() {
        $sql = "SELECT COUNT(*) AS total FROM productos";
        $resultado = $this->conn->query($sql);
        if ($resultado) {
            $fila = $resultado->fetch_assoc();
            return $fila['total'];
        }
        return 0;
    }

    // Verificar si una referencia ya existe en la base de datos
    public function existe($referencia) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM productos WHERE referencia = ?");
        if (!$stmt) {
            error_log("Error en prepare: " . $this->conn->error);
            return false;
        }
        $stmt->bind_param("s", $referencia);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        return $count > 0;
    }

    // Crear un nuevo producto
    public function crear($data) {
        $stmt = $this->conn->prepare("INSERT INTO productos 
            (referencia, descripcion, categoria_id, clase_id, precio, stock, activo) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            error_log("Error en prepare (crear): " . $this->conn->error);
            return false;
        }
        $stmt->bind_param("sssiddi", 
            $data['referencia'], 
            $data['descripcion'], 
            $data['categoria_id'], 
            $data['clase_id'], 
            $data['precio'], 
            $data['stock'], 
            $data['activo']
        );
        $resultado = $stmt->execute();
        if (!$resultado) {
            error_log("Error al ejecutar (crear): " . $stmt->error);
        }
        $stmt->close();
        return $resultado;
    }

    // Buscar un producto por su referencia
    public function buscarPorReferencia($referencia) {
        $stmt = $this->conn->prepare("SELECT p.*, c.nombre AS categoria, cl.nombre AS clase
        FROM productos p
        LEFT JOIN categoria c ON p.categoria_id = c.id
        LEFT JOIN clase cl ON p.clase_id = cl.id
        WHERE p.referencia = ?");
        if (!$stmt) {
            //error_log("Error en prepare (buscar): " . $this->conn->error);
            error_log("Error en prepare (buscarPorReferencia): " . $this->conn->error);
            return null;
        }
        $stmt->bind_param("s", $referencia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $producto = $resultado->fetch_assoc();
        $stmt->close();
        return $producto;
    }

    // Actualizar un producto existente
    public function actualizar($data) {
        $stmt = $this->conn->prepare("UPDATE productos 
            SET descripcion = ?, categoria_id = ?, clase_id = ?, precio = ?, stock = ?, activo = ? 
            WHERE referencia = ?");
        if (!$stmt) {
            error_log("Error en prepare (actualizar): " . $this->conn->error);
            return false;
        }
        $stmt->bind_param("ssiidis",
            $data['descripcion'], 
            $data['categoria_id'], 
            $data['clase_id'], 
            $data['precio'], 
            $data['stock'], 
            $data['activo'], 
            $data['referencia']
        );

        $resultado = $stmt->execute();
        if (!$resultado) {
            error_log("Error al ejecutar (actualizar): " . $stmt->error);
        }
        $stmt->close();
        return $resultado;
    }

    // Eliminar un producto por su referencia
    public function eliminar($referencia) {
        $stmt = $this->conn->prepare("DELETE FROM productos WHERE referencia = ?");
        if (!$stmt) {
            error_log("Error en prepare (eliminar): " . $this->conn->error);
            return false;
        }
        $stmt->bind_param("s", $referencia);
        $resultado = $stmt->execute();
        if (!$resultado) {
            error_log("Error al ejecutar (eliminar): " . $stmt->error);
        }
        $stmt->close();
        return $resultado;
    }
}
