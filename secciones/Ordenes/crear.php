<?php include("../../bd.php");

if($_POST){
    //recolectamos los datos del metodo post
    $customer_id = (isset($_POST["customer_id"]) ? $_POST["customer_id"] : "");
    $order_date = (isset($_POST["order_date"]) ? $_POST["order_date"] : "");
    $estado = (isset($_POST["estado"]) ? $_POST["estado"] : "pendiente");
    
    /// preparar la conexion de datos - CON ESTADO
    $sentencia = $conexion->prepare("INSERT INTO orders (customer_id, order_date, estado)
    VALUES (:customer_id, :order_date, :estado)");
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":customer_id", $customer_id);
    $sentencia->bindParam(":order_date", $order_date);
    $sentencia->bindParam(":estado", $estado);
    $sentencia->execute();
    
    $mensaje = "Pedido creado correctamente";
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
<div class="card">
    <div class="card-header">Datos del Pedido</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
                <label for="customer_id" class="form-label">Cliente</label>
                <select class="form-select" name="customer_id" id="customer_id" required>
                    <option value="">Seleccione un cliente</option>
                    <?php foreach($lista_clientes as $cliente): ?>
                        <option value="<?php echo $cliente['customer_id']; ?>">
                            <?php echo $cliente['first_name'] . ' ' . $cliente['last_name']; ?> - <?php echo $cliente['email']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="form-text text-muted">Seleccione el cliente</small>
            </div>

            <div class="mb-3">
                <label for="order_date" class="form-label">Fecha del Pedido</label>
                <input type="date" class="form-control" name="order_date" id="order_date"
                 aria-describedby="helpid" value="<?php echo date('Y-m-d'); ?>" required>
                <small id="helpid" class="form-text text-muted">Seleccione la fecha del pedido</small>
            </div>

            <div class="mb-3">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" name="estado" id="estado">
                    <option value="pendiente" selected>Pendiente</option>
                    <option value="procesando">Procesando</option>
                    <option value="completado">Completado</option>
                    <option value="anulado">Anulado</option>
                </select>
                <small id="helpid" class="form-text text-muted">Seleccione el estado del pedido</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Crear Pedido</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<?php include("../../templates/footer.php"); ?>