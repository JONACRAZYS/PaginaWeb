<?php
include 'conexion.php';
session_start();

// Verificar que se haya pasado un id en la URL
$id = $_GET['id_tutorial'] ?? null;
//verificar si inicio sesion
$usuario_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
if (!$id) {
    echo "ID de tutorial no especificado.";
    exit;
}

// Consultar el tutorial específico desde la base de datos
$query = "SELECT * FROM tutoriales WHERE id_tutorial = $id";
$result = mysqli_query($conexion, $query);

if ($usuario_id!=null) {
        // Manejar el envío del formulario para añadir a favoritos
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $query_check = "SELECT * FROM favoritos WHERE usuario_id = '$usuario_id' AND tutorial_id = '$id'";
        $result_check = mysqli_query($conexion, $query_check);

        if (mysqli_num_rows($result_check) > 0) {
            $alertafavoritos = "añadidofavoritos";
        } else {
            $fecha_agregado = date('Y-m-d H:i:s');
            $query_add = "INSERT INTO favoritos (usuario_id, tutorial_id, fecha_agregado) 
                          VALUES ('$usuario_id', '$id', '$fecha_agregado')";
            if (mysqli_query($conexion, $query_add)) {
                $alertafavoritos = "registro_exitoso";
            } else {
                $error = "Error al añadir a favoritos: " . mysqli_error($conexion);
            }
        }
    }
}
else{
    $alertafavoritos = "registro";
}
//Eliminacion de favoritos mediante el delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_favorito'])) {
    $query_delete = "DELETE FROM favoritos WHERE usuario_id = '$usuario_id' AND tutorial_id = '$id'";
    if (mysqli_query($conexion, $query_delete)) {
        $alertafavoritos = "eliminado_favorito";
    } else {
        $error = "Error al eliminar de favoritos: " . mysqli_error($conexion);
    }
}


if (mysqli_num_rows($result) === 0) {
    echo "Tutorial no encontrado.";
    exit;
}

// Obtener los datos del tutorial
$tutorial = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tutorial['titulo']; ?></title>
    <link rel="stylesheet" href="index.css">

</head>
<body>
    <!-- Encabezado -->
    <header>
        <div class="logo">
            <h1><a href="index_usuario_base.php">Poliorigami</a></h1>
        </div>
        <nav>
            <ul>
                <li><a href="tutoriales_usuario.php">Tutoriales</a></li>
                <li><a href="sobre_nosotros_usuarios.php">Sobre Nosotros</a></li>
                <li>
                    <!-- Botón desplegable -->
                    <div class="dropdown">
                        <a class="dropbtn">Hola, <?php echo $_SESSION['user_name']; ?></a>
                        <div class="dropdown-content">
                            <a href="favoritos_usuario.php">Mis Favoritos</a>
                            <a href="logout.php">Cerrar Sesión</a>
                        </div>
                    </div>
                </li>
                <li><a href="formulario_suscripcion.php">Suscribirse</a></li>
            </ul>
        </nav>
    </header>
    <div class="container2">
        <!-- Titulo del tutorial -->
        <h1><?php echo $tutorial['titulo']; ?></h1>

        <!-- Imagen del tutorial -->
        <img src="<?php echo $tutorial['imagen_url']; ?>" alt="<?php echo $tutorial['titulo']; ?>" class="imagen">

        <!-- Descripción / Instrucciones -->
        <h1>Instrucciones</h1>
        <p><?php echo $tutorial['descripcion']; ?></p>
        <h1>Opciones</h1>
        <div class="actions">
            <!-- Botón para añadir a favoritos -->
            <form method="POST">
                <button type="submit">Añadir a Favoritos</button>
            </form>


            <button onclick="addToGallery(<?php echo $id; ?>)">Descargar Manual</button> <!-- En desarrollo XD -->
        </div>
        <!-- Video del tutorial -->
        <h1>Video del tutorial</h1>
        <div class="video-container">
            <?php if (!empty($tutorial['url_youtube'])): ?>
                <?php echo $tutorial['url_youtube']; ?>
            <?php else: ?>
                <div class="video-placeholder">
                    Video no disponible
                </div>
            <?php endif; ?>
        </div>

        <!-- Botones de accion que es pa que no se bugie XD -->
        <div class="actions">
        </div>
    </div>
</div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const alertafavoritos = "<?php echo $alertafavoritos; ?>";
        if (alertafavoritos === "añadidofavoritos") {
        Swal.fire({
            icon: 'error',
            title: 'Error al añadir a Favoritos',
            text: 'Ya lo tienes agregado a Favoritos',
            showCancelButton: true,
            confirmButtonText: 'Eliminar de Favoritos',
            cancelButtonText: 'Cancelar',
        }).then((result) => {
            if (result.isConfirmed) {
                eliminarFavorito();
            }
        });
    } 
        else if (alertafavoritos === "registro") {
            Swal.fire({
                icon: 'info',
                title: 'Inicia Sesion o Registrate',
                text: 'Para añadir algun tutorial o descargar el manual necesitas registrarte o iniciar sesion',
            });
        } else if (alertafavoritos === "registro_exitoso") {
            Swal.fire({
                icon: 'success',
                title: 'Ha sido añadido a Favoritos correctamente',
                text: 'Se añadio a tu seccion de favoritos',
            });
        }
        else if (alertafavoritos === "eliminado_favorito") {
            Swal.fire({
                icon: 'success',
                title: 'Eliminado de Favoritos',
                text: 'El tutorial ha sido eliminado de tu lista de favoritos',
            });
        }
    });
    </script>
    <script>
        function eliminarFavorito() {
        // Simular un formulario para enviar la solicitud de eliminación
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = ''; // Mismo archivo PHP
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'eliminar_favorito';
        input.value = true;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
}
    </script>
    <script>
        // JavaScript para mostrar/ocultar el menú desplegable al hacer clic
        document.querySelector(".dropbtn").addEventListener("click", function() {
            document.querySelector(".dropdown-content").classList.toggle("show");
        });

        // Cerrar el menú si el usuario hace clic fuera de él
        window.onclick = function(event) {
            if (!event.target.matches('.dropbtn')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        };
    </script>
</body>
</html>
