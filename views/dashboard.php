<?php
   session_start();
   if (!isset($_SESSION['username'])) {
       header("Location: login.php");
       exit;
   }
   
   require_once '../config/database.php';
   require_once '../models/Producto.php';
   require_once '../models/Cliente.php';
   require_once '../models/Usuario.php';
      
   $conn = Database::conectar();
   
   $productoModel = new Producto($conn);
   $clienteModel = new Cliente($conn);
   $usuarioModel = new Usuario($conn);
   
   $totalProductos = $productoModel->contarProductos();
   $totalClientes = $clienteModel->contarClientes();
   $totalUsuarios = $usuarioModel->contarUsuarios();

   include '../partials/navbar.php'
   
   ?>
<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="UTF-8">
      <title>Be Leon - Dashboard</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
      <link href="../assets/css/styles.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   </head>
   <body>
      <div class="container mt-5 text-center">
         <h1>¡Bienvenido al panel, <?php echo $_SESSION['username']; ?>!</h1>
         <p class="lead">Administra tu tienda de cocina de forma eficiente desde aquí.</p>
      </div>
      <div class="row-metricas mt-4">
         <div class="tarjeta-metrica">
            <div class="card shadow text-center">
               <div class="card-body">
                  <h5 class="card-title">Productos</h5>
                  <p class="card-text display-6"><?= $totalProductos ?></p>
               </div>
            </div>
         </div>
         <div class="tarjeta-metrica">
            <div class="card shadow text-center">
               <div class="card-body">
                  <h5 class="card-title">Clientes</h5>
                  <p class="card-text display-6"><?= $totalClientes ?></p>
               </div>
            </div>
         </div>
         <div class="tarjeta-metrica">
            <div class="card shadow text-center">
               <div class="card-body">
                  <h5 class="card-title">Usuarios</h5>
                  <p class="card-text display-6"><?= $totalUsuarios ?></p>
               </div>
            </div>
         </div>
      </div>
   </body>
</html>