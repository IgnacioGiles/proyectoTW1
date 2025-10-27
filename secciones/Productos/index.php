<?php include ("../../bd.php");

// Envío de parámetros en la URL o en el método GET
if (isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    // Buscar esa imagen en archivos relacionado con el producto
    $sentencia = $conexion->prepare("SELECT foto FROM productos WHERE product_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $registro_recuperado = $sentencia->fetch(PDO::FETCH_LAZY);
    
    // Buscar el archivo para eliminarlo
    if(isset($registro_recuperado["foto"]) && $registro_recuperado["foto"] != ""){
        if(file_exists("./img/".$registro_recuperado["foto"])){
            unlink("./img/".$registro_recuperado["foto"]);
        }
    }

    // Elimina los datos del producto 
    $sentencia = $conexion->prepare("DELETE FROM productos WHERE product_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $mensaje = "Registro eliminado";
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

// Consulta para productos - CORREGIDO: p.category en lugar de p.category_id
$sentencia = $conexion->prepare("SELECT p.*, 
       c.descripcion as categoria 
FROM productos p 
LEFT JOIN categorias c ON p.category = c.category_id");
$sentencia->execute();
$lista_productos = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include("../../templates/header.php"); ?>

<div class="container">
    <h2>Listado de productos</h2>
    
    <?php if(isset($_GET['mensaje'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_GET['mensaje']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-outline-primary" href="crear.php" role="button">
                Nuevo Producto
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-striped" id="tabla_id">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Foto</th>
                            <th scope="col">Model Year</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($lista_productos) > 0): ?>
                            <?php foreach($lista_productos as $registro): ?>
                            <tr>
                                <td scope="row"><?php echo $registro['product_id']; ?></td>
                                <td><?php echo $registro['product_name']; ?></td>
                                <td>
                                    <?php if(!empty($registro['foto'])): ?>
                                        <img width="50" src="img/<?php echo $registro['foto']; ?>" 
                                             class="img-fluid rounded" alt="Producto imagen"/>
                                    <?php else: ?>
                                        <span class="text-muted">Sin imagen</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $registro['model_year']; ?></td>
                                <td>$<?php echo number_format($registro['price'], 2); ?></td>
                                <td><?php echo $registro['categoria'] ?? 'Sin categoría'; ?></td>
                                <td>
                                    <a class="btn btn-outline-warning btn-sm" 
                                       href="editar.php?txtID=<?php echo $registro['product_id']; ?>" 
                                       role="button">Editar</a>
                                       
                                    <!--<a class="btn btn-outline-danger btn-sm" 
                                       href="index.php?txtID=<?php echo $registro['product_id']; ?>" 
                                       role="button"
                                       onclick="return confirm('¿Estás seguro de eliminar este producto?')">Eliminar</a>
                                    -->
                                    <a class="btn btn-outline-danger btn-sm" 
                                        href="#" 
                                        role="button"
                                        onclick="borrar(<?php echo $registro['product_id']; ?>)">Eliminar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No hay productos registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>             
        </div>    
    </div>
</div>

<?php include("../../templates/footer.php"); ?>