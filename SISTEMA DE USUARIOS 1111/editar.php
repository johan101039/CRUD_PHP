<?php
include("conexion.php");

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = $_GET['id'];

// Preparar consulta segura
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row){
    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-3">Editar Usuario</h2>

    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control" value="<?php echo $row['correo']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Usuario</label>
            <input type="text" name="usuario" class="form-control" value="<?php echo $row['nombre_usuario']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Nueva contraseña (dejar vacío si no quiere cambiar)</label>
            <input type="password" name="pass" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>