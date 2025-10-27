<?php include("../../bd.php");
if(isset ($_GET['txtID'])){
    $txtID=(isset ($_GET['txtID']))?$_GET['txtID']:"";
    $sentencia=$conexion->prepare("SELECT * FROM usuarios WHERE user_id=:id");
    $sentencia->bindParam(":id",$txtID);
    $sentencia->execute();
    // creamos variables
    $registro=$sentencia->fetch(PDO::FETCH_LAZY);
    $usuario=$registro["usuario"];
    $password=$registro["password"];
    $email=$registro["email"];
}

if($_POST){
    //recolectamos los datos del metodo post
    $txtID=(isset($_POST["txtID"])?$_POST["txtID"]:"");
    $usuario=(isset($_POST["usuario"])?$_POST["usuario"]:"");
    $password=(isset($_POST["password"])?$_POST["password"]:"");
    $email=(isset($_POST["email"])?$_POST["email"]:"");
    
    /// preparar la conexion de datos
    $sentencia=$conexion->prepare("UPDATE usuarios SET
    usuario=:usuario,
    password=:password,
    email=:email WHERE user_id=:id");   
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":id",$txtID);
    $sentencia->bindParam(":usuario",$usuario);
    $sentencia->bindParam(":password",$password);
    $sentencia->bindParam(":email",$email);
    $sentencia->execute();
    
    $mensaje="Registro actualizado";
    // redirecciona a index.php
    header("Location:index.php?mensaje=".$mensaje);
    exit();
}

?>
<?php include("../../templates/header.php");?>
<br>
<h2>Editar Usuario</h2>
<div class="card">
    <div class="card-header">datos del usuario</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
            <label for="txtID" class="form-label">ID:</label>
            <input type="text" value="<?php echo $txtID;?>" class="form-control" readonly
            name="txtID" id="txtID" aria-describedby="helpid" placeholder="ID usuario">           
            </div>

            <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" value="<?php echo $usuario;?>" class="form-control" 
            name="usuario" id="usuario" aria-describedby="helpid" placeholder="Nombre de usuario">
            <small id="helpid" class="form-text text-muted">Ingrese el nombre de usuario</small>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" value="<?php echo $password;?>" class="form-control" 
                    name="password" id="password" aria-describedby="helpid" placeholder="Contraseña">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small id="helpid" class="form-text text-muted">Ingrese la contraseña</small>
            </div>

            <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" value="<?php echo $email;?>" class="form-control" 
            name="email" id="email" aria-describedby="helpid" placeholder="correo@ejemplo.com">
            <small id="helpid" class="form-text text-muted">Ingrese el email</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Actualizar usuario</button>
            <a name="" id="" class="btn btn-outline-primary" href="index.php" role="button">Cancelar</a>
        </form>

       
    </div>
   
</div>

<script>
// Funcionalidad para mostrar/ocultar contraseña
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});
</script>

<?php include("../../templates/footer.php");?>