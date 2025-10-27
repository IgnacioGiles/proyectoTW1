<?php 
$url_base="http://localhost/bike_store/"?>
<!doctype html>
<html lang="es">
    <head>
        <title>Bike_Store</title>
         <!-- Required meta tags -->
         <meta charset="utf-8" />
         <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
         />

         <!-- Bootstrap CSS v5.2.1 -->
         <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"                    
         />

         <script src="https://code.jquery.com/jquery-3.7.1.min.js" 
         integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" 
         crossorigin="anonymous"></script>

         <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />  
         <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
              <!-- sweeetalert ventanas de dialogo -->
         <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

          <!-- AGREGAR ESTA LÍNEA -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        

    </head>

    <body>
 <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">BIKE STORE</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo $url_base;?>">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base;?>/secciones/Categorias/index.php">Categorias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base;?>secciones/Clientes/index.php">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base;?>/secciones/Productos/index.php">Producto</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base;?>/secciones/Ordenes/index.php">Pedidos</a>
                    </li>
                    
                     <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base;?>secciones/stores/index.php">Tiendas</a>
                     </li>
                     <li class="nav-item">
                     <a class="nav-link" href="<?php echo $url_base;?>secciones/stocks/index.php">Inventario</a>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $url_base;?>/secciones/Usuarios/index.php">Usuarios</a>
                    </li> 
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="<?php echo $url_base; ?>/templates/cerrar.php">
                            Cerrar Sesión
                        </a>
                        
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
       <main class="container"></main>