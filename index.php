<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Bike Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dashboard-card {
            transition: transform 0.3s ease;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-bicycle"></i> BIKE STORE
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> <?php echo $_SESSION['usuario']; ?>
                </span>
                <a class="nav-link" href="templates/cerrar.php">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Sección de bienvenida -->
        <div class="welcome-section">
            <div class="row">
                <div class="col-md-8">
                    <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?>!</h1>
                    <p class="lead">Sistema de Gestión de Bike Store</p>
                </div>
                <div class="col-md-4 text-end">
                    <i class="fas fa-bicycle" style="font-size: 4rem; opacity: 0.8;"></i>
                </div>
            </div>
        </div>

        <!-- Tarjetas de módulos -->
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card dashboard-card text-center bg-primary text-white">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x mb-3"></i>
                        <h5 class="card-title">Clientes</h5>
                        <p class="card-text">Gestión de clientes</p>
                        <a href="secciones/Clientes/index.php" class="btn btn-light">Acceder</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card dashboard-card text-center bg-success text-white">
                    <div class="card-body">
                        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                        <h5 class="card-title">Pedidos</h5>
                        <p class="card-text">Gestión de pedidos</p>
                        <a href="secciones/Ordenes/index.php" class="btn btn-light">Acceder</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card dashboard-card text-center bg-warning text-dark">
                    <div class="card-body">
                        <i class="fas fa-bicycle fa-3x mb-3"></i>
                        <h5 class="card-title">Productos</h5>
                        <p class="card-text">Gestión de productos</p>
                        <a href="secciones/Productos/index.php" class="btn btn-dark">Acceder</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card dashboard-card text-center bg-info text-white">
                    <div class="card-body">
                        <i class="fas fa-store fa-3x mb-3"></i>
                        <h5 class="card-title">Tiendas</h5>
                        <p class="card-text">Gestión de tiendas</p>
                        <a href="secciones/stores/index.php" class="btn btn-light">Acceder</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Segunda fila de módulos -->
        <div class="row g-4 mt-2">
            <div class="col-md-3">
                <div class="card dashboard-card text-center bg-secondary text-white">
                    <div class="card-body">
                        <i class="fas fa-boxes fa-3x mb-3"></i>
                        <h5 class="card-title">Inventario</h5>
                        <p class="card-text">Gestión de stock</p>
                        <a href="secciones/stocks/index.php" class="btn btn-light">Acceder</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card dashboard-card text-center bg-dark text-white">
                    <div class="card-body">
                        <i class="fas fa-tags fa-3x mb-3"></i>
                        <h5 class="card-title">Categorías</h5>
                        <p class="card-text">Gestión de categorías</p>
                        <a href="secciones/categorias/index.php" class="btn btn-light">Acceder</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card dashboard-card text-center bg-danger text-white">
                    <div class="card-body">
                        <i class="fas fa-user-cog fa-3x mb-3"></i>
                        <h5 class="card-title">Usuarios</h5>
                        <p class="card-text">Gestión de usuarios</p>
                        <a href="secciones/usuarios/index.php" class="btn btn-light">Acceder</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



<?php include("templates/footer.php");?>

