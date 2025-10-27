<?php
// Remover session_start() de aquí
// session_start(); // ← ELIMINAR ESTA LÍNEA

$servidor = "localhost";
$base_de_datos = "bike_store";
$usuario = "root";
$contrasena = "";
function esAdministrador() {
    return isset($_SESSION['usuario']) && $_SESSION['usuario'] === 'admin';
}

function redirigirSiNoEsAdmin() {
    if (!esAdministrador()) {
        $_SESSION['error'] = "No tienes permisos de administrador para acceder a esta sección";
        header("Location: ../../index.php");
        exit();
    }
}
try {
    $conexion = new PDO("mysql:host=$servidor;dbname=$base_de_datos", $usuario, $contrasena);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}

// Verificar sesión en todas las páginas (excepto login)
// Esta parte también la vamos a quitar del bd.php
?>