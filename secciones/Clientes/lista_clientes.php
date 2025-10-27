<?php include ("../../bd.php");
// Consulta para clientes
$sentencia = $conexion->prepare("SELECT * FROM customers ORDER BY first_name, last_name");
$sentencia->execute();
$lista_clientes = $sentencia->fetchAll(PDO::FETCH_ASSOC);
//print_r($lista_clientes);
//marcando el html
ob_start();
?>

<!doctype html>
<html lang="es">
    <head>
        <title>Lista de clientes</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />      
    </head>

    <body>
       <h1>Lista de Clientes</h1>
       <br><br>
       <div class="table-responsive-sm">
        <table class="table table-primary" >
            <thead>
                <tr>
                    
                    <th scope="col">ID</th>
                    <th scope="col">Cliente</th>                    
                    <th scope="col">Correo Elec</th>                    
                    <th scope="col">Telefono</th>
                    <th scope="col">Ciudad</th>
                    <th scope="col">Departamento</th>
                </tr>
            </thead>
            <tbody>
                 <?php $contador = 1; ?>
                 <?php foreach($lista_clientes as $registro): ?>
                            <tr>
                               
                                <td><?php echo $registro['customer_id']; ?></td>
                                <td><?php echo $registro['first_name'] . ' ' . $registro['last_name']; ?></td>
                                <td><?php echo $registro['email']; ?></td>
                                <td><?php echo $registro['phone'] ?: 'No tiene'; ?></td>
                                <td><?php echo $registro['city'] ?: 'No especificado'; ?></td>
                                <td><?php echo $registro['state'] ?: 'No especificado'; ?></td>
                            </tr>
                            <?php $contador++; ?>
                            <?php endforeach; ?>
            </tbody>
        </table>
       </div>
       
    </body>
</html>
<?php
//hasta aqui para convertir en PDF
$HTML=ob_get_clean();
require_once("../../libs/autoload.inc.php");
use Dompdf\Dompdf;
$dompdf=new Dompdf();
$opciones=$dompdf->getOptions();
$opciones->set(array("isRemoteEnabled"=>true));
$dompdf->setOptions($opciones);

$dompdf->loadHtml($HTML);
$dompdf->setPaper('letter');
$dompdf->render();
$dompdf->stream("lista_clientes.pdf",array("Attachment"=>false));

?>