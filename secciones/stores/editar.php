<?php include("../../bd.php");
if(isset ($_GET['txtID'])){
    $txtID=(isset ($_GET['txtID']))?$_GET['txtID']:"";
    $sentencia=$conexion->prepare("SELECT * FROM stores WHERE store_id=:id");
    $sentencia->bindParam(":id",$txtID);
    $sentencia->execute();
    // creamos variables
    $registro=$sentencia->fetch(PDO::FETCH_LAZY);
    $store_name=$registro["store_name"];
    $phone=$registro["phone"];
    $email=$registro["email"];
    $street=$registro["street"];
    $city=$registro["city"];
    $state=$registro["state"];
}

if($_POST){
    //recolectamos los datos del metodo post
    $txtID=(isset($_POST["txtID"])?$_POST["txtID"]:"");
    $store_name=(isset($_POST["store_name"])?$_POST["store_name"]:"");
    $phone=(isset($_POST["phone"])?$_POST["phone"]:"");
    $email=(isset($_POST["email"])?$_POST["email"]:"");
    $street=(isset($_POST["street"])?$_POST["street"]:"");
    $city=(isset($_POST["city"])?$_POST["city"]:"");
    $state=(isset($_POST["state"])?$_POST["state"]:"");
    
    /// preparar la conexion de datos
    $sentencia=$conexion->prepare("UPDATE stores SET
    store_name=:store_name,
    phone=:phone,
    email=:email,
    street=:street,
    city=:city,
    state=:state WHERE store_id=:id");   
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":id",$txtID);
    $sentencia->bindParam(":store_name",$store_name);
    $sentencia->bindParam(":phone",$phone);
    $sentencia->bindParam(":email",$email);
    $sentencia->bindParam(":street",$street);
    $sentencia->bindParam(":city",$city);
    $sentencia->bindParam(":state",$state);
    $sentencia->execute();
    
    $mensaje="Registro actualizado";
    // redirecciona a index.php
    header("Location:index.php?mensaje=".$mensaje);
    exit();
}

?>
<?php include("../../templates/header.php");?>
<br>
<h2>Editar Tienda</h2>
<div class="card">
    <div class="card-header">datos de la tienda</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
            <label for="txtID" class="form-label">ID:</label>
            <input type="text" value="<?php echo $txtID;?>" class="form-control" readonly
            name="txtID" id="txtID" aria-describedby="helpid" placeholder="ID tienda">           
            </div>

            <div class="mb-3">
            <label for="store_name" class="form-label">Nombre tienda</label>
            <input type="text" value="<?php echo $store_name;?>" class="form-control" 
            name="store_name" id="store_name" aria-describedby="helpid" placeholder="Nombre de la tienda">
            <small id="helpid" class="form-text text-muted">Ingrese el nombre de la tienda</small>
            </div>

            <div class="mb-3">
            <label for="phone" class="form-label">Telefono</label>
            <input type="text" value="<?php echo $phone;?>" class="form-control" 
            name="phone" id="phone" aria-describedby="helpid" placeholder="Número de teléfono">
            <small id="helpid" class="form-text text-muted">Ingrese el número de teléfono</small>
            </div>

            <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" value="<?php echo $email;?>" class="form-control" 
            name="email" id="email" aria-describedby="helpid" placeholder="correo@tienda.com">
            <small id="helpid" class="form-text text-muted">Ingrese el email de la tienda</small>
            </div>

            <div class="mb-3">
            <label for="street" class="form-label">Dirección</label>
            <input type="text" value="<?php echo $street;?>" class="form-control" 
            name="street" id="street" aria-describedby="helpid" placeholder="Calle y número">
            <small id="helpid" class="form-text text-muted">Ingrese la dirección de la tienda</small>
            </div>

            <div class="mb-3">
            <label for="city" class="form-label">Ciudad</label>
            <input type="text" value="<?php echo $city;?>" class="form-control" 
            name="city" id="city" aria-describedby="helpid" placeholder="Ciudad">
            <small id="helpid" class="form-text text-muted">Ingrese la ciudad</small>
            </div>

            <div class="mb-3">
            <label for="state" class="form-label">Estado/Departamento</label>
            <input type="text" value="<?php echo $state;?>" class="form-control" 
            name="state" id="state" aria-describedby="helpid" placeholder="Estado o departamento">
            <small id="helpid" class="form-text text-muted">Ingrese el estado o departamento</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Actualizar tienda</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>

       
    </div>
   
</div>
<?php include("../../templates/footer.php");?>