<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_usuario = $_POST['id_usuario'];
    $nombre = mysqli_real_escape_string($conexion, $_POST['name']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'] ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
    $rol_id = $_POST['rol_id'];

    // Construir la consulta de actualización
    if ($password) {
        $query = "UPDATE usuarios SET nombre = '$nombre', email = '$email', password = '$password', rol_id = '$rol_id' WHERE id_usuario = '$id_usuario'";
    } else {
        $query = "UPDATE usuarios SET nombre = '$nombre', email = '$email', rol_id = '$rol_id' WHERE id_usuario = '$id_usuario'";
    }

    if (mysqli_query($conexion, $query)) {
        header("Location: admin.php?message=Usuario actualizado correctamente.");
        exit();
    } else {
        echo "Error al actualizar el usuario: " . mysqli_error($conexion);
    }
}
?>
