<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encriptamos la contraseña
    // Verificar si el correo ya está registrado
    $query_email = "SELECT * FROM usuarios WHERE email = '$email'";
    $result_email = mysqli_query($conexion, $query_email);

    // Verificar si el nombre de usuario ya está registrado
    $query_nombre = "SELECT * FROM usuarios WHERE nombre = '$name'";
    $result_nombre = mysqli_query($conexion, $query_nombre);

    if (mysqli_num_rows($result_email) > 0) {
        header("Location: Inicio_Registro.php?alerta=correo");
    } elseif (mysqli_num_rows($result_nombre) > 0) { //revisar nombre
        header("Location: Inicio_Registro.php?alerta=nombre");
    } else {
        $query = "INSERT INTO usuarios (nombre, email, password, rol_id) VALUES ('$name', '$email', '$password', '1')";
        if (mysqli_query($conexion, $query)) {
        // Redireccionamos a la página principal con un mensaje de éxito
        header("Location: Inicio_Registro.php?alerta=registro_exitoso");
        }
    }
}
?>
