<?php include("../../bd.php");
if($_POST){
    //recolectamos los datos del metodo post
    $product_name=(isset($_POST["product_name"])?$_POST["product_name"]:"");
    //para la foto cambiamos a $_file y agregamos ["name"]
    $foto=(isset($_FILES["foto"])?$_FILES["foto"]["name"]:"");
    $model_year=(isset($_POST["model_year"])?$_POST["model_year"]:"");
    $price=(isset($_POST["price"])?$_POST["price"]:"");
    $category_id=(isset($_POST["category_id"])?$_POST["category_id"]:"");

    /// preparar la conexion de datos
    // CORRECCIÓN: "foto" en lugar de "for" o "fot"
    $sentencia=$conexion->prepare("INSERT INTO
    productos(product_id,product_name,foto,model_year,price,category)
    VALUES (null,:product_name,:foto,:model_year,:price,:category_id)");
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":product_name",$product_name);
   //  $sentencia->bindParam(":foto",  $foto);
     $sentencia->bindParam(":model_year",   $model_year);
      $sentencia->bindParam(":price",   $price);
       $sentencia->bindParam(":category_id",   $category_id);

    //adjuntamos la foto con un nombre distinto de archivo
    $fecha_=new DateTime();
    $nombreArchivo_foto= ($foto!='')?$fecha_->getTimestamp()."_".$_FILES["foto"]['name']:"";

    //creamos archivo tempolar de la foto
    // CORRECCIÓN: 'tmp_name' en lugar de 'name'
    $tmp_foto=$_FILES["foto"]['tmp_name'];
    if($tmp_foto!=''){
        move_uploaded_file($tmp_foto,"./img/".$nombreArchivo_foto);
    }

    $sentencia->bindParam(":foto",$nombreArchivo_foto);
    $sentencia->execute();
    $mensaje="registro agregado";
    // redirecciona a index.php
    header("Location:index.php?mensaje=".$mensaje);
}

// consulta de categorias
$sentencia=$conexion->prepare("SELECT* FROM categorias");
$sentencia->execute();
$lista_categoria=$sentencia->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include("../../templates/header.php");?>
<br>
<div class="card">
    <div class="card-header">datos del producto</div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">

            <div class="mb-3">
            <label for="product_name" class="form-label">Producto nombre</label>
            <input type="text" class="form-control" name= product_name id="product_name"
             aria-describedby="helpid" placeholder="Nombre del producto">
            <small id="helpid" class="form-text text-muted">Ingrese nombre del producto</small>
            </div>

            <div class="mb-3">
            <label for="foto" class="form-label">foto</label>
            <input type="file" class="form-control" name= foto id="foto"
             aria-describedby="helpid" placeholder="foto">
            <small id="helpid" class="form-text text-muted">Ingrese nombre del archivotipo imagen</small>
            </div>

            <div class="mb-3">
            <label for="model_year" class="form-label">Año</label>
            <input type="text" class="form-control" name= model_year id="model_year"
             aria-describedby="helpid" placeholder="Modelo año">
            <small id="helpid" class="form-text text-muted">Ingrese el año del modelo producto</small>
            </div>

            <div class="mb-3">
            <label for="price" class="form-label">Precio</label>
            <input type="text" class="form-control" name= price id="price"
             aria-describedby="helpid" placeholder="Precio">
            <small id="helpid" class="form-text text-muted">Ingrese el precio del producto</small>
            </div>

            <div class="mb-3">
            <label for="category_id" class="form-label">Categorias</label>
            <select class="form-select-sm" name= category_id id="category_id">
                <option selected> Seleccione una opcion</option>
                <?php foreach($lista_categoria as $registro){?>
                    <option value="<?php echo $registro['category_id']?>">
                        <?php echo $registro['descripcion']?>
                    </option>
                <?php }?>
            </select>

            </div>
            <button type="submit" class="btn btn-outline-success">Agregar registro</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>

       
    </div>
   
</div>
<?php include("../../templates/footer.php");?>