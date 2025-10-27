<?php include("../../bd.php");

// Eliminar categoría
if(isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    // Verificar si hay productos usando esta categoría
    $sentencia = $conexion->prepare("SELECT COUNT(*) as total FROM productos WHERE category = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $resultado = $sentencia->fetch(PDO::FETCH_LAZY);
    
    if($resultado['total'] > 0){
        $mensaje = "Error: No se puede eliminar, hay productos asociados a esta categoría";
    } else {
        // Eliminar la categoría
        $sentencia = $conexion->prepare("DELETE FROM categorias WHERE category_id = :id");
        $sentencia->bindParam(":id", $txtID);
        $sentencia->execute();
        $mensaje = "Registro eliminado";
    }
    
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

// Consulta para categorías
$sentencia = $conexion->prepare("SELECT * FROM categorias");
$sentencia->execute();
$lista_categorias = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include("../../templates/header.php"); ?>

<div class="container">
    <h2>Listado de Categorías</h2>
    
    <?php if(isset($_GET['mensaje'])): ?>
        <div class="alert alert-<?php echo (strpos($_GET['mensaje'], 'Error') !== false) ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
            <?php echo $_GET['mensaje']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-outline-primary" href="crear.php" role="button">
                Nueva Categoría
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-striped"id="tabla_id">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($lista_categorias) > 0): ?>
                            <?php foreach($lista_categorias as $registro): ?>
                            <tr>
                                <td scope="row"><?php echo $registro['category_id']; ?></td>
                                <td><?php echo $registro['descripcion']; ?></td>
                                <td>
                                    <a class="btn btn-outline-warning btn-sm" 
                                       href="editar.php?txtID=<?php echo $registro['category_id']; ?>" 
                                       role="button">Editar</a>
                                    <a class="btn btn-outline-danger btn-sm" 
                                       href="index.php?txtID=<?php echo $registro['category_id']; ?>" 
                                       role="button"
                                       onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">No hay categorías registradas</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>             
        </div>    
    </div>
</div>

<?php include("../../templates/footer.php"); ?>