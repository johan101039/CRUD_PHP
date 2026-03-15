<?php
include("conexion.php");

$correo = $_POST['correo'];
$usuario = $_POST['usuario'];
$pass = $_POST['pass'];

/* VERIFICAR CORREO */
$stmtCorreo = $conn->prepare("SELECT * FROM usuarios WHERE correo=?");
$stmtCorreo->bind_param("s", $correo);
$stmtCorreo->execute();
$resCorreo = $stmtCorreo->get_result();

/* VERIFICAR USUARIO */
$stmtUsuario = $conn->prepare("SELECT * FROM usuarios WHERE nombre_usuario=?");
$stmtUsuario->bind_param("s", $usuario);
$stmtUsuario->execute();
$resUsuario = $stmtUsuario->get_result();

    /* GUARDAR USUARIO CON CONTRASEÑA ENCRIPTADA */
    $passHash = password_hash($pass, PASSWORD_DEFAULT);

    $stmtInsert = $conn->prepare("INSERT INTO usuarios (correo,nombre_usuario,contrasena) VALUES (?,?,?)");
    $stmtInsert->bind_param("sss", $correo, $usuario, $passHash);
    $stmtInsert->execute();

?>