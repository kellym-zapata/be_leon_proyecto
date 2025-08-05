<?php
require '../vendor/autoload.php';
require_once '../config/database.php';
require_once '../controllers/ReporteController.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$tipo = $_GET['tipo'] ?? '';
$conn = Database::conectar();
$controller = new ReporteController($conn);

$data = [];
$headers = [];

if ($tipo === 'clientes') {
    $data = $controller->obtenerClientes();
    $headers = ['ID', 'Nombre', 'Apellidos', 'Email', 'Teléfono'];
} elseif ($tipo === 'productos') {
    $data = $controller->obtenerProductos();
    $headers = ['Referencia', 'Descripción', 'Precio', 'Stock'];
} else {
    exit('Tipo de reporte no válido.');
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->fromArray($headers, NULL, 'A1');
$sheet->fromArray($data, NULL, 'A2');

$writer = new Xlsx($spreadsheet);
$filename = "reporte_" . $tipo . "_" . date('Ymd_His') . ".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
$writer->save("php://output");
exit;
