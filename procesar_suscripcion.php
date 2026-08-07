<?php
include 'conexion.php';
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    echo "Debes iniciar sesión para realizar la suscripción.";
    exit();
}

// Obtener datos del formulario
$id_usuario = $_SESSION['user_id'];
$nombre_titular = $_POST['nombre_titular'];
$numero_tdc = $_POST['numero_tdc'];
$fecha_vencimiento = $_POST['fecha_vencimiento'];
$cvv = $_POST['cvv'];

// Comprobar si el usuario ya tiene una suscripción activa
$query_verificar = "SELECT * FROM suscripciones 
                    WHERE usuario_id = '$id_usuario' 
                    AND estado = 'Activo' 
                    AND fecha_expiracion >= CURDATE()";

$result_verificar = mysqli_query($conexion, $query_verificar);

if (mysqli_num_rows($result_verificar) > 0) {
    echo "Ya tienes una suscripción activa. No puedes suscribirte nuevamente.";
    exit();
}

// Simular validación de tarjeta de crédito (puedes integrar pasarelas de pago reales como PayPal o Stripe)
if (strlen($numero_tdc) != 16 || strlen($cvv) != 3) {
    echo "Error: Datos de la tarjeta no válidos.";
    exit();
}

// Configurar los valores de la suscripción
$tipo_suscripcion = "Mensual";
$fecha_inicio = date('Y-m-d');
$fecha_expiracion = date('Y-m-d', strtotime('+31 days'));
$estado = "Activo";

// Insertar la suscripción en la base de datos
$query = "INSERT INTO suscripciones (usuario_id, tipo_suscripcion, fecha_inicio, fecha_expiracion, estado) 
          VALUES ('$id_usuario', '$tipo_suscripcion', '$fecha_inicio', '$fecha_expiracion', '$estado')";

if (mysqli_query($conexion, $query)) {
    echo "Suscripción realizada con éxito.";
    header("Location: index_usuario_base.php"); // Redirige al contenido exclusivo
} else {
    echo "Error al procesar la suscripción: " . mysqli_error($conexion);
}
?>
