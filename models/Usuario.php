<?php

class Usuario {
    private $conn;
    private $table_name = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function leer() {
        $query = "SELECT u.id, u.username, u.nombre_completo, r.nombre as rol_nombre, u.activo FROM " . $this->usuarios . " u LEFT JOIN roles r ON u.rol_id = r.id ORDER BY u.nombre_completo";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function buscarPorId($id) {
        $query = "SELECT id, username, nombre_completo, rol_id, activo FROM " . $this->usuarios . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function crear($data) {
        $query = "INSERT INTO " . $this->usuarios . " (username, nombre_completo, password_hash, rol_id, activo) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        // Encriptar la contraseña
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt->bind_param("sssii", $data['username'], $data['nombre_completo'], $hashed_password, $data['rol_id'], $data['activo']);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function actualizar($data) {
        $query = "UPDATE " . $this->usuarios . " SET username = ?, nombre_completo = ?, rol_id = ?, activo = ? WHERE id = ?";
        
        // Si se proporciona una nueva contraseña, la incluimos en el update
        if (!empty($data['password'])) {
            $query = "UPDATE " . $this->usuarios . " SET username = ?, nombre_completo = ?, password_hash = ?, rol_id = ?, activo = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt->bind_param("sssiii", $data['username'], $data['nombre_completo'], $hashed_password, $data['rol_id'], $data['activo'], $data['id']);
        } else {
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ssiii", $data['username'], $data['nombre_completo'], $data['rol_id'], $data['activo'], $data['id']);
        }

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function eliminar($id) {
        $query = "DELETE FROM " . $this->usuarios . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function contarUsuarios() {
        $sql = "SELECT COUNT(*) AS total FROM usuarios";
        $resultado = $this->conn->query($sql);
        $fila = $resultado->fetch_assoc();
        return $fila['total'];
    }
}
?>