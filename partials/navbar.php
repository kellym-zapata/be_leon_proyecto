<!-- navbar.php -->
<nav class="navbar navbar-expand-lg navbar-be-leon">
    <a class="navbar-brand" href="dashboard.php">Be Leon</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>        
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <?php
            $menu = [
                'dashboard.php' => 'Inicio',
                'productos.php' => 'Productos',
                'clientes.php' => 'Clientes',
                'precios.php' => 'Precios',
                'stock.php' => 'Stock',
                'reportes.php' => 'Reportes',
                'usuarios.php' => 'Usuarios',
                '../logout.php' => 'Salir'
            ];

            $currentPage = basename($_SERVER['PHP_SELF']); // Obtener la página actual

            foreach ($menu as $url => $nombre):
                $active = ($currentPage === basename($url)) ? 'active' : '';
            ?>
                <li class="nav-item <?= $active ?>">
                    <a class="nav-link" href="<?= $url ?>"><?= $nombre ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>
