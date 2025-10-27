<?php include("../../bd.php");

// Obtener datos actuales del pedido
if(isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    $sentencia = $conexion->prepare("SELECT o.*, 
                                            CONCAT(c.first_name, ' ', c.last_name) as cliente_nombre
                                     FROM orders o
                                     LEFT JOIN customers c ON o.customer_id = c.customer_id
                                     WHERE o.order_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    
    $registro = $sentencia->fetch(PDO::FETCH_LAZY);
    $customer_id = $registro["customer_id"];
    $order_date = $registro["order_date"];
    $estado = $registro["estado"];
    $cliente_nombre = $registro["cliente_nombre"];
}

if($_POST){
    $txtID = (isset($_POST["txtID"])) ? $_POST["txtID"] : "";
    $customer_id = (isset($_POST["customer_id"])) ? $_POST["customer_id"] : "";
    $order_date = (isset($_POST["order_date"])) ? $_POST["order_date"] : "";
    $estado = (isset($_POST["estado"])) ? $_POST["estado"] : "pendiente";
    
    /// preparar la conexion de datos
    $sentencia = $conexion->prepare("UPDATE orders SET 
                                    customer_id = :customer_id,
                                    order_date = :order_date,
                                    estado = :estado 
                                    WHERE order_id = :id");   
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":id", $txtID);
    $sentencia->bindParam(":customer_id", $customer_id);
    $sentencia->bindParam(":order_date", $order_date);
    $sentencia->bindParam(":estado", $estado);
    $sentencia->execute();
    
    $mensaje = "Pedido actualizado correctamente";
    // redirecciona a index.php
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

// Consulta para obtener clientes
$sentencia_clientes = $conexion->prepare("SELECT * FROM customers ORDER BY first_name, last_name");
$sentencia_clientes->execute();
$lista_clientes = $sentencia_clientes->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include("../../templates/header.php"); ?>
<br>
<h2>Editar Pedido</h2>
<div class="card">
    <div class="card-header">Datos del Pedido</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
                <label for="txtID" class="form-label">ID del Pedido:</label>
                <input type="text" value="<?php echo $txtID; ?>" class="form-control" readonly
                name="txtID" id="txtID" aria-describedby="helpid" placeholder="ID pedido">           
            </div>

            <div class="mb-3">
                <label for="customer_id" class="form-label">Cliente</label>
                <select class="form-select" name="customer_id" id="customer_id" required>
                    <option value="">Seleccione un cliente</option>
                    <?php foreach($lista_clientes as $cliente): ?>
                        <option value="<?php echo $cliente['customer_id']; ?>" 
                                <?php echo ($customer_id == $cliente['customer_id']) ? "selected" : ""; ?>>
                            <?php echo $cliente['first_name'] . ' ' . $cliente['last_name']; ?> - <?php echo $cliente['email']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="form-text text-muted">Seleccione el cliente</small>
            </div>

            <div class="mb-3">
                <label for="order_date" class="form-label">Fecha del Pedido</label>
                <input type="date" value="<?php echo $order_date; ?>" class="form-control" 
                name="order_date" id="order_date" aria-describedby="helpid" required>
                <small id="helpid" class="form-text text-muted">Seleccione la fecha del pedido</small>
            </div>

            <div class="mb-3">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" name="estado" id="estado">
                    <option value="pendiente" <?php echo ($estado == 'pendiente') ? "selected" : ""; ?>>Pendiente</option>
                    <option value="completado" <?php echo ($estado == 'completado') ? "selected" : ""; ?>>Completado</option>
                    <option value="anulado" <?php echo ($estado == 'anulado') ? "selected" : ""; ?>>Anulado</option>
                    <option value="procesando" <?php echo ($estado == 'procesando') ? "selected" : ""; ?>>Procesando</option>
                </select>
                <small id="helpid" class="form-text text-muted">Seleccione el estado del pedido</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Actualizar Pedido</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<?php include("../../templates/footer.php"); ?>