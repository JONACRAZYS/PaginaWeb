<?php
session_start(); // Inicia la sesión para verificar si el usuario está autenticado
$alertalogin = isset($_GET['alertalogin']) ? $_GET['alertalogin'] : '';
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 2) {
    // Si no es administrador, redirigir a otra página o mostrar un mensaje de acceso denegado
    header("Location: index.html");
    exit();
}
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

    <!-- Sección Principal / Banner -->
    <section class="banner">
        <h2>Usted ha ingresado al modo Admnistrador de PoliOrigami</h2>
        <p>Para acceder al menu de administrador dar click al boton.</p>
        <a href="./admin.php" class="btn">Modo administrador</a>
    </section>

    <!-- Llamado a la Acción para Suscribirse -->
    <section id="suscripcion">
        <h2>Listado de Suscripciones</h2>
        <p>En esta seccion se pueden revisar todas las suscripciones que se tienen registradas en nuestra pagina web</p>
        <a href="admin_suscripciones.php" class="btn">Ver suscripciones</a>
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

    /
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
        else if (alertalogin ==passworderror) {
            Swal.fire({
                icon: 'error',
                title: 'Contraseña Incorrecta',
                text: 'La contraseña que ingresaste es incorrecta',
            }); 
        }
        else if (alertalogin ==nombreerror) {
            Swal.fire({
                icon: 'error',
                title: 'Nombre Incorrecto',
                text: 'El nombre que ingresaste es incorrecto',
            }); 
        }
     });
    </script>
</body>
</html>
