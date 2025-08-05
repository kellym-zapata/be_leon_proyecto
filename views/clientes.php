<?php
session_start();
require_once "../config/database.php";
require_once "../controllers/ClienteController.php";

// Redirigir si no está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: ../views/login.php');
    exit();
}
$conn = Database::conectar();
$controller = new ClienteController($conn);
$cliente = null;

// Procesamiento de formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['buscar'])) {
        $cliente = $controller->buscar($_POST['documento']);
    } elseif (isset($_POST['guardar'])) {
        // Si el cliente existe, actualiza. Si no, lo crea.
        $existe = $controller->buscar($_POST['documento']);
        if ($existe) {
            $controller->editar($_POST);
            $mensaje = "Cliente actualizado correctamente.";
        } else {
            $controller->crear($_POST);
            $mensaje = "Cliente creado correctamente.";
        }
        $cliente = $controller->buscar($_POST['documento']);
    } elseif (isset($_POST['eliminar'])) {
        $controller->eliminar($_POST['documento']);
        $cliente = null;
        $mensaje = "Cliente eliminado.";
    } elseif (isset($_POST['limpiar'])) {
        $cliente = null;
        $mensaje = "Formulario limpiado.";
    }
}

// Datos para los select
$tiposDoc = $controller->obtenerTiposDocumento();
$departamentos = $controller->obtenerDepartamentos();
$ciudades = $controller->obtenerCiudades();
$sexos = $controller->obtenerSexos();

// Obtener lista de clientes
$listaClientes = $cliente ? [$cliente] : $controller->obtenerTodos();

include '../partials/navbar.php'
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3 class="card-header card-header-be-leon">Administración de Clientes</h3>
        <form method="POST" class="shadow p-4 rounded bg-light">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Documento</label>
                    <input type="text" name="documento" class="form-control" value="<?= htmlspecialchars($cliente['documento'] ?? '') ?>" required <?= isset($cliente) ? 'readonly' : '' ?>>
                </div>
                <div class="form-group col-md-2">
                    <label>Tipo Doc</label>
                    <select name="id_tipodocumento" class="form-control">
                        <?php foreach ($tiposDoc as $tipo): ?>
                            <option value="<?= $tipo['sg'] ?>" <?= ($cliente['id_tipodocumento'] ?? '') == $tipo['sg'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tipo['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre_completo" class="form-control" value="<?= htmlspecialchars($cliente['nombre_completo'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-2">
                    <label>Sexo</label>
                    <select name="sexo" class="form-control">
                        <?php foreach ($sexos as $sexo): ?>
                            <option value="<?= $sexo['co'] ?>" <?= ($cliente['sexo'] ?? '') == $sexo['co'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($sexo['descripcion']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Fecha Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" class="form-control" value="<?= $cliente['fecha_nacimiento'] ?? '' ?>">
                </div>
                <div class="form-group col-md-6">
                    <label>Correo</label>
                    <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($cliente['correo'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>">
                </div>
                <div class="form-group col-md-4">
                    <label>Departamento</label>
                    <select name="id_departamento" class="form-control">
                        <?php foreach ($departamentos as $dpto): ?>
                            <option value="<?= $dpto['id'] ?>" <?= ($cliente['id_departamento'] ?? '') == $dpto['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dpto['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Ciudad</label>
                    <select name="id_ciudad" class="form-control">
                        <?php foreach ($ciudades as $ciudad): ?>
                            <option value="<?= $ciudad['id'] ?>" <?= ($cliente['id_ciudad'] ?? '') == $ciudad['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ciudad['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($cliente['direccion'] ?? '') ?>">
            </div>
            <div class="btn-group mt-3">
                <button type="submit" name="buscar" class="btn btn-info">Buscar</button>
                <button type="submit" name="guardar" class="btn btn-success">Guardar</button>
                <button type="submit" name="limpiar" class="btn btn-secondary">Limpiar</button>
                <button type="submit" name="eliminar" class="btn btn-danger" onclick="return confirm('¿Está seguro de eliminar este cliente?')">Eliminar</button>
            </div>
        </form>
        <?php if (!empty($listaClientes)): ?>
            <h3 class="mt-4">Listado de Clientes</h3>
            <div class="table-responsive">
            <table class="table table-striped table-bordered mt-3" id="ClientTable">
                <thead class="thead-dark">
                    <tr>
                        <th>Documento</th>
                        <th>Tipo</th>
                        <th>Nombre</th>
                        <th>Sexo</th>
                        <th>Nacimiento</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Dpto</th>
                        <th>Ciudad</th>
                        <th>Dirección</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaClientes as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['documento']) ?></td>
                            <td><?= htmlspecialchars($c['id_tipodocumento']) ?></td>
                            <td><?= htmlspecialchars($c['nombre_completo']) ?></td>
                            <td><?= htmlspecialchars($c['sexo']) ?></td>
                            <td><?= htmlspecialchars($c['fecha_nacimiento']) ?></td>
                            <td><?= htmlspecialchars($c['correo']) ?></td>
                            <td><?= htmlspecialchars($c['telefono']) ?></td>
                            <td><?= htmlspecialchars($c['id_departamento']) ?></td>
                            <td><?= htmlspecialchars($c['id_ciudad']) ?></td>
                            <td><?= htmlspecialchars($c['direccion']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-muted mt-4">No hay clientes registrados aún.</p>
        <?php endif; ?>
    </div>
</body>
</html>
