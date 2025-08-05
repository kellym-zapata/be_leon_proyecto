<?php

// Mostrar errores en desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir la base de datos y el modelo
require_once "../config/database.php";
require_once "../models/Rol.php";

class RolController
{
    private $rolModel;

    // Constructor que recibe la conexión y crea una instancia del modelo
    public function __construct($conn)
    {
        $this->rolModel = new Rol($conn);
    }

    // Obtener todos los roles
    public function obtenerTodos()
    {
        return $this->rolModel->obtenerTodos();
    }

    // Guardar o actualizar un rol
    public function guardar($data)
    {
        if ($this->rolModel->existe($data["id"])) {
            $exito = $this->rolModel->actualizar($data);
            return [
                "success" => $exito,
                "mensaje" => $exito ? "Rol actualizado correctamente." : "No se pudo actualizar el rol."
            ];
        } else {
            $exito = $this->rolModel->crear($data);
            return [
                "success" => $exito,
                "mensaje" => $exito ? "Rol creado correctamente." : "No se pudo crear el rol."
            ];
        }
    }

    // Eliminar un rol por ID
    public function eliminar($id)
    {
        $exito = $this->rolModel->eliminar($id);
        return [
            "success" => $exito,
            "mensaje" => $exito ? "Rol eliminado correctamente." : "Error al eliminar el rol."
        ];
    }
}

// Manejo de peticiones tipo API
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header('Content-Type: application/json');
    
    $conn = Database::conectar();
    $controller = new RolController($conn);
    $data = json_decode(file_get_contents("php://input"), true);
    $accion = $data["accion"] ?? '';

    switch ($accion) {
        case "listar":
            echo json_encode($controller->obtenerTodos());
            break;
        case "guardar":
            echo json_encode($controller->guardar($data));
            break;
        case "eliminar":
            echo json_encode($controller->eliminar($data["id"]));
            break;
        default:
            echo json_encode([
                "success" => false,
                "mensaje" => "Acción no válida"
            ]);
    }
}
