<?php include("../../bd.php");
if(isset ($_GET['txtID'])){
    $txtID=(isset ($_GET['txtID']))?$_GET['txtID']:"";
    $sentencia=$conexion->prepare("SELECT * FROM productos WHERE product_id=:id");
    $sentencia->bindParam(":id",$txtID);
    $sentencia->execute();
    // creamos variables
    $registro=$sentencia->fetch(PDO::FETCH_LAZY);
    $product_name=$registro["product_name"];
    $foto=$registro["foto"];
    $model_year=$registro["model_year"];
    $price=$registro["price"];
    $category_id=$registro["category"]; // CORRECCIÓN: category en lugar de category_id
}

//el siguiente codigo copiamos del archivo crear.php
if($_POST){
    //recolectamos los datos del metodo post
    $txtID=(isset($_POST["txtID"])?$_POST["txtID"]:"");
    $product_name=(isset($_POST["product_name"])?$_POST["product_name"]:"");
    //para la foto cambiamos a $_file y agregamos ["name"]
   
    $model_year=(isset($_POST["model_year"])?$_POST["model_year"]:"");
    $price=(isset($_POST["price"])?$_POST["price"]:"");
    $category_id=(isset($_POST["category_id"])?$_POST["category_id"]:"");
    
    /// preparar la conexion de datos
    // CORRECCIÓN: category en lugar de category_id
    $sentencia=$conexion->prepare("UPDATE productos SET
    product_name=:product_name,
    model_year=:model_year,
    price=:price,
    category=:category_id WHERE product_id=:id");   
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":id", $txtID);
    $sentencia->bindParam(":product_name",$product_name);
    $sentencia->bindParam(":model_year",$model_year);
    $sentencia->bindParam(":price",$price);
    $sentencia->bindParam(":category_id",$category_id);
    $sentencia->execute();
    
    $foto=(isset($_FILES["foto"])?$_FILES["foto"]["name"]:"");

    //adjuntamos la foto con un nombre distinto de archivo
    $fecha_=new DateTime();
    $nombreArchivo_foto= ($foto!='')?$fecha_->getTimestamp()."_".$_FILES["foto"]['name']:"";
    
    //creamos archivo temporal de la foto
    // CORRECCIÓN: 'tmp_name' en lugar de 'name'
    $tmp_foto=$_FILES["foto"]['tmp_name'];
    if($tmp_foto!=''){
        move_uploaded_file($tmp_foto,"./img/".$nombreArchivo_foto);
        
        // buscar el archivo relacionado con el producto 
        $sentencia=$conexion->prepare("SELECT foto FROM productos WHERE product_id=:id");         
        $sentencia->bindParam(":id", $txtID);
        $sentencia->execute();
        $registro_recuperado=$sentencia->fetch(PDO::FETCH_LAZY);
        
        //buscar el archivo y borrarlo
        if(isset($registro_recuperado['foto'])&& $registro_recuperado['foto']!=""){
            if(file_exists("./img/".$registro_recuperado["foto"])){
                unlink("./img/".$registro_recuperado["foto"]);
            }
        }
        
        $sentencia=$conexion->prepare("UPDATE productos SET foto=:foto WHERE product_id=:id");
        $sentencia->bindParam(":foto",$nombreArchivo_foto);
        $sentencia->bindParam(":id",$txtID);
        $sentencia->execute();
    }
    
    $mensaje="registro actualizado";
    // redirecciona a index.php
    header("Location:index.php?mensaje=".$mensaje);
    exit();
}

// consulta de categorias
$sentencia=$conexion->prepare("SELECT* FROM categorias");
$sentencia->execute();
$lista_categoria=$sentencia->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include("../../templates/header.php");?>
<br>
<h2>Editar productos</h2>
<div class="card">
    <div class="card-header">Datos del producto</div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label for="txtID" class="form-label">ID:</label>
                <input type="text" value="<?php echo $txtID;?>" class="form-control" readonly
                name="txtID" id="txtID" aria-describedby="helpid" placeholder="ID producto">           
            </div>

            <div class="mb-3">
                <label for="product_name" class="form-label">Producto nombre</label>
                <input type="text" value="<?php echo $product_name;?>" class="form-control" 
                name="product_name" id="product_name" aria-describedby="helpid" placeholder="Nombre del producto">
                <small id="helpid" class="form-text text-muted">Ingrese nombre del producto</small>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <br>
                <?php if(!empty($foto)): ?>
                    <img width="50" src="img/<?php echo $foto;?>" class="img-fluid rounded" alt="Producto imagen"/>
                    <br><br>
                <?php endif; ?>
                <input type="file" class="form-control" name="foto" id="foto" aria-describedby="helpid">
                <small id="helpid" class="form-text text-muted">Seleccione una nueva imagen (opcional)</small>
            </div>

            <div class="mb-3">
                <label for="model_year" class="form-label">Año</label>
                <input type="text" value="<?php echo $model_year;?>" class="form-control" 
                name="model_year" id="model_year" aria-describedby="helpid" placeholder="Modelo año">
                <small id="helpid" class="form-text text-muted">Ingrese el año del modelo producto</small>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Precio</label>
                <input type="text" value="<?php echo $price;?>" class="form-control" 
                name="price" id="price" aria-describedby="helpid" placeholder="Precio">
                <small id="helpid" class="form-text text-muted">Ingrese el precio del producto</small>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Categorías</label>
                <select class="form-select form-select-sm" name="category_id" id="category_id">
                    <?php foreach($lista_categoria as $registro): ?>
                        <option value="<?php echo $registro['category_id']?>" 
                            <?php echo ($category_id == $registro['category_id']) ? "selected" : ""; ?>>
                            <?php echo $registro['descripcion']?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-outline-success">Actualizar registro</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<?php include("../../templates/footer.php");?>