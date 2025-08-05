<?php
   if (session_status() === PHP_SESSION_NONE) session_start();
   
   require_once '../config/database.php';
   require_once '../controllers/ReporteController.php';
   require_once '../vendor/autoload.php';
   
   use PhpOffice\PhpSpreadsheet\Spreadsheet;
   use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
   
   $conn = Database::conectar();
   $controller = new ReporteController($conn);
   
   // CONSULTA AJAX
   if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
       $accion = $_POST['accion'];
   
       if ($accion === 'consultar') {
           $tipo = $_POST['tipo'] ?? '';
           header('Content-Type: application/json');
   
           if ($tipo === 'clientes') {
               echo json_encode($controller->obtenerClientes());
           } elseif ($tipo === 'productos') {
               echo json_encode($controller->obtenerProductos());
           } else {
               echo json_encode([]);
           }
           exit;
       }
   
       // EXPORTAR A EXCEL
       if ($accion === 'exportar') {
           $tipo = $_POST['tipo'] ?? '';
           $datos = [];
   
           if ($tipo === 'productos') {
               $datos = $controller->obtenerProductos();
           } elseif ($tipo === 'clientes') {
               $datos = $controller->obtenerClientes();
           }
   
           if (!empty($datos)) {
               $spreadsheet = new Spreadsheet();
               $sheet = $spreadsheet->getActiveSheet();
   
               $headers = array_keys($datos[0]);
               $sheet->fromArray([$headers], null, 'A1');
               $sheet->fromArray($datos, null, 'A2');
   
               header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
               header("Content-Disposition: attachment; filename=\"{$tipo}_reporte.xlsx\"");
               header('Cache-Control: max-age=0');
   
               $writer = new Xlsx($spreadsheet);
               $writer->save('php://output');
               exit;
           }
       }
   }
   
   include '../partials/navbar.php'
   ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Be Leon - Reportes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3 class="card-header card-header-be-leon">Generar Reportes</h3>

        <div class="shadow p-4 rounded bg-light mt-3">
            <div class="form-group">
                <label for="tipoReporte">Seleccionar tipo de reporte:</label>
                <select class="form-control" id="tipoReporte">
                    <option value="">-- Seleccionar --</option>
                    <option value="productos">Productos</option>
                    <option value="clientes">Clientes</option>
                </select>
            </div>

            <div class="btn-group mt-2">
                <button class="btn btn-info" id="btnGenerar">Generar Reporte</button>
                <button class="btn btn-success ml-2" id="btnExportar" disabled>Exportar a Excel</button>
            </div>
        </div>

        <h4 class="mt-4">Resultado del Reporte</h4>
        <div class="table-responsive">
            <table class="table table-striped table-bordered mt-3" id="tablaReporte">
                <thead class="thead-dark"></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="../assets/js/reportes.js"></script>
</body>
</html>
