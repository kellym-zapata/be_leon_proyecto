<?php
  include '../partials/navbar.php'
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - Be Leon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3 class="card-header card-header-be-leon">Administración de Usuarios</h3>
    <div class="shadow p-4 rounded bg-light mt-3">
        <form id="formUsuario">
            <input type="hidden" id="usuario_id" name="id">

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="username">Usuario</label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Nombre de usuario" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="nombre_completo">Nombre Completo</label>
                    <input type="text" name="nombre_completo" id="nombre_completo" class="form-control" placeholder="Nombre completo del usuario" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="rol_id">Rol</label>
                    <select name="rol_id" id="rol_id" class="form-control" required>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="password">Contraseña</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Nueva contraseña">
                    <small class="form-text text-muted">Dejar en blanco si no deseas cambiar la contraseña.</small>
                </div>
                <div class="form-group col-md-6">
                    <label for="activo">¿Activo?</label>
                    <select name="activo" id="activo" class="form-control" required>
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>
            </div>
            <div class="btn-group mt-3 mb-3" role="group">
                <button type="button" class="btn btn-info" id="btnBuscar">Buscar</button>
                <button type="submit" class="btn btn-success" id="btnGuardar">Guardar</button>
                <button type="button" class="btn btn-secondary" id="btnLimpiar">Limpiar</button>
                <button type="button" class="btn btn-danger" id="btnEliminar">Eliminar</button>
            </div>
        </form>
    </div>
    <h4 class="mt-4">Usuarios Registrados</h4>
    <div class="table-responsive">
        <table class="table table-striped table-bordered mt-3" id="tablaUsuarios">
            <thead class="thead-dark">
                <tr>
                    <th>Usuario</th>
                    <th>Nombre Completo</th>
                    <th>Rol</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/usuarios.js"></script>
</body>
</html>
