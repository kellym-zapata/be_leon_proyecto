<?php
require_once "models/Usuario.php";

class AuthController
{
    private $usuarioModel;
    private $conn; // declaramos la propiedad para la conexión

    public function __construct($conexion)
    {
        $this->conn = $conexion; // la guardamos
        $this->usuarioModel = new Usuario($conexion);
    }

    public function login($username, $password)
    {
        session_start();

        $query = "SELECT * FROM usuarios WHERE username = ?";
        $stmt = $this->conn->prepare($query); // usamos la conexión guardada
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $usuario = $result->fetch_assoc();


            if (password_verify($password, $usuario["password_hash"])) {

                $_SESSION["user_id"] = $usuario["id"];
                $_SESSION["username"] = $usuario["nombre_completo"];
                $_SESSION["rol"] = $usuario["rol"] ?? 'Invitado';

                header("Location: views/dashboard.php");
                exit();
            }
        }

        // Si falla, redirige al login con error
        header("Location: views/login.php?error=1");
        exit();
    }
}
