<?php include("../../bd.php");

// Eliminar tienda
if(isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    // Verificar si hay stock asociado a esta tienda
    $sentencia = $conexion->prepare("SELECT COUNT(*) as total FROM stocks WHERE store_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $resultado = $sentencia->fetch(PDO::FETCH_LAZY);
    
    if($resultado['total'] > 0){
        $mensaje = "Error: No se puede eliminar, hay stock asociado a esta tienda";
    } else {
        // Eliminar la tienda
        $sentencia = $conexion->prepare("DELETE FROM stores WHERE store_id = :id");
        $sentencia->bindParam(":id", $txtID);
        $sentencia->execute();
        $mensaje = "Registro eliminado";
    }
    
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

// Consulta para tiendas con productos y cantidades
$sentencia = $conexion->prepare("SELECT s.*, 
       (SELECT COUNT(*) FROM stocks WHERE store_id = s.store_id) as total_productos,
       (SELECT GROUP_CONCAT(CONCAT(p.product_name, ' (', st.quantity, ' unidades)') SEPARATOR '\n') 
        FROM stocks st 
        JOIN productos p ON st.product_id = p.product_id 
        WHERE st.store_id = s.store_id) as productos_info
FROM stores s");
$sentencia->execute();
$lista_stores = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include("../../templates/header.php"); ?>

<div class="container">
    <h2>Listado de Tiendas</h2>
    
    <?php if(isset($_GET['mensaje'])): ?>
        <div class="alert alert-<?php echo (strpos($_GET['mensaje'], 'Error') !== false) ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
            <?php echo $_GET['mensaje']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-outline-primary" href="crear.php" role="button">
                Nueva Tienda
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-striped"id="tabla_id">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre Tienda</th>
                            <th scope="col">Teléfono</th>
                            <th scope="col">Ciudad</th>
                            <th scope="col">Total Productos</th>
                            <th scope="col">Productos en Stock</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($lista_stores) > 0): ?>
                            <?php foreach($lista_stores as $registro): ?>
                            <tr>
                                <td scope="row"><?php echo $registro['store_id']; ?></td>
                                <td><?php echo $registro['store_name']; ?></td>
                                <td><?php echo $registro['phone']; ?></td>
                                <td><?php echo $registro['city']; ?></td>
                                <td><?php echo $registro['total_productos']; ?> productos</td>
                                <td>
                                    <?php if(!empty($registro['productos_info'])): ?>
                                        <div style="font-size: 0.9rem; line-height: 1.4;">
                                            <?php 
                                            $productos = explode("\n", $registro['productos_info']);
                                            foreach($productos as $producto):
                                            ?>
                                                <div>• <?php echo $producto; ?></div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">Sin productos</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a class="btn btn-outline-warning btn-sm" 
                                       href="editar.php?txtID=<?php echo $registro['store_id']; ?>" 
                                       role="button">Editar</a>
                                    <a class="btn btn-outline-danger btn-sm" 
                                       href="index.php?txtID=<?php echo $registro['store_id']; ?>" 
                                       role="button"
                                       onclick="return confirm('¿Estás seguro de eliminar esta tienda?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No hay tiendas registradas</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>             
        </div>    
    </div>
</div>

<?php include("../../templates/footer.php"); ?>