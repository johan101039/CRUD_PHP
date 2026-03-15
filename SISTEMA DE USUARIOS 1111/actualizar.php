<?php

include("conexion.php");

$id = $_POST['id'];
$correo = $_POST['correo'];
$usuario = $_POST['usuario'];
$pass = $_POST['pass'];

$sql = "UPDATE usuarios 
SET correo='$correo',
nombre_usuario='$usuario',
contrasena='$pass'
WHERE id=$id";

$conn->query($sql);

header("Location:index.php?utpate=1");

?>