<?php
require_once __DIR__ . '/config/database.php';
require_once "controllers/AuthController.php";

$conn = Database::conectar(); 

$authController = new AuthController($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->login($_POST['username'], $_POST['password']);
}