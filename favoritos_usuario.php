<?php
include 'conexion.php';
session_start();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['user_id'])) {
    echo "Debes iniciar sesión para acceder a esta página.";
    exit;
}

$usuario_id = $_SESSION['user_id'];

// Consultar los favoritos del usuario
$query = "SELECT t.* FROM favoritos f 
          INNER JOIN tutoriales t ON f.tutorial_id = t.id_tutorial 
          WHERE f.usuario_id = '$usuario_id'";
$result = mysqli_query($conexion, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Favoritos</title>
    <link rel="stylesheet" href="index.css">
    <style>
    /* Contenedor de los tutoriales */
    .container {
        padding: 20px;
        max-width: 1200px;
        margin: auto;
    }

    .tutorial-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); 
        gap: 20px;
    }

    .tutorial-card {
        margin-left: 10px;
        border: 1px solid #ddd;
        padding: 15px;
        text-align: center;
        background-color: #f9f9f9;
        cursor: pointer;
        transition: transform 0.2s;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    .tutorial-card:hover {
        transform: scale(1.05);
    }

    .tutorial-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 5px;
    }

    .tutorial-card h3 {
        margin-top: 10px;
        font-size: 1.2em;
        color: #333;
    }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <header>
        <div class="logo">
            <h1>Poliorigami</h1>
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
    <!-- Contenedor de Favoritos -->
    <div class="container">
        <h1>Mis Tutoriales Favoritos</h1>
        <div class="tutorial-container">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $titulo = $row['titulo'];
                    $imagen_url = $row['imagen_url'];
                    $id = $row['id_tutorial'];
                    echo "<div class='tutorial-card' onclick=\"window.location.href='plantillatutorial.php?id_tutorial=$id'\">";
                    echo "<img src='$imagen_url' alt='$titulo'>";
                    echo "<h3>$titulo</h3>";
                    echo "</div>";
                }
            } else {
                echo "<p>No tienes tutoriales favoritos aún.</p>";
            }
            ?>
        </div>
    </div>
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
