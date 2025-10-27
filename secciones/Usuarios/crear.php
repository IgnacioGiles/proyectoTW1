<?php include("../../bd.php");

if($_POST){
    //recolectamos los datos del metodo post
    $usuario=(isset($_POST["usuario"])?$_POST["usuario"]:"");
    $password=(isset($_POST["password"])?$_POST["password"]:"");
    $email=(isset($_POST["email"])?$_POST["email"]:"");
    
    /// preparar la conexion de datos
    $sentencia=$conexion->prepare("INSERT INTO usuarios (user_id,usuario,password,email)
    VALUES (null,:usuario,:password,:email)");
    
    // asignamos los valores que tienen uso de :variables
    $sentencia->bindParam(":usuario",$usuario);
    $sentencia->bindParam(":password",$password);
    $sentencia->bindParam(":email",$email);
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
    <div class="card-header">datos del usuario</div>
    <div class="card-body">
        <form action="" method="post">

            <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" class="form-control" name="usuario" id="usuario"
             aria-describedby="helpid" placeholder="Nombre de usuario">
            <small id="helpid" class="form-text text-muted">Ingrese el nombre de usuario</small>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" name="password" id="password"
                     aria-describedby="helpid" placeholder="Contraseña">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small id="helpid" class="form-text text-muted">Ingrese la contraseña</small>
            </div>

            <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email"
             aria-describedby="helpid" placeholder="correo@ejemplo.com">
            <small id="helpid" class="form-text text-muted">Ingrese el email</small>
            </div>

            <button type="submit" class="btn btn-outline-success">Agregar usuario</button>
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