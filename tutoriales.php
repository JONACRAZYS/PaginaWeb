<?php
include 'conexion.php';
session_start();
// Obtener todos los tutoriales
$query = "SELECT * FROM tutoriales";
$result = mysqli_query($conexion, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutoriales</title>
    <link rel="stylesheet" href="index.css">
    <style>
    /* Contenedor de tutoriales no se porque no jala en el css xd */
    .container {
        padding: 20px;
        max-width: 1200px;
        margin: auto;
    }

    /* Contenedor de tutoriales */
    .tutorial-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); /* Ajuste de columnas automáticas */
        gap: 20px;
    }

    /* Tarjeta de cada tutorial */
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

    /* Imagen dentro del rectangulo */
    .tutorial-card img {
        width: 100%;                /* Ocupa el ancho completo de la tarjeta */
        height: 180px;              /* Altura fija para consistencia */
        object-fit: cover;          /* Ajuste para que la imagen mantenga proporción */
        border-radius: 5px;
    }

    /* Título dentro de la tarjeta */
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
            <h1><a href="index_administrador.php">Poliorigami</a></h1>
        </div>
        <nav>
            <ul>
                <li><a href="tutoriales.php">Tutoriales</a></li>
                <li><a href="sobre_nosotros.php">Sobre Nosotros</a></li>
                <li>
                    <!-- Botón desplegable -->
                    <div class="dropdown">
                        <a class="dropbtn">Hola, <?php echo $_SESSION['user_name']; ?></a>
                        <div class="dropdown-content">
                            <a href="logout.php">Cerrar Sesión</a>
                        </div>
                    </div>
                </li>            
                <li><a href="./admin.php">Administracion</a></li>
            </ul>
        </nav>
    </header>
     <!-- Contenedor de Tutoriales -->
    <div class="container">
        <h1>Tutoriales Disponibles</h1>
        <div class="tutorial-container">
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                $titulo = $row['titulo'];
                $imagen_url = $row['imagen_url'];
                $nombre_archivo = strtolower(str_replace(' ', '_', $titulo)) . '.html';
                $id = $row['id_tutorial'];

                echo "<div class='tutorial-card' onclick=\"window.location.href='plantillaadmin.php?id_tutorial=$id'\">";
               //echo "<div class='tutorial-card' onclick=\"window.location.href='tutoriales/$nombre_archivo'\">";
                echo "<img src='$imagen_url' alt='$titulo'>";
                echo "<h3>$titulo</h3>";
                echo "</div>";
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
