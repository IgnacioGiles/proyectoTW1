<?php include("../../bd.php");

// Obtener datos actuales
if(isset($_GET['store_id']) && isset($_GET['product_id'])){
    $store_id = (isset($_GET['store_id'])) ? $_GET['store_id'] : "";
    $product_id = (isset($_GET['product_id'])) ? $_GET['product_id'] : "";
    
    $sentencia = $conexion->prepare("SELECT s.*, st.store_name, p.product_name 
                                     FROM stocks s
                                     LEFT JOIN stores st ON s.store_id = st.store_id
                                     LEFT JOIN productos p ON s.product_id = p.product_id
                                     WHERE s.store_id = :store_id AND s.product_id = :product_id");
    $sentencia->bindParam(":store_id", $store_id);
    $sentencia->bindParam(":product_id", $product_id);
    $sentencia->execute();
    
    $registro = $sentencia->fetch(PDO::FETCH_LAZY);
    $quantity = $registro["quantity"];
    $store_name = $registro["store_name"];
    $product_name = $registro["product_name"];
}

if($_POST){
    $store_id = (isset($_POST["store_id"])) ? $_POST["store_id"] : "";
    $product_id = (isset($_POST["product_id"])) ? $_POST["product_id"] : "";
    $quantity = (isset($_POST["quantity"])) ? $_POST["quantity"] : "";
    
    /// preparar la conexion de datos
    $sentencia = $conexion->prepare("UPDATE stocks SET quantity = :quantity 
                                    WHERE store_id = :store_id AND product_id = :product_id");   
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":store_id", $store_id);
    $sentencia->bindParam(":product_id", $product_id);
    $sentencia->bindParam(":quantity", $quantity);
    $sentencia->execute();
    
    $mensaje = "Registro de stock actualizado";
    // redirecciona a index.php
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

?>
<?php include("../../templates/header.php"); ?>
<br>
<h2>Editar Stock</h2>
<div class="card">
    <div class="card-header">Datos del Stock</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
                <label class="form-label">Tienda:</label>
                <input type="text" class="form-control" value="<?php echo $store_name; ?>" readonly>
                <input type="hidden" name="store_id" value="<?php echo $store_id; ?>">
                <small class="form-text text-muted">Tienda (no editable)</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Producto:</label>
                <input type="text" class="form-control" value="<?php echo $product_name; ?>" readonly>
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <small class="form-text text-muted">Producto (no editable)</small>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Cantidad en Stock</label>
                <input type="number" value="<?php echo $quantity; ?>" class="form-control" 
                name="quantity" id="quantity" aria-describedby="helpid" placeholder="Cantidad" min="0" required>
                <small id="helpid" class="form-text text-muted">Ingrese la cantidad en stock</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Actualizar Stock</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<?php include("../../templates/footer.php"); ?>