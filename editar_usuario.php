<?php
include 'conexion.php';
session_start();
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    // Si no es administrador, redirigir a otra página o mostrar un mensaje de acceso denegado
    header("Location: index.html");
    exit();
}
// Obtener el ID del usuario a editar desde la URL
$user_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Buscar los datos del usuario en la base de datos
$query = "SELECT id_usuario, nombre, email, rol_id FROM usuarios WHERE id_usuario = '$user_id'";
$result = mysqli_query($conexion, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "Usuario no encontrado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modo Administrador - Poliorigami</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Barra Lateral -->
        <aside class="sidebar">
            <div class="logo">
                <h1><a href="index_administrador.php">Poliorigami</a></h1>
            </div>
            <ul>
                <li><a href="admin.php"><img src="./imgs/icono_usuario.png" alt="icono usuarios"> Usuarios</a></li>
                <li><a href="admin_tutorial.php"><img src="./imgs/icono_tutoriales.png" alt="icono tutoriales"> Tutoriales</a></li>
                <li><a href="admin_suscripciones.php"><img src="./imgs/icono_suscripciones.png" alt="icono suscripciones"> Suscripciones</a></li>
            </ul>
        </aside>

        <!-- Edicion -->
        <main class="main-content">
        <div id="editUserForm"> 
            <h2>Editar Usuario</h2>
            <form action="actualizar_usuario.php" method="POST">
                <input type="hidden" name="id_usuario" value="<?php echo $user['id_usuario']; ?>">

                <label for="name">Nombre:</label>
                <input type="text" name="name" id="name" value="<?php echo $user['nombre']; ?>" required><br>

                <label for="email">Correo:</label>
                <input type="email" name="email" id="email" value="<?php echo $user['email']; ?>" required><br>

                <label for="password">Contraseña:</label>
                <input type="password" name="password" id="password" required><br>

                <label for="rol_id">Rol:</label>
                <select name="rol_id" id="rol_id">
                    <option value="1" <?php if ($user['rol_id'] == 1) echo 'selected'; ?>>Usuario</option>
                    <option value="2" <?php if ($user['rol_id'] == 2) echo 'selected'; ?>>Administrador</option>
                </select><br>

                <button type="submit" class="btn-submit">Guardar Cambios</button>
            </form>
        </div>   
        </main>
    </div>
</html>
