<?php
include 'conexion.php';
session_start();

// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los valores del formulario
    $id_tutorial = $_POST['id_tutorial'];
    $titulo = mysqli_real_escape_string($conexion, $_POST['titulo']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);

    $url_youtube = mysqli_real_escape_string($conexion, $_POST['url_youtube']);

    $imagen_url = $_POST['imagen_url'];
    // Subir la imagen si se seleccionó una nueva
    if (!empty($_FILES['imagen']['name'])) {
        $target_dir = "imgs/";
        $target_file = $target_dir . basename($_FILES['imagen']['name']);
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $target_file)) {
            $imagen_url = $target_file; // Actualizar con la nueva ruta si la subida fue exitosa
        } else {
            echo "Error al subir la imagen.";
            exit();
        }
    }

    // Actualizar los datos en la base de datos
    $query = "UPDATE tutoriales SET 
              titulo = '$titulo', 
              descripcion = '$descripcion', 
              imagen_url = '$imagen_url', 
              url_youtube = '$url_youtube' 
              WHERE id_tutorial = '$id_tutorial'";

    if (mysqli_query($conexion, $query)) {
        header('Location: admin_tutorial.php?id_tutorial=' . $id_tutorial);  // Redirigir al tutorial actualizado
    } else {
        echo "Error al actualizar el tutorial: " . mysqli_error($conexion);
    }
}
?>
