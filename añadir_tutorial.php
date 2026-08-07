<?php
include 'conexion.php';
session_start();
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    // Si no es administrador, redirigir a otra página o mostrar un mensaje de acceso denegado
    header("Location: index.html");
    exit();
}
$usuario_id = $_SESSION['user_id'];
// Verificamos si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $categoria_id = $_POST['categoria'];
    $nivel_dificultad_id = $_POST['dificultad'];
    $url_youtube = $_POST['url_youtube'];
    // Subir la imagen
    if (isset($_FILES['imagen'])) {
        $imagen = $_FILES['imagen'];
        $imagen_nombre = $imagen['name'];
        $imagen_tmp = $imagen['tmp_name'];
        $imagen_error = $imagen['error'];
        
        if ($imagen_error === 0) {
            // Crear un nombre único para la imagen
            $imagen_ext = pathinfo($imagen_nombre, PATHINFO_EXTENSION);
            $imagen_ruta = 'imgs/' . $titulo . '.' . $imagen_ext;
            
            // Mover la imagen a la carpeta de subidas
            if (move_uploaded_file($imagen_tmp, $imagen_ruta)) {
                // Insertar los datos en la base de datos
                $query = "INSERT INTO tutoriales (titulo, descripcion, categoria_id, nivel_dificultad_id, imagen_url, url_youtube, usuario_id) 
                          VALUES ('$titulo', '$descripcion', '$categoria_id', '$nivel_dificultad_id', '$imagen_ruta', '$url_youtube', '$usuario_id')";
                
                if (mysqli_query($conexion, $query)) {
                    header("Location: admin_tutorial.php?message=tutorial actualizado correctamente.");
                    exit();
                } else {
                    echo "Error al añadir el tutorial: " . mysqli_error($conexion);
                }
            } else {
                echo "Error al subir la imagen.";
            }
        } else {
            echo "Error al cargar la imagen.";
        }
    }
    // Cerrar la conexión
    mysqli_close($conexion);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir Tutorial</title>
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

        <!-- Contenido Principal -->
        <main class="main-content">
            <h2>Añadir Tutorial</h2>
            <div id="AddTutorialForm">
                <form action="añadir_tutorial.php" method="POST" enctype="multipart/form-data">
                    <label for="titulo">Título:</label>
                    <input type="text" name="titulo" id="titulo" required><br>

                    <label for="descripcion">Descripción:</label>
                    <textarea name="descripcion" id="descripcion" required></textarea><br>

                    <label for="categoria">Categoría (ID):</label>
                    <input type="number" name="categoria" id="categoria" required><br>

                    <label for="dificultad">Dificultad (ID):</label>
                    <input type="number" name="dificultad" id="dificultad" required><br>

                    <label for="imagen">Imagen:</label>
                    <input type="file" name="imagen" id="imagen" accept="image/*" required><br>

                    <label for="url_youtube">URL de YouTube:</label>
                    <input type="text" name="url_youtube" id="url_youtube" required><br>

                    <button type="submit" class="btn-submit">Añadir Tutorial</button>
                    
                </form>
            </div>
        </main>
    </div>
</body>
</html>
