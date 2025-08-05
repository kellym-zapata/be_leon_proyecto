<?php
session_start();

// Redireccionar si ya hay una sesión activa
if (isset($_SESSION['user_id'])) {
    header('Location: views/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Be Leon - Inicio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-be-leon">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-store"></i> Be Leon
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    </nav>

    <!-- CONTENIDO -->
    <div class="container mt-5 text-center welcome-section">
        <h1 class="mb-4">¡Bienvenido a Be Leon!</h1>
        <p>Gestione su inventario, clientes, precios y stock de manera eficiente.</p>
        <p>Utilice el menú de navegación superior para acceder a las diferentes secciones del sistema.</p>
        <p>¡Esperamos que su experiencia sea productiva!</p>
        <p>Inicie sesión para comenzar.</p>
        <a href="views/login.php" class="btn btn-primary mt-3">
            <i class="fas fa-arrow-right"></i> Iniciar Sesión
        </a>
    </div>

    <!-- FOOTER -->
    <footer class="footer-be-leon mt-5 py-3 text-center">
        <div class="container">
            <p class="mb-1">© 2024 Tienda de cocina Be Leon. Todos los derechos reservados.</p>
            <div>
                <a href="#">Política de Privacidad</a> |
                <a href="#">Términos y Condiciones</a> |
                <a href="#">Contacto</a>
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
