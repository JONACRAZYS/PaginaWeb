<?php
// index_tutoriales.php
include 'conexion.php';
session_start();
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    // Si no es administrador, redirigir a otra página o mostrar un mensaje de acceso denegado
    header("Location: index.html");
    exit();
}
$search = isset($_GET['search']) ? mysqli_real_escape_string($conexion, $_GET['search']) : '';
$query = "
                        SELECT t.id_tutorial, t.titulo, t.fecha_publicacion, u.nombre AS nombre 
                        FROM tutoriales t
                        INNER JOIN usuarios u ON t.usuario_id = u.id_usuario
                    ";
if (!empty($search)) {
    $query .= " WHERE t.titulo LIKE '%$search%'";
}

$result = mysqli_query($conexion, $query);


//Lógica para eliminar el tutorial
if (isset($_GET['delete'])) {
    $id_tutorial = $_GET['delete'];

    // Eliminar el usuario con el ID correspondiente
    $delete_query = "DELETE FROM tutoriales WHERE id_tutorial = '$id_tutorial'";

    if (mysqli_query($conexion, $delete_query)) {
        // Redirigir a la página después de la eliminación
        header("Location: admin_tutorial.php?message=Tutorial eliminado correctamente.");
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
    <title>Modo Administrador - Tutoriales</title>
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
                <li><a href="#"><img src="./imgs/icono_tutoriales.png" alt="icono tutoriales"> Tutoriales</a></li>
                <li><a href="admin_suscripciones.php"><img src="./imgs/icono_suscripciones.png" alt="icono suscripciones"> Suscripciones</a></li>
            </ul>
        </aside>

        <!-- Contenido Principal -->
        <main class="main-content">
            <h2>Modo Administrador - Tutoriales</h2>

            <div class="top-section">
                <button onclick="window.location.href='añadir_tutorial.php'" class="btn-add" id="addTutorialBtn">Añadir Tutorial</button>
                <form action="admin_tutorial.php" method="GET">
                    <input type="text" name="search" class="search-bar" placeholder="Buscar tutorial...">
                    <button type="submit" class="btn-search">Buscar</button>
                </form>
            </div>

            <!-- Tabla de Tutoriales -->
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID Tutorial</th>
                        <th>Título</th>
                        <th>Fecha de Publicación</th>
                        <th>Administrador</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['id_tutorial']}</td>";
                        echo "<td>{$row['titulo']}</td>";
                        echo "<td>{$row['fecha_publicacion']}</td>";
                        echo "<td>{$row['nombre']}</td>";
                        echo "<td>
                                <button class='btn-action edit' onclick=\"window.location.href='editar_tutorial.php?id_tutorial={$row['id_tutorial']}'\">Editar</button>
                                <button class='btn-action delete' onclick=\"if(confirm('¿Estás seguro de que quieres eliminar este tutorial?')) window.location.href='admin_tutorial.php?delete={$row['id_tutorial']}'\">Eliminar</button>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
