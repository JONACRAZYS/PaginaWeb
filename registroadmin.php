<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encriptamos la contraseña
    $rol_id = $_POST['rol_id']; // Capturamos el rol seleccionado

    // Verificar si el correo ya está registrado
    $query_email = "SELECT * FROM usuarios WHERE email = '$email'";
    $result_email = mysqli_query($conexion, $query_email);

    // Verificar si el nombre de usuario ya está registrado
    $query_nombre = "SELECT * FROM usuarios WHERE nombre = '$name'";
    $result_nombre = mysqli_query($conexion, $query_nombre);

    if (mysqli_num_rows($result_email) > 0) {
        echo "El correo ya está registrado.";
    } elseif (mysqli_num_rows($result_nombre) > 0) {
        echo "El nombre de usuario ya está en uso.";
    } else {
        // Insertar el nuevo usuario con el rol seleccionado
        $query = "INSERT INTO usuarios (nombre, email, password, rol_id) VALUES ('$name', '$email', '$password', '$rol_id')";
        if (mysqli_query($conexion, $query)) {
            // Redirigimos a la página principal con un mensaje de éxito
            header("Location: admin.php?message=Usuario registrado correctamente.");
        } else {
            echo "Error al registrar el usuario: " . mysqli_error($conexion);
        }
    }
}
?>
