<?php 
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: ../../login.php");
    exit();
}
include("../../bd.php");

// Obtener datos actuales del item
if(isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    $sentencia = $conexion->prepare("SELECT oi.*, p.product_name 
                                     FROM order_items oi
                                     LEFT JOIN productos p ON oi.product_id = p.product_id
                                     WHERE oi.order_item_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    
    $registro = $sentencia->fetch(PDO::FETCH_LAZY);
    $order_id = $registro["order_id"];
    $product_id = $registro["product_id"];
    $quantity = $registro["quantity"];
    $price = $registro["price"];
    $discount = $registro["discount"];
    $product_name = $registro["product_name"];
}

if($_POST){
    $txtID = (isset($_POST["txtID"])) ? $_POST["txtID"] : "";
    $order_id = (isset($_POST["order_id"])) ? $_POST["order_id"] : "";
    $quantity = (isset($_POST["quantity"])) ? $_POST["quantity"] : "";
    $price = (isset($_POST["price"])) ? $_POST["price"] : "";
    $discount = (isset($_POST["discount"])) ? $_POST["discount"] : "0";
    
    /// preparar la conexion de datos
    $sentencia = $conexion->prepare("UPDATE order_items SET 
                                    quantity = :quantity,
                                    price = :price,
                                    discount = :discount 
                                    WHERE order_item_id = :id");   
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":id", $txtID);
    $sentencia->bindParam(":quantity", $quantity);
    $sentencia->bindParam(":price", $price);
    $sentencia->bindParam(":discount", $discount);
    $sentencia->execute();
    
    $mensaje = "Item actualizado";
    // redirecciona a index.php
    header("Location: index.php?order_id=".$order_id."&mensaje=".$mensaje);
    exit();
}

// Consulta para obtener productos - CORREGIDO
$sentencia_productos = $conexion->prepare("SELECT * FROM productos");
$sentencia_productos->execute();
$lista_productos = $sentencia_productos->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include("../../templates/header.php"); ?>
<br>
<h2>Editar Item del Pedido</h2>
<div class="card">
    <div class="card-header">Datos del Item</div>
    <div class="card-body">
        <form action="" method="post">

            <input type="hidden" name="txtID" value="<?php echo $txtID; ?>">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

            <div class="mb-3">
                <label class="form-label">Producto:</label>
                <input type="text" class="form-control" value="<?php echo $product_name; ?>" readonly>
                <small class="form-text text-muted">Producto (no editable)</small>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Cantidad</label>
                <input type="number" value="<?php echo $quantity; ?>" class="form-control" 
                name="quantity" id="quantity" aria-describedby="helpid" placeholder="Cantidad" min="1" required>
                <small id="helpid" class="form-text text-muted">Ingrese la cantidad</small>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Precio Unitario</label>
                <input type="number" step="0.01" value="<?php echo $price; ?>" class="form-control" 
                name="price" id="price" aria-describedby="helpid" placeholder="Precio" min="0" required>
                <small id="helpid" class="form-text text-muted">Ingrese el precio unitario</small>
            </div>

            <div class="mb-3">
                <label for="discount" class="form-label">Descuento (%)</label>
                <input type="number" step="0.01" value="<?php echo $discount; ?>" class="form-control" 
                name="discount" id="discount" aria-describedby="helpid" placeholder="Descuento" min="0" max="100">
                <small id="helpid" class="form-text text-muted">Ingrese el descuento porcentual</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Actualizar Item</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php?order_id=<?php echo $order_id; ?>" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include("../../templates/footer.php"); ?>