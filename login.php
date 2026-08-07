<?php
include 'conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $password = $_POST['password'];
    // Buscamos al usuario en la base de datos
    $query = "SELECT * FROM usuarios WHERE nombre = '$nombre'";
    $result = mysqli_query($conexion, $query);

    // Verificamos si encontramos al usuario
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result); // Obtenemos los datos del usuario

        // Verificamos si la contraseña es correcta
        if (password_verify($password, $user['password'])) {
            // Guardamos la sesión y redireccionamos
            $_SESSION['user_id'] = $user['id_usuario'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['rol_id'] = $user['rol_id']; // Guardamos el rol del usuario
            // Redirige según el rol del usuario
            if ($user['rol_id'] == 1) {
                header("Location: index_usuario_base.php?alertalogin=exitologin"); // Página para usuario base
            } elseif ($user['rol_id'] == 2) {
                header("Location: index_administrador.php?alertalogin=exitologin"); // Página para administrador
            }
            exit(); // Finaliza el script después de redirigir
        } else {
            header("Location: Inicio_Registro.php?alertalogin=passworderror");
        }
    } else {
        header("Location: Inicio_Registro.php?alertalogin=nombreerror");
    }
}
?>