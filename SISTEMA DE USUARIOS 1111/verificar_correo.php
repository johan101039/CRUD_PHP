<?php
include("conexion.php");

if(isset($_GET['correo'])){
    $correo = $_GET['correo'];

    // Preparar consulta segura
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo=?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $res = $stmt->get_result();

    echo ($res->num_rows > 0) ? "existe" : "no";
}
?>