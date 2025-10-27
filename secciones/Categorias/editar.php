<?php include("../../bd.php");
if(isset ($_GET['txtID'])){
    $txtID=(isset ($_GET['txtID']))?$_GET['txtID']:"";
    $sentencia=$conexion->prepare("SELECT * FROM categorias WHERE category_id=:id");
    $sentencia->bindParam(":id",$txtID);
    $sentencia->execute();
    // creamos variables
    $registro=$sentencia->fetch(PDO::FETCH_LAZY);
    $descripcion=$registro["descripcion"];
}

if($_POST){
    //recolectamos los datos del metodo post
    $txtID=(isset($_POST["txtID"])?$_POST["txtID"]:"");
    $descripcion=(isset($_POST["descripcion"])?$_POST["descripcion"]:"");
    
    /// preparar la conexion de datos
    $sentencia=$conexion->prepare("UPDATE categorias SET
    descripcion=:descripcion WHERE category_id=:id");   
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":id",$txtID);
    $sentencia->bindParam(":descripcion",$descripcion);
    $sentencia->execute();
    
    $mensaje="Registro actualizado";
    // redirecciona a index.php
    header("Location:index.php?mensaje=".$mensaje);
    exit();
}

?>
<?php include("../../templates/header.php");?>
<br>
<h2>Editar Categoria</h2>
<div class="card">
    <div class="card-header">datos de la categoria</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
            <label for="txtID" class="form-label">ID:</label>
            <input type="text" value="<?php echo $txtID;?>" class="form-control" readonly
            name="txtID" id="txtID" aria-describedby="helpid" placeholder="ID categoria">           
            </div>

            <div class="mb-3">
            <label for="descripcion" class="form-label">Descripcion</label>
            <input type="text" value="<?php echo $descripcion;?>" class="form-control" 
            name="descripcion" id="descripcion" aria-describedby="helpid" placeholder="Descripcion de la categoria">
            <small id="helpid" class="form-text text-muted">Ingrese la descripcion de la categoria</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Actualizar categoria</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>

       
    </div>
   
</div>
<?php include("../../templates/footer.php");?>