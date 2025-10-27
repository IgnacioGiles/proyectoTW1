<?php 
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: ../../login.php");
    exit();
}
include("../../bd.php");

// Verificar si se pasa order_id
$order_id = (isset($_GET['order_id'])) ? $_GET['order_id'] : "";

// Eliminar item del pedido
if(isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    $sentencia = $conexion->prepare("DELETE FROM order_items WHERE order_item_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    
    $mensaje = "Item eliminado del pedido";
    header("Location: index.php?order_id=".$order_id."&mensaje=".$mensaje);
    exit();
}

// Consulta para items del pedido con JOIN para mostrar nombres - CORREGIDO
$sentencia = $conexion->prepare("SELECT oi.*, 
                                        p.product_name,
                                        (oi.price * oi.quantity * (1 - oi.discount/100)) as subtotal
                                 FROM order_items oi
                                 LEFT JOIN productos p ON oi.product_id = p.product_id
                                 WHERE oi.order_id = :order_id
                                 ORDER BY oi.order_item_id");
$sentencia->bindParam(":order_id", $order_id);
$sentencia->execute();
$lista_items = $sentencia->fetchAll(PDO::FETCH_ASSOC);

// Obtener información del pedido
$sentencia_pedido = $conexion->prepare("SELECT o.*, 
                                               CONCAT(c.first_name, ' ', c.last_name) as cliente_nombre
                                        FROM orders o
                                        LEFT JOIN customers c ON o.customer_id = c.customer_id
                                        WHERE o.order_id = :order_id");
$sentencia_pedido->bindParam(":order_id", $order_id);
$sentencia_pedido->execute();
$pedido_info = $sentencia_pedido->fetch(PDO::FETCH_LAZY);

// Calcular total del pedido
$total_pedido = 0;
foreach($lista_items as $item) {
    $total_pedido += $item['subtotal'];
}

?>
<?php include("../../templates/header.php"); ?>

<div class="container">
    <h2>Items del Pedido #<?php echo $order_id; ?></h2>
    
    <?php if($pedido_info): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Información del Pedido</h5>
                <p class="mb-1"><strong>Cliente:</strong> <?php echo $pedido_info['cliente_nombre']; ?></p>
                <p class="mb-1"><strong>Fecha:</strong> <?php echo $pedido_info['order_date']; ?></p>
                <p class="mb-0"><strong>Total del Pedido:</strong> $<?php echo number_format($total_pedido, 2); ?></p>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if(isset($_GET['mensaje'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_GET['mensaje']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-outline-primary" href="crear.php?order_id=<?php echo $order_id; ?>" role="button">
                Agregar Item
            </a>
            <a name="" id="" class="btn btn-outline-secondary" href="../Ordenes/index.php" role="button">
                Volver a Pedidos
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-striped"id="tabla_id">
                    <thead>
                        <tr>
                            <th scope="col">Producto</th>
                            <th scope="col">Cantidad</th>
                            <th scope="col">Precio Unit.</th>
                            <th scope="col">Descuento</th>
                            <th scope="col">Subtotal</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($lista_items) > 0): ?>
                            <?php foreach($lista_items as $registro): ?>
                            <tr>
                                <td><?php echo $registro['product_name']; ?></td>
                                <td><?php echo $registro['quantity']; ?></td>
                                <td>$<?php echo number_format($registro['price'], 2); ?></td>
                                <td><?php echo $registro['discount']; ?>%</td>
                                <td>$<?php echo number_format($registro['subtotal'], 2); ?></td>
                                <td>
                                    <a class="btn btn-outline-warning btn-sm" 
                                       href="editar.php?txtID=<?php echo $registro['order_item_id']; ?>" 
                                       role="button">Editar</a>
                                    <a class="btn btn-outline-danger btn-sm" 
                                       href="index.php?order_id=<?php echo $order_id; ?>&txtID=<?php echo $registro['order_item_id']; ?>" 
                                       role="button"
                                       onclick="return confirm('¿Estás seguro de eliminar este item?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No hay items en este pedido</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>             
        </div>    
    </div>
</div>

<?php include("../../templates/footer.php"); ?>