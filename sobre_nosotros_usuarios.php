<?php

session_start();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros - Poliorigami</title>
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
    <section class="banner3">
        <h2>Un viaje fascinante a través del arte milenario<br> del origami: Descubre, crea y conecta en Poliorigami</h2></br>
            <p>En Poliorigami, nos esforzamos por proporcionar recursos educativos y<br> entretenidos que te ayudarán a descubrir y dominar el arte del origami.<br> Nuestro objetivo es inspirarte a través de tutoriales paso a paso, videos <br>instructivos y una amplia variedad de patrones y diseños para explorar.</p></br>
    </section>

    <!-- Sección Principal / Banner -->
    <section class="banner4">
        <p>Somos un equipo de entusiastas del origami con años de experiencia en esta fascinante forma de expresión artística.<br> Desde nuestros primeros pliegues hasta los proyectos más complejos, hemos descubierto la belleza y la tranquilidad que el origami puede brindar.No dudes en explorar nuestra amplia colección de tutoriales,<br> desde aviones y animales hasta flores y objetos decorativos.<br> Estamos aquí para ayudarte a desarrollar tus habilidades y disfrutar de la magia del origami.
<br>¡Gracias por visitar Poliorigami! Esperamos que encuentres inspiración y diversión en cada pliegue.</p>
    <img width="400px" src="./imgs/iconogod.svg">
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
    </main>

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