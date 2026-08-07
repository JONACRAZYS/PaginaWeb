<?php
$alerta = isset($_GET['alerta']) ? $_GET['alerta'] : '';
$alertalogin = isset($_GET['alertalogin']) ? $_GET['alertalogin'] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión / Registrarse</title>
    <link rel="stylesheet" href="login_registercss.css">
</head>
<body>
    <!-- Encabezado -->
    <header>
        <div class="logo">
            <h1><a href="index.html">Poliorigami</a></h1>
        </div>
        <nav>
            <ul>
                <li><a href="tutoriales_unknow.php">Tutoriales</a></li>
                <li><a href="#sobre-nosotros">Sobre Nosotros</a></li>
                <li><a href="Inicio_Registro.php">Iniciar Sesión / Registrarse</a></li>
                <li><a href="#suscripcion">Suscribirse</a></li>
            </ul>
        </nav>
    </header>

    <div class="login-register-container">
        
        <!-- Formulario para poder Iniciar Sesión -->
        <form id="loginForm" action="login.php" method="POST">
            <h2>Iniciar Sesión</h2>
            <input type="text" name="nombre" placeholder="Nombre de Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
            <!-- Botones para ir a seccion de login o registro -->
            <p>¿No tienes una cuenta?</p>
            <a href="#" onclick="showForm('register')">Registrate aqui</a>
        </form>
        
        <!-- Formulario para el Registro -->
        <form id="registerForm" action="registro.php" method="POST" style="display:none;">
            <h2>Registrarse</h2>
            <input type="text" name="name" placeholder="Nombre de Usuario" required>
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Crear Cuenta</button>
            <!-- Botones para ir a seccion de login o registro -->
            <p>¿Ya tienes una cuenta?</p>
            <a href="#" onclick="showForm('login')">Inicia sesion aqui</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function showForm(form) {
            document.getElementById('loginForm').style.display = form === 'login' ? 'block' : 'none';
            document.getElementById('registerForm').style.display = form === 'register' ? 'block' : 'none';
        }
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const alerta = "<?php echo $alerta; ?>";
        if (alerta === "correo") {
            Swal.fire({
                icon: 'error',
                title: 'Correo duplicado',
                text: 'El correo ya está registrado. Intenta con otro.',
            });
        } else if (alerta === "nombre") {
            Swal.fire({
                icon: 'error',
                title: 'Nombre duplicado',
                text: 'El nombre de usuario ya está en uso. Intenta con otro.',
            });
        } else if (alerta === "registro_exitoso") {
            Swal.fire({
                icon: 'success',
                title: 'Registro exitoso',
                text: 'Tu cuenta ha sido creada. Por favor, inicia sesión.',
            });
        }
    });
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
        else if (alertalogin =="passworderror") {
            Swal.fire({
                icon: 'error',
                title: 'Contraseña Incorrecta',
                text: 'La contraseña que ingresaste es incorrecta',
            }); 
        }
        else if (alertalogin =="nombreerror") {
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
