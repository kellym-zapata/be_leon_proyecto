<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once '../controllers/ProductoController.php';

$conn = Database::conectar();
$controller = new ProductoController($conn);

$productos = $controller->obtenerTodos();
$producto = null;
$mensaje = "";

$categorias = $conn->query("SELECT id, nombre FROM categoria");
$clases = $conn->query("SELECT id, nombre FROM clase");

include '../partials/navbar.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Be Leon</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3 class="card-header card-header-be-leon">Administración de Productos</h3>

    <form id="formProducto" method="POST" class="shadow p-4 rounded bg-light">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Referencia</label>
                <input type="text" name="referencia" class="form-control" required>
            </div>
            <div class="form-group col-md-4">
                <label>Categoría</label>
                <select name="categoria_id" class="form-control">
                    <option value="">Seleccione</option>
                    <?php while ($cat = $categorias->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label>Clase</label>
                <select name="clase_id" class="form-control">
                    <option value="">Seleccione</option>
                    <?php while ($cl = $clases->fetch_assoc()): ?>
                        <option value="<?= $cl['id'] ?>"><?= htmlspecialchars($cl['nombre']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label>Precio</label>
                <input type="number" name="precio" step="0.01" class="form-control">
            </div>
            <div class="form-group col-md-6">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Activo</label>
            <select name="activo" class="form-control">
                <option value="1">Sí</option>
                <option value="0">No</option>
            </select>
        </div>

        <div class="btn-group mt-3">
            <button type="submit" class="btn btn-info" value="buscar" data-accion="buscar">Buscar</button>
            <button type="submit" class="btn btn-success" value="guardar" data-accion="guardar">Guardar</button>
            <button type="submit" class="btn btn-secondary" value="limpiar" data-accion="limpiar">Limpiar</button>
            <button type="submit" class="btn btn-danger" value="eliminar" data-accion="eliminar"
                    onclick="return confirm('¿Estás segura de que deseas eliminar este producto?')">Eliminar</button>
        </div>
    </form>

    <h4 class="mt-4">Listado de Productos</h4>
    <div class="table-responsive">
        <table class="table table-striped table-bordered mt-3" id="tablaProductos">
            <thead class="thead-dark">
            <tr>
                <th>Referencia</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Clase</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Activo</th>
                <th>Fecha</th>
            </tr>
            </thead>
            <tbody>
            <!-- Se llena desde JS -->
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="../assets/js/productos.js"></script>
</body>
</html>
