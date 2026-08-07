<?php
session_start(); // Inicia la sesión para verificar si el usuario está autenticado
$alertalogin = isset($_GET['alertalogin']) ? $_GET['alertalogin'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poliorigami</title>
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

    <!-- Sección Principal / Banner -->
    <section class="banner">
        <h2>Bienvenido a Tutoriales de Origami</h2>
        <p>Explora el arte del origami con nuestros tutoriales paso a paso.</p>
        <a href="tutoriales_usuario.php" class="btn">Empezar</a>
    </section>

    <!-- Llamado a la Acción para Suscribirse -->
    <section id="suscripcion">
        <h2>¿Quieres aprender más?</h2>
        <p>Suscríbete para acceder a tutoriales exclusivos y más.</p>
        <a href="formulario_suscripcion.php" class="btn">Suscribirse</a>
    </section>

    <!-- Pie de Página -->
    <footer class="footer">
        <h2>Encuéntranos en nuestras redes sociales</h2>
        <div class="social-media">
            <a href="https://www.facebook.com/jonaalexcreyze.tugfa/" target="_blank"><img src="./imgs/fb.png" alt="Facebook"></a>
            <a href="https://www.twitter.com" target="_blank"><img src="./imgs/x.png" alt="Twitter"></a>
            <a href="https://www.instagram.com/jonaalexcreyze/" target="_blank"><img src="./imgs/ig.png" alt="Instagram"></a>
            <a href="https://steamcommunity.com/id/JONACRAZYS/" target="_blank"><img src="./imgs/steam.png" alt="Steam"></a>
        </div>
        <p>&copy; 2024 JONACRAZYS</p>
        <p>Icons by Icons8</p>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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


    <script>
    //Script para la ventana login.
    document.addEventListener("DOMContentLoaded", function() {
        const alertalogin = "<?php echo $alertalogin; ?>";
        if (alertalogin == "exitologin") {
            Swal.fire({
                icon: 'success',
                title: 'Inicio Exitoso',
                text: 'Has iniciado sesion de manera correcta',
            });
        }
     });
    </script>

</body>
</html>
