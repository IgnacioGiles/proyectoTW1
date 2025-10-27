<?php include("../../bd.php");

// Consulta para stocks con JOIN para mostrar nombres
$sentencia = $conexion->prepare("SELECT s.store_id, s.product_id, s.quantity,
                                        st.store_name,
                                        p.product_name
                                 FROM stocks s
                                 LEFT JOIN stores st ON s.store_id = st.store_id
                                 LEFT JOIN productos p ON s.product_id = p.product_id
                                 ORDER BY st.store_name, p.product_name");
$sentencia->execute();
$lista_stocks = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include("../../templates/header.php"); ?>

<div class="container">
    <h2>Listado de Inventario</h2>

    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-outline-primary" href="crear.php" role="button">
                Nuevo Registro de Stock
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-striped"id="tabla_id">
                    <thead>
                        <tr>
                            <th scope="col">Tienda</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($lista_stocks) > 0): ?>
                            <?php foreach($lista_stocks as $registro): ?>
                            <tr>
                                <td><?php echo $registro['store_name']; ?></td>
                                <td><?php echo $registro['product_name']; ?></td>
                                <td><?php echo $registro['quantity']; ?> unidades</td>
                                <td>
                                    <a class="btn btn-outline-warning btn-sm" 
                                       href="editar.php?store_id=<?php echo $registro['store_id']; ?>&product_id=<?php echo $registro['product_id']; ?>" 
                                       role="button">Editar</a>
                                    <!-- ELIMINADO EL BOTÓN ELIMINAR -->
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No hay registros de stock</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>             
        </div>    
    </div>
</div>

<?php include("../../templates/footer.php"); ?>