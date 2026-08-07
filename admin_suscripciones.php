<?php
// index_suscripciones.php
include 'conexion.php';
session_start();
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    // Si no es administrador, redirigir a otra página o mostrar un mensaje de acceso denegado
    header("Location: index.html");
    exit();
}
$search = isset($_GET['search']) ? mysqli_real_escape_string($conexion, $_GET['search']) : '';
$query = "
                        SELECT s.id_suscripcion, u.nombre, u.email, s.fecha_inicio, s.fecha_expiracion 
                        FROM suscripciones s
                        INNER JOIN usuarios u ON s.usuario_id = u.id_usuario
                    ";
if (!empty($search)) {
    $query .= " WHERE u.nombre LIKE '%$search%'";
}

$result = mysqli_query($conexion, $query);



// Lógica para eliminar una suscripción
if (isset($_GET['delete'])) {
    $id_suscripcion = $_GET['delete'];

    // Eliminar la suscripción con el ID correspondiente
    $delete_query = "DELETE FROM suscripciones WHERE id_suscripcion = '$id_suscripcion'";

    if (mysqli_query($conexion, $delete_query)) {
        // Redirigir a la página después de la eliminación
        header("Location: admin_suscripciones.php?message=Suscripción eliminada correctamente.");
        exit();
    } else {
        echo "Error al eliminar la suscripción.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modo Administrador - Suscripciones</title>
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
            <h2>Modo Administrador - Suscripciones</h2>

            <div class="top-section">
                <form action="admin_suscripciones.php" method="GET">
                    <input type="text" name="search" class="search-bar" placeholder="Buscar suscripción...">
                    <button type="submit" class="btn-search">Buscar</button>
                </form>
            </div>

            <!-- Tabla de Suscripciones -->
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID Suscripción</th>
                        <th>Nombre</th>
                        <th>Correo Electrónico</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Consulta SQL para listar suscripciones

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['id_suscripcion']}</td>";
                        echo "<td>{$row['nombre']}</td>";
                        echo "<td>{$row['email']}</td>";
                        echo "<td>{$row['fecha_inicio']}</td>";
                        echo "<td>{$row['fecha_expiracion']}</td>";
                        echo "<td>
                                 <!--<button class='btn-action edit' onclick=\"window.location.href='editar_suscripcion.php?id_suscripcion={$row['id_suscripcion']}'\">Editar</button> no necesito editar suscripciones por el momento  -->
                                <button class='btn-action delete' onclick=\"if(confirm('¿Estás seguro de que quieres eliminar esta suscripción?')) window.location.href='admin_suscripciones.php?delete={$row['id_suscripcion']}'\">Eliminar</button>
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
