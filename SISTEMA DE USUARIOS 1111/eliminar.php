<?php
include("conexion.php");

// Verificar que se recibió un id y es un número
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $id = $_GET['id'];

    // Preparar sentencia para eliminar
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Redirigir con alerta
header("Location:index.php?delete=1");
exit;
?>