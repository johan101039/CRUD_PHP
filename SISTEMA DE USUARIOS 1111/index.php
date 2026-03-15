<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Sistema de usuarios</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="container">

<div class="title">Sistema de Usuarios</div>

<?php
if(isset($_GET['utpate'])){
echo "<div id='alerta' class='mensaje-ok'>
Datos actualizados correctamente
<span class='cerrar' onclick='cerrarAlerta()'>×</span>
</div>";
}

if(isset($_GET['delete'])){
echo "<div id='alerta' class='mensaje-del'>
Usuario eliminado correctamente
<span class='cerrar' onclick='cerrarAlerta()'>×</span>
</div>";
}

if(isset($_GET['add'])){
echo "<div id='alerta' class='mensaje-ok'>
Usuario registrado correctamente
<span class='cerrar' onclick='cerrarAlerta()'>×</span>
</div>";
}
?>

<div class="content">

<div class="form-box">

<form action="guardar.php" method="POST">

<label>Correo</label>
<input type="email" name="correo" id="correo">
<small id="errorCorreo" class="error"></small>

<label>Nombre usuario</label>
<input type="text" name="usuario" id="usuario">
<small id="errorUsuario" class="error"></small>

<label>Contraseña</label>
<input type="password" name="pass" id="pass">
<small id="errorPass" class="error"></small>

<label>Repetir contraseña</label>
<input type="password" id="pass2">
<small id="errorPass2" class="error"></small>

<button type="submit" id="guardar" disabled>Guardar</button>

<p class="mensaje">

<?php

if(isset($_GET['error'])){

if($_GET['error']=="correo"){
echo "Correo ya registrado";
}

if($_GET['error']=="usuario"){
echo "Usuario ya registrado";
}

}

?>

</p>

</form>

</div>

<div class="table-box">

<table>

<tr>
<th>Correo</th>
<th>Usuario</th>
<th>Contraseña</th>
<th>Fecha</th>
<th>Acciones</th>
</tr>

<?php

$sql="SELECT * FROM usuarios";
$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

echo "<tr>";

echo "<td>".$row['correo']."</td>";
echo "<td>".$row['nombre_usuario']."</td>";
echo "<td>******</td>";
echo "<td>".$row['fecha_creacion']."</td>";

echo "<td class='actions'>

<a class='edit' href='editar.php?id=".$row['id']."'>
<i class='fa-solid fa-pen'></i>
</a>

<a class='delete' href='eliminar.php?id=".$row['id']."'>
<i class='fa-solid fa-trash'></i>
</a>

</td>";

echo "</tr>";

}

?>

</table>

</div>
</div>
</div>

<script src="js/Jss/app.js"></script>

<script>
function cerrarAlerta(){
let alerta = document.getElementById("alerta");
if(alerta){
alerta.style.display="none";
}
}

setTimeout(function(){
let alerta = document.getElementById("alerta");
if(alerta){
alerta.style.display="none";
}
},3000);
</script>

</body>
</html>