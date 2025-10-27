<?php 
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: ../../login.php");
    exit();
}
include("../../bd.php");

$order_id = (isset($_GET['order_id'])) ? $_GET['order_id'] : "";

if($_POST){
    //recolectamos los datos del metodo post
    $order_id = (isset($_POST["order_id"]) ? $_POST["order_id"] : "");
    $product_id = (isset($_POST["product_id"]) ? $_POST["product_id"] : "");
    $quantity = (isset($_POST["quantity"]) ? $_POST["quantity"] : "");
    $price = (isset($_POST["price"]) ? $_POST["price"] : "");
    $discount = (isset($_POST["discount"]) ? $_POST["discount"] : "0");
    
    /// preparar la conexion de datos
    $sentencia = $conexion->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, discount)
    VALUES (:order_id, :product_id, :quantity, :price, :discount)");
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":order_id", $order_id);
    $sentencia->bindParam(":product_id", $product_id);
    $sentencia->bindParam(":quantity", $quantity);
    $sentencia->bindParam(":price", $price);
    $sentencia->bindParam(":discount", $discount);
    $sentencia->execute();
    
    $mensaje = "Item agregado al pedido";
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
<div class="card">
    <div class="card-header">Agregar Item al Pedido #<?php echo $order_id; ?></div>
    <div class="card-body">
        <form action="" method="post">

            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

            <div class="mb-3">
                <label for="product_id" class="form-label">Producto</label>
                <select class="form-select" name="product_id" id="product_id" required>
                    <option value="">Seleccione un producto</option>
                    <?php foreach($lista_productos as $producto): ?>
                        <option value="<?php echo $producto['product_id']; ?>" 
                                data-price="<?php echo $producto['price']; ?>"
                                data-discount="<?php echo $producto['discount']; ?>">
                            <?php echo $producto['product_name']; ?> - 
                            $<?php echo $producto['price']; ?>
                            <?php if(isset($producto['discount']) && $producto['discount'] > 0): ?>
                                (<?php echo $producto['discount']; ?>% desc.)
                            <?php endif; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="form-text text-muted">Seleccione el producto</small>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Cantidad</label>
                <input type="number" class="form-control" name="quantity" id="quantity"
                 aria-describedby="helpid" placeholder="Cantidad" min="1" required>
                <small id="helpid" class="form-text text-muted">Ingrese la cantidad</small>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Precio Unitario</label>
                <input type="number" step="0.01" class="form-control" name="price" id="price"
                 aria-describedby="helpid" placeholder="Precio" min="0" required>
                <small id="helpid" class="form-text text-muted">Ingrese el precio unitario</small>
            </div>

            <div class="mb-3">
                <label for="discount" class="form-label">Descuento (%)</label>
                <input type="number" step="0.01" class="form-control" name="discount" id="discount"
                 aria-describedby="helpid" placeholder="Descuento" min="0" max="100" value="0">
                <small id="helpid" class="form-text text-muted">Ingrese el descuento porcentual (opcional)</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Agregar Item</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php?order_id=<?php echo $order_id; ?>" role="button">Cancelar</a>
        </form>
    </div>
</div>

<script>
// Auto-completar precio cuando se selecciona producto
document.getElementById('product_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    const discount = selectedOption.getAttribute('data-discount');
    
    if(price) {
        document.getElementById('price').value = price;
    }
    if(discount) {
        document.getElementById('discount').value = discount;
    }
});
</script>

<?php include("../../templates/footer.php"); ?>