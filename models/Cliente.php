<?php
class Cliente
{
    private $conn;

    public function __construct($conexion)
    {
        $this->conn = $conexion;
    }

    public function crear($data)
    {
        $query = "INSERT INTO clientes (documento, id_tipodocumento, nombre_completo, sexo, fecha_nacimiento, correo, telefono, id_departamento, id_ciudad, direccion)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "sssssssdds",
            $data['documento'],
            $data['id_tipodocumento'],
            $data['nombre_completo'],
            $data['sexo'],
            $data['fecha_nacimiento'],
            $data['correo'],
            $data['telefono'],
            $data['id_departamento'],
            $data['id_ciudad'],
            $data['direccion']
        );
        return $stmt->execute();
    }

    public function obtenerPorDocumento($documento)
    {
        $query = "SELECT * FROM clientes WHERE documento = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $documento);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function actualizar($data)
    {
        $query = "UPDATE clientes SET id_tipodocumento=?, nombre_completo=?, sexo=?, fecha_nacimiento=?, correo=?, telefono=?, id_departamento=?, id_ciudad=?, direccion=? WHERE documento=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "ssssssssss",
            $data['id_tipodocumento'],
            $data['nombre_completo'],
            $data['sexo'],
            $data['fecha_nacimiento'],
            $data['correo'],
            $data['telefono'],
            $data['id_departamento'],
            $data['id_ciudad'],
            $data['direccion'],
            $data['documento']
        );
        return $stmt->execute();
    }

    public function obtenerTodos()
    {
        $query = "SELECT * FROM clientes";
        return $this->conn->query($query)->fetch_all(MYSQLI_ASSOC);
    }

    public function contarClientes() {
        $sql = "SELECT COUNT(*) AS total FROM clientes";
        $resultado = $this->conn->query($sql);
        $fila = $resultado->fetch_assoc();
        return $fila['total'];
    }
    
    public function obtenerTiposDocumento()
    {
        return $this->conn->query("SELECT sg, nombre FROM tipodocumento")->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerDepartamentos()
    {
        return $this->conn->query("SELECT id, nombre FROM departamento")->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerCiudades()
    {
        return $this->conn->query("SELECT id, nombre, id_departamento FROM ciudad")->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerSexos()
    {
        return $this->conn->query("SELECT co, descripcion FROM sexo")->fetch_all(MYSQLI_ASSOC);
    }
    public function eliminar($documento)
    {
        $stmt = $this->conn->prepare("DELETE FROM clientes WHERE documento = ?");
        $stmt->bind_param("s", $documento);
        return $stmt->execute();
    }
}
