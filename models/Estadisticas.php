<?php
require_once __DIR__ . '../config/database.php';

function contarRegistros($tabla) {
    $conn = Database::conectar();
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM $tabla");
    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultado['total'];
}
