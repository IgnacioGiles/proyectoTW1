<?php 
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: ../../login.php");
    exit();
}
include ("../../bd.php");

// VERIFICAR SI ES ADMIN
redirigirSiNoEsAdmin();

// Eliminar usuario
if (isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    // No permitir eliminar al admin
    if($txtID == 1) {
        $mensaje = "Error: No se puede eliminar el usuario administrador principal";
    } else {
        $sentencia = $conexion->prepare("DELETE FROM usuarios WHERE user_id = :id");
        $sentencia->bindParam(":id", $txtID);
        $sentencia->execute();
        $mensaje = "Registro eliminado";
    }
    
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

// Consulta para usuarios
$sentencia = $conexion->prepare("SELECT * FROM usuarios");
$sentencia->execute();
$lista_usuarios = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include("../../templates/header.php"); ?>

<div class="container">
    <h2>Listado de Usuarios <span class="badge bg-warning">Admin</span></h2>
    
    <?php if(isset($_GET['mensaje'])): ?>
        <div class="alert alert-<?php echo (strpos($_GET['mensaje'], 'Error') !== false) ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
            <?php echo $_GET['mensaje']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-outline-primary" href="crear.php" role="button">
                Nuevo Usuario
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-striped"id="tabla_id">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Email</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($lista_usuarios) > 0): ?>
                            <?php foreach($lista_usuarios as $registro): ?>
                            <tr>
                                <td scope="row">
                                    <?php echo $registro['user_id']; ?>
                                    <?php if($registro['user_id'] == 1): ?>
                                        <span class="badge bg-warning">Admin</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $registro['usuario']; ?></td>
                                <td><?php echo $registro['email']; ?></td>
                                <td>
                                    <a class="btn btn-outline-warning btn-sm" 
                                       href="editar.php?txtID=<?php echo $registro['user_id']; ?>" 
                                       role="button">Editar</a>
                                    <?php if($registro['user_id'] != 1): ?>
                                    <a class="btn btn-outline-danger btn-sm" 
                                       href="index.php?txtID=<?php echo $registro['user_id']; ?>" 
                                       role="button"
                                       onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No hay usuarios registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>             
        </div>    
    </div>
</div>

<?php include("../../templates/footer.php"); ?>