<?php
include 'conexion.php';
session_start();
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    // Si no es administrador, redirigir a otra página o mostrar un mensaje de acceso denegado
    header("Location: index.html");
    exit();
}
// para obtener el ID del tutorial a editar desde la URL
$tutorial_id = isset($_GET['id_tutorial']) ? $_GET['id_tutorial'] : 0;

// Buscar los datos del tutorial en la base de datos
$query = "SELECT id_tutorial, titulo, descripcion, nivel_dificultad_id, categoria_id, imagen_url, url_youtube FROM tutoriales WHERE id_tutorial = '$tutorial_id'";
$result = mysqli_query($conexion, $query);
$tutorial = mysqli_fetch_assoc($result);

if (!$tutorial) {
    echo "Tutorial no encontrado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tutorial</title>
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
        <div id="AddTutorialForm">
            <h2>Editar Tutorial</h2>
            <form action="actualizar_tutorial.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_tutorial" value="<?php echo $tutorial['id_tutorial']; ?>">

                <label for="titulo">Título:</label>
                <input type="text" name="titulo" id="titulo" value="<?php echo $tutorial['titulo']; ?>" required><br>

                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" id="descripcion" required><?php echo $tutorial['descripcion']; ?></textarea><br>

                <label for="categoria">Categoría (ID):</label>
                <input type="number" name="categoria" id="categoria" value="<?php echo $tutorial['categoria_id']; ?>"required><br>

                <label for="dificultad">Dificultad (ID):</label>
                <input type="number" name="dificultad" id="dificultad" value="<?php echo $tutorial['nivel_dificultad_id']; ?>"required><br>

                <label for="imagen">Imagen:</label>
                <input type="file" name="imagen" id="imagen" value="<?php echo $tutorial['imagen_url']; ?>"><br>

                <label for="url_youtube">URL de YouTube:</label>
                <textarea name="url_youtube" id="url_youtube" required><?php echo $tutorial['url_youtube']; ?></textarea><br>

                <!-- Hidden para imagen actual -->
                <input type="hidden" name="imagen_url" value="<?php echo $tutorial['imagen_url']; ?>">
                <button type="submit" class="btn-submit">Guardar Cambios</button>
                <button type="button" class="btn-cancel" onclick="window.location.href='admin_tutorial.php'">Cancelar</button>
            </form>
        </div>   
        </main>
    </div>
</body>
</html>
