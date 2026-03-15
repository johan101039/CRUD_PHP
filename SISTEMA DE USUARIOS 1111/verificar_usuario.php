<?php
include("conexion.php");

if(isset($_GET['usuario'])){
    $usuario = $_GET['usuario'];

    // Preparar consulta segura
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE nombre_usuario=?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $res = $stmt->get_result();

    echo ($res->num_rows > 0) ? "existe" : "no";
}
?>
