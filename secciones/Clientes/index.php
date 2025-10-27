<?php include ("../../bd.php");

// Eliminar cliente
if (isset($_GET['txtID'])){
    $txtID = (isset($_GET['txtID'])) ? $_GET['txtID'] : "";
    
    // Verificar si el cliente tiene órdenes
    $sentencia = $conexion->prepare("SELECT COUNT(*) as total FROM orders WHERE customer_id = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $resultado = $sentencia->fetch(PDO::FETCH_LAZY);
    
    if($resultado['total'] > 0){
        $mensaje = "Error: No se puede eliminar, el cliente tiene órdenes asociadas";
    } else {
        // Eliminar el cliente
        $sentencia = $conexion->prepare("DELETE FROM customers WHERE customer_id = :id");
        $sentencia->bindParam(":id", $txtID);
        $sentencia->execute();
        $mensaje = "Registro eliminado";
    }
    
    header("Location: index.php?mensaje=".$mensaje);
    exit();
}

// Consulta para clientes
$sentencia = $conexion->prepare("SELECT * FROM customers ORDER BY first_name, last_name");
$sentencia->execute();
$lista_clientes = $sentencia->fetchAll(PDO::FETCH_ASSOC);

// Contar total de clientes
$total_clientes = count($lista_clientes);
?>

<?php include("../../templates/header.php"); ?>

<div class="container">
    <h2>Clientes <span class="badge bg-secondary"><?php echo $total_clientes; ?> clientes</span></h2>
    
    <?php if(isset($_GET['mensaje'])): ?>
        <div class="alert alert-<?php echo (strpos($_GET['mensaje'], 'Error') !== false) ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
            <?php echo $_GET['mensaje']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <a name="" id="" class="btn btn-outline-primary" href="crear.php" role="button">
                Nuevo Cliente
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-striped"id="tabla_id">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Email</th>
                            <th scope="col">Teléfono</th>
                            <th scope="col">Ciudad</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($lista_clientes) > 0): ?>
                            <?php foreach($lista_clientes as $registro): ?>
                            <tr>
                                <td><?php echo $registro['customer_id']; ?></td>
                                <td><?php echo $registro['first_name'] . ' ' . $registro['last_name']; ?></td>
                                <td><?php echo $registro['email']; ?></td>
                                <td><?php echo $registro['phone'] ?: 'No tiene'; ?></td>
                                <td><?php echo $registro['city'] ?: 'No especificado'; ?></td>
                                <td>
                                    <a class="btn btn-outline-secondary" 
                                       href="lista_clientes.php?txtID=<?php echo $registro['customer_id']; ?>" 
                                       role="button">Imprimir</a>

                                    <a class="btn btn-outline-warning btn-sm" 
                                       href="editar.php?txtID=<?php echo $registro['customer_id']; ?>" 
                                       role="button">Editar</a>
                                    <a class="btn btn-outline-danger btn-sm" 
                                       href="index.php?txtID=<?php echo $registro['customer_id']; ?>" 
                                       role="button"
                                       onclick="return confirm('¿Estás seguro de eliminar este cliente?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No hay clientes registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>             
        </div>    
    </div>
</div>

<?php include("../../templates/footer.php"); ?>