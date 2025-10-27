<?php include("../../bd.php");

if($_POST){
    //recolectamos los datos del metodo post
    $store_id = (isset($_POST["store_id"]) ? $_POST["store_id"] : "");
    $product_id = (isset($_POST["product_id"]) ? $_POST["product_id"] : "");
    $quantity = (isset($_POST["quantity"]) ? $_POST["quantity"] : "");
    
    /// preparar la conexion de datos
    $sentencia = $conexion->prepare("INSERT INTO stocks (store_id, product_id, quantity)
    VALUES (:store_id, :product_id, :quantity)");
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":store_id", $store_id);
    $sentencia->bindParam(":product_id", $product_id);
    $sentencia->bindParam(":quantity", $quantity);
    $sentencia->execute();
    
    $mensaje = "Registro de stock agregado";
    // redirecciona a index.php
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

// Consulta para obtener tiendas
$sentencia_tiendas = $conexion->prepare("SELECT * FROM stores");
$sentencia_tiendas->execute();
$lista_tiendas = $sentencia_tiendas->fetchAll(PDO::FETCH_ASSOC);

// Consulta para obtener productos
$sentencia_productos = $conexion->prepare("SELECT * FROM productos");
$sentencia_productos->execute();
$lista_productos = $sentencia_productos->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include("../../templates/header.php"); ?>
<br>
<div class="card">
    <div class="card-header">Datos del Stock</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
                <label for="store_id" class="form-label">Tienda</label>
                <select class="form-select" name="store_id" id="store_id" required>
                    <option value="">Seleccione una tienda</option>
                    <?php foreach($lista_tiendas as $tienda): ?>
                        <option value="<?php echo $tienda['store_id']; ?>">
                            <?php echo $tienda['store_name']; ?> - <?php echo $tienda['city']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="form-text text-muted">Seleccione la tienda</small>
            </div>

            <div class="mb-3">
                <label for="product_id" class="form-label">Producto</label>
                <select class="form-select" name="product_id" id="product_id" required>
                    <option value="">Seleccione un producto</option>
                    <?php foreach($lista_productos as $producto): ?>
                        <option value="<?php echo $producto['product_id']; ?>">
                            <?php echo $producto['product_name']; ?> - $<?php echo $producto['price']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="form-text text-muted">Seleccione el producto</small>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Cantidad en Stock</label>
                <input type="number" class="form-control" name="quantity" id="quantity"
                 aria-describedby="helpid" placeholder="Cantidad" min="0" required>
                <small id="helpid" class="form-text text-muted">Ingrese la cantidad en stock</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Agregar Stock</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<?php include("../../templates/footer.php"); ?>