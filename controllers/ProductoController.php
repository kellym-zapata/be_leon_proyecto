<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../config/database.php";
require_once "../models/Producto.php";

class ProductoController
{
    private $productoModel;

    public function __construct($conn)
    {
        $this->productoModel = new Producto($conn);
    }

    public function mostrarVista()
    {
        include "../views/productos.php";
    }

    public function obtenerTodos()
    {
        return $this->productoModel->obtenerTodos();
    }

    public function buscar($referencia)
    {
        $producto = $this->productoModel->buscarPorReferencia($referencia);
        return $producto ?: null;
    }
   
    public function guardar($data)
    {
    $data['categoria_id'] = (int)$data['categoria_id'];
    $data['clase_id'] = (int)$data['clase_id'];
    $data['precio'] = (float)$data['precio'];
    $data['stock'] = (int)$data['stock'];
    $data['activo'] = (int)$data['activo'];

    if ($this->productoModel->existe($data["referencia"])) {
        $exito = $this->productoModel->actualizar($data);
        return [
            "success" => $exito,
            "mensaje" => $exito ? "Producto actualizado correctamente." : "No se pudo actualizar el producto."
        ];
    } else {
        $exito = $this->productoModel->crear($data);
        return [
            "success" => $exito,
            "mensaje" => $exito ? "Producto creado correctamente." : "No se pudo crear el producto."
        ];
    }
    }


    public function eliminar($referencia)
    {
        $exito = $this->productoModel->eliminar($referencia);
        return [
            "success" => $exito,
            "mensaje" => $exito ? "Producto eliminado" : "Error al eliminar"
        ];
    }
}

// Ruteo básico solo si accede directamente al archivo por la URL
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["api"])) {
    $conn = Database::conectar();
    $controller = new ProductoController($conn);
    echo json_encode($controller->obtenerTodos());
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    header('Content-Type: application/json');
    
    $conn = Database::conectar();
    $controller = new ProductoController($conn);
    $data = json_decode(file_get_contents("php://input"), true);
    
    $accion = $data["accion"] ?? '';
    
    switch ($accion) {
        case "guardar":
            echo json_encode($controller->guardar($data));
            break;
        case "buscar":
            $producto = $controller->buscar($data["referencia"]);
            echo json_encode([
                "success" => !!$producto,
                "data" => $producto
            ]);
            break;
        case "eliminar":
            echo json_encode($controller->eliminar($data["referencia"]));
            break;
        case "listar":
            echo json_encode($controller->obtenerTodos());
            break;
        default:
            echo json_encode([
                "success" => false,
                "mensaje" => "Acción no válida"
            ]);
    }
}