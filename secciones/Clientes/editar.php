<?php include("../../bd.php");

// Obtener datos actuales del cliente
if(isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    $sentencia = $conexion->prepare("SELECT * FROM customers WHERE customer_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    
    $registro = $sentencia->fetch(PDO::FETCH_LAZY);
    $first_name = $registro["first_name"];
    $last_name = $registro["last_name"];
    $phone = $registro["phone"];
    $email = $registro["email"];
    $street = $registro["street"];
    $city = $registro["city"];
    $state = $registro["state"];
}

if($_POST){
    $txtID = (isset($_POST["txtID"])) ? $_POST["txtID"] : "";
    $first_name = (isset($_POST["first_name"])) ? $_POST["first_name"] : "";
    $last_name = (isset($_POST["last_name"])) ? $_POST["last_name"] : "";
    $phone = (isset($_POST["phone"])) ? $_POST["phone"] : "";
    $email = (isset($_POST["email"])) ? $_POST["email"] : "";
    $street = (isset($_POST["street"])) ? $_POST["street"] : "";
    $city = (isset($_POST["city"])) ? $_POST["city"] : "";
    $state = (isset($_POST["state"])) ? $_POST["state"] : "";
    
    /// preparar la conexion de datos
    $sentencia = $conexion->prepare("UPDATE customers SET 
                                    first_name = :first_name,
                                    last_name = :last_name,
                                    phone = :phone,
                                    email = :email,
                                    street = :street,
                                    city = :city,
                                    state = :state 
                                    WHERE customer_id = :id");   
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":id", $txtID);
    $sentencia->bindParam(":first_name", $first_name);
    $sentencia->bindParam(":last_name", $last_name);
    $sentencia->bindParam(":phone", $phone);
    $sentencia->bindParam(":email", $email);
    $sentencia->bindParam(":street", $street);
    $sentencia->bindParam(":city", $city);
    $sentencia->bindParam(":state", $state);
    $sentencia->execute();
    
    $mensaje = "Cliente actualizado correctamente";
    // redirecciona a index.php
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

?>
<?php include("../../templates/header.php"); ?>
<br>
<h2>Editar Cliente</h2>
<div class="card">
    <div class="card-header">Datos del Cliente</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
                <label for="txtID" class="form-label">ID:</label>
                <input type="text" value="<?php echo $txtID; ?>" class="form-control" readonly
                name="txtID" id="txtID" aria-describedby="helpid" placeholder="ID cliente">           
            </div>

            <div class="mb-3">
                <label for="first_name" class="form-label">Nombre</label>
                <input type="text" value="<?php echo $first_name; ?>" class="form-control" 
                name="first_name" id="first_name" aria-describedby="helpid" placeholder="Nombre" required>
                <small id="helpid" class="form-text text-muted">Ingrese el nombre</small>
            </div>

            <div class="mb-3">
                <label for="last_name" class="form-label">Apellido</label>
                <input type="text" value="<?php echo $last_name; ?>" class="form-control" 
                name="last_name" id="last_name" aria-describedby="helpid" placeholder="Apellido" required>
                <small id="helpid" class="form-text text-muted">Ingrese el apellido</small>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" value="<?php echo $email; ?>" class="form-control" 
                name="email" id="email" aria-describedby="helpid" placeholder="correo@ejemplo.com" required>
                <small id="helpid" class="form-text text-muted">Ingrese el email</small>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Teléfono</label>
                <input type="text" value="<?php echo $phone; ?>" class="form-control" 
                name="phone" id="phone" aria-describedby="helpid" placeholder="Número de teléfono">
                <small id="helpid" class="form-text text-muted">Ingrese el teléfono (opcional)</small>
            </div>

            <div class="mb-3">
                <label for="street" class="form-label">Dirección</label>
                <input type="text" value="<?php echo $street; ?>" class="form-control" 
                name="street" id="street" aria-describedby="helpid" placeholder="Calle y número">
                <small id="helpid" class="form-text text-muted">Ingrese la dirección (opcional)</small>
            </div>

            <div class="mb-3">
                <label for="city" class="form-label">Ciudad</label>
                <input type="text" value="<?php echo $city; ?>" class="form-control" 
                name="city" id="city" aria-describedby="helpid" placeholder="Ciudad">
                <small id="helpid" class="form-text text-muted">Ingrese la ciudad (opcional)</small>
            </div>

            <div class="mb-3">
                <label for="state" class="form-label">Estado/Departamento</label>
                <input type="text" value="<?php echo $state; ?>" class="form-control" 
                name="state" id="state" aria-describedby="helpid" placeholder="Estado o departamento">
                <small id="helpid" class="form-text text-muted">Ingrese el estado (opcional)</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Actualizar Cliente</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
<?php include("../../templates/footer.php"); ?>