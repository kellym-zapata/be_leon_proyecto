<?php
   if (session_status() === PHP_SESSION_NONE) {
       session_start();
   }
   
   require_once '../config/database.php';
   require_once '../controllers/StockController.php';
   
   $conn = Database::conectar();
   $controller = new StockController($conn);
   
   // Modo API/AJAX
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
                   $referencia = $_POST['referencia'] ?? $_POST['referenciaProducto'] ?? '';
                   $producto = $controller->buscarPorReferencia($referencia);
                   echo json_encode([
                       'success' => !!$producto,
                       'data' => $producto,
                       'mensaje' => $producto ? 'Producto encontrado' : 'No encontrado'
                   ]);
                   break;
   
               case 'actualizarStock':
                   $referencia = $_POST['referencia'] ?? $_POST['referenciaProducto'] ?? '';
                   $stock = $_POST['stock'] ?? $_POST['nuevoStock'] ?? 0;
                   $resultado = $controller->actualizarStock($referencia, $stock);
                   echo json_encode($resultado);
                   break;
   
               default:
                   echo json_encode(['success' => false, 'mensaje' => 'Acción no válida']);
           }
           exit;
       }
   }
   
   $productos = $controller->obtenerTodos();

   include '../partials/navbar.php'
   ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Be Leon - Gestión de Stock</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3 class="card-header card-header-be-leon">Gestión de Stock de Producto</h3>

        <form id="stockForm" class="shadow p-4 rounded bg-light mt-3">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="referenciaProducto">Referencia del Producto</label>
                    <input type="text" class="form-control" id="referenciaProducto" name="referenciaProducto" placeholder="PROD001" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="descripcionProducto">Descripción (solo lectura)</label>
                    <input type="text" class="form-control" id="descripcionProducto" name="descripcionProducto" readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="nuevoStock">Nuevo Stock</label>
                    <input type="number" class="form-control" id="nuevoStock" name="nuevoStock" min="0">
                </div>
                <div class="form-group col-md-6">
                    <label for="stockActual">Stock Actual (solo lectura)</label>
                    <input type="number" class="form-control" id="stockActual" name="stockActual" readonly>
                </div>
            </div>

            <div class="btn-group mt-3">
                <button type="button" class="btn btn-info" id="btnBuscarStock">Buscar</button>
                <button type="button" class="btn btn-success" id="btnActualizarStock" disabled>Actualizar Stock</button>
                <button type="button" class="btn btn-secondary" id="btnLimpiarStock">Limpiar</button>
            </div>
        </form>

        <h4 class="mt-4">Listado de Productos con su Stock</h4>
        <div class="table-responsive">
            <table class="table table-striped table-bordered mt-3" id="stockTable">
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
                    <?php if (!empty($productos)): ?>
                        <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?= htmlspecialchars($producto['referencia']) ?></td>
                            <td><?= htmlspecialchars($producto['descripcion']) ?></td>
                            <td><?= htmlspecialchars($producto['categoria']) ?></td>
                            <td><?= number_format($producto['precio'], 2, ',', '.') ?></td>
                            <td><?= htmlspecialchars($producto['stock']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No hay productos cargados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="../assets/js/stock.js"></script>
</body>
</html>
