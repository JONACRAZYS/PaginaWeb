<?php
// index_administrador.php
include 'conexion.php';
session_start();
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    // Si no es administrador, redirigir a otra página o mostrar un mensaje de acceso denegado
    header("Location: index.html");
    exit();
}
$search = isset($_GET['search']) ? mysqli_real_escape_string($conexion, $_GET['search']) : '';

// Construir la consulta SQL con un filtro por nombre si se proporciona
$query = "SELECT id_usuario, nombre, email FROM usuarios";
if (!empty($search)) {
    $query .= " WHERE nombre LIKE '%$search%'";
}

$result = mysqli_query($conexion, $query);

//Lógica para eliminar el usuario
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];

    // Eliminar el usuario con el ID correspondiente
    $delete_query = "DELETE FROM usuarios WHERE id_usuario = '$user_id'";

    if (mysqli_query($conexion, $delete_query)) {
        // Redirigir a la página después de la eliminación
        header("Location: admin.php?message=Usuario eliminado correctamente.");
        exit();
    } else {
        echo "Error al eliminar el usuario.";
    }
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modo Administrador - Poliorigami</title>
    <link rel="stylesheet" href="./admin.css">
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

        <!-- Contenido Principal -->
        <main class="main-content">
            <h2>Modo Administrador</h2>

            <div class="top-section">
                <button class="btn-add" id="addUserBtn">Añadir Usuario</button>
                <form action="admin.php" method="GET">
                    <input type="text" name="search" class="search-bar" placeholder="Buscar usuario..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    <button type="submit" class="btn-search">Buscar</button>
                </form>
            </div>

            <!-- Tabla de Usuarios -->
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID Usuario</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Contraseña</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['id_usuario']}</td>";
                        echo "<td>{$row['nombre']}</td>";
                        echo "<td>{$row['email']}</td>";
                        echo "<td>*************</td>"; 
                        echo "<td>
                                <button class='btn-action edit' onclick=\"window.location.href='editar_usuario.php?id={$row['id_usuario']}'\">Editar</button>
                                <button class='btn-action delete' onclick=\"if(confirm('¿Estás seguro de que quieres eliminar este usuario?')) window.location.href='admin.php?delete={$row['id_usuario']}'\">Eliminar</button>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>
<!-- Formulario de añadir usuario -->
<div id="addUserForm" class="form-container" style="display: none;">
    <h3>Añadir Usuario</h3>
    <form action="registroadmin.php" method="POST">
        <label for="name">Nombre:</label>
        <input type="text" name="name" id="name" required><br>

        <label for="email">Correo:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="password">Contraseña:</label>
        <input type="password" name="password" id="password" required><br>

        <label for="rol_id">Rol:</label>
        <select name="rol_id" id="rol_id">
            <option value="1">Usuario</option>
            <option value="2">Administrador</option>
        </select><br>

        <button type="submit" class="btn-submit">Añadir Usuario</button>
        <button type="button" class="btn-cancel" id="cancelBtn">Cancelar</button>
    </form>
</div>

<script>
    // Mostrar el formulario al hacer clic en el botón
    document.getElementById('addUserBtn').addEventListener('click', function() {
        document.getElementById('addUserForm').style.display = 'block';
    });

    // Ocultar el formulario al hacer clic en cancelar
    document.getElementById('cancelBtn').addEventListener('click', function() {
        document.getElementById('addUserForm').style.display = 'none';
    });

    // Mostrar el formulario edicion al hacer clic en el botón
    document.getElementById('addUserBtn').addEventListener('click', function() {
        document.getElementById('editUserForm').style.display = 'block';
    });

    // Ocultar el formulario edicion al hacer clic en cancelar
    document.getElementById('cancelBtnEd').addEventListener('click', function() {
        document.getElementById('editUserForm').style.display = 'none';
    });
</script>

</body>
</html>
