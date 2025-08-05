<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once '../controllers/PrecioController.php';

$conn = Database::conectar();
$controller = new PrecioController($conn);

// Modo AJAX: para uso con JS (precios.js)
if (isset($_GET['ajax']) || isset($_POST['accion'])) {
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        echo json_encode($controller->obtenerTodos());
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = $_POST['accion'] ?? '';
        switch ($accion) {
            case 'buscar':
                $producto = $controller->buscarPorReferencia($_POST['referencia']);
                echo json_encode([
                    'success' => !!$producto,
                    'data' => $producto,
                    'mensaje' => $producto ? 'Producto encontrado' : 'No encontrado'
                ]);
                break;
            case 'actualizarPrecio':
                $resultado = $controller->actualizarPrecio($_POST['referencia'], $_POST['precio']);
                echo json_encode($resultado);
                break;
            default:
                echo json_encode(['success' => false, 'mensaje' => 'Acción no válida']);
        }
        exit;
    }
}

// Vista tradicional (no AJAX): cargar productos para mostrar
$productos = $controller->obtenerTodos();

include '../partials/navbar.php'

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Be Leon - Gestión de Precios</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3 class="card-header card-header-be-leon">Gestión de Precios de Producto</h3>

        <form id="priceForm" class="shadow p-4 rounded bg-light mt-3">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="referencia">Referencia del Producto</label>
                    <input type="text" class="form-control" id="referencia" name="referencia" placeholder="PROD001" required>
                </div>
                <div class="form-group col-md-5">
                    <label for="descripcion">Descripción (solo lectura)</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="precio">Nuevo Precio</label>
                    <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                </div>
            </div>

            <div class="btn-group mt-3">
                <button type="submit" class="btn btn-info" id="btnBuscar">Buscar</button>
                <button type="submit" class="btn btn-success" id="btnActualizarPrecio">Actualizar Precio</button>
                <button type="button" class="btn btn-secondary" id="btnLimpiar">Limpiar</button>
            </div>
        </form>

        <h4 class="mt-4">Listado de Productos con sus Precios</h4>
        <div class="table-responsive">
            <table class="table table-striped table-bordered mt-3" id="productPriceTable">
                <thead class="thead-dark">
                    <tr>
                        <th>Referencia</th>
                        <th>Descripción</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No hay productos cargados.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="../assets/js/precios.js"></script>
</body>
</html>
