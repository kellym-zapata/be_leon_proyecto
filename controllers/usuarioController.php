<?php
header("Content-Type: application/json; charset=UTF-8");
require_once '../config/database.php';
require_once '../models/Usuario.php';

$database = new Database();
$db = $database->getConnection();
$usuario = new Usuario($db);

$request_method = $_SERVER["REQUEST_METHOD"];

switch ($request_method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $result = $usuario->buscarPorId($id);
            echo json_encode($result);
        } else {
            $result = $usuario->leer();
            $usuarios_arr = array();
            while ($row = $result->fetch_assoc()) {
                $usuarios_arr[] = $row;
            }
            echo json_encode($usuarios_arr);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        // Detectar si es una creación o una actualización
        if (isset($data->id) && !empty($data->id)) {
            $data->id = intval($data->id);
            if ($usuario->actualizar((array)$data)) {
                echo json_encode(array("message" => "Usuario actualizado correctamente."));
            } else {
                echo json_encode(array("message" => "No se pudo actualizar el usuario."));
            }
        } else {
            if ($usuario->crear((array)$data)) {
                echo json_encode(array("message" => "Usuario creado correctamente."));
            } else {
                echo json_encode(array("message" => "No se pudo crear el usuario."));
            }
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        if ($usuario->eliminar($data->id)) {
            echo json_encode(array("message" => "Usuario eliminado correctamente."));
        } else {
            echo json_encode(array("message" => "No se pudo eliminar el usuario."));
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(array("message" => "Método no permitido."));
        break;
}
?>