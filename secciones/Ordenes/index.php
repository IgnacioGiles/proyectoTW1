<?php include ("../../bd.php");

// Envío de parámetros en la URL o en el método GET
if (isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    // Elimina los datos del pedido 
    $sentencia = $conexion->prepare("DELETE FROM orders WHERE order_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $mensaje = "Registro eliminado";
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

// Consulta pedidos para mostrar como un unico registro - CORREGIDO
$sentencia = $conexion->prepare("SELECT o.*, 
       CONCAT(c.first_name, ' ', c.last_name) as cliente_nombre
FROM orders o 
LEFT JOIN customers c ON o.customer_id = c.customer_id
ORDER BY o.order_date DESC");

$sentencia->execute();
$lista_pedidos = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include("../../templates/header.php"); ?>

<div class="container">
    <h2>Listado de Pedidos</h2>
    
    <?php if(isset($_GET['mensaje'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_GET['mensaje']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-outline-primary" href="crear.php" role="button">
                Nuevo Pedido
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-striped"id="tabla_id">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Cliente</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($lista_pedidos) > 0): ?>
                            <?php foreach($lista_pedidos as $registro): ?>
                            <tr>
                                <td scope="row"><?php echo $registro['order_id']; ?></td>
                                <td><?php echo $registro['cliente_nombre']; ?></td>
                                <td><?php echo $registro['order_date']; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        switch($registro['estado']) {
                                            case 'completado': echo 'success'; break;
                                            case 'anulado': echo 'danger'; break;
                                            case 'procesando': echo 'warning'; break;
                                            default: echo 'secondary';
                                        }
                                    ?>">
                                        <?php echo ucfirst($registro['estado']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a class="btn btn-outline-info btn-sm" 
                                       href="../Order_items/index.php?order_id=<?php echo $registro['order_id']; ?>" 
                                       role="button">Ver Items</a>
                                    <a class="btn btn-outline-warning btn-sm" 
                                       href="editar.php?txtID=<?php echo $registro['order_id']; ?>" 
                                       role="button">Editar</a>
                                    <a class="btn btn-outline-danger btn-sm" 
                                       href="index.php?txtID=<?php echo $registro['order_id']; ?>" 
                                       role="button"
                                       onclick="return confirm('¿Estás seguro de eliminar este pedido?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No hay pedidos registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>             
        </div>    
    </div>
</div>

<?php include("../../templates/footer.php"); ?>