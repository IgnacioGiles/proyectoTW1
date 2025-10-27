<?php include("../../bd.php");

if($_POST){
    //recolectamos los datos del metodo post
    $descripcion=(isset($_POST["descripcion"])?$_POST["descripcion"]:"");
    
    /// preparar la conexion de datos
    $sentencia=$conexion->prepare("INSERT INTO categorias (category_id,descripcion)
    VALUES (null,:descripcion)");
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":descripcion",$descripcion);
    $sentencia->execute();
    
    $mensaje="Registro agregado";
    // redirecciona a index.php
    header("Location:index.php?mensaje=".$mensaje);
    exit();
}

?>
<?php include("../../templates/header.php");?>
<br>
<div class="card">
    <div class="card-header">datos de la categoria</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
            <label for="descripcion" class="form-label">Descripcion</label>
            <input type="text" class="form-control" name="descripcion" id="descripcion"
             aria-describedby="helpid" placeholder="Descripcion de la categoria">
            <small id="helpid" class="form-text text-muted">Ingrese la descripcion de la categoria</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Agregar categoria</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>

       
    </div>
   
</div>
<?php include("../../templates/footer.php");?>