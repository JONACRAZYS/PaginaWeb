<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "Debes iniciar sesión para suscribirte.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Suscripción</title>
    <link rel="stylesheet" type="text/css" href="suscripcion.css">
</head>
<body>
    <div class="subscription-container">
    <h2>Suscripción Mensual</h2>
    <form action="procesar_suscripcion.php" method="POST">
        <label for="nombre_titular">Nombre del Titular:</label>
        <input type="text" id="nombre_titular" name="nombre_titular" required><br>

        <label for="numero_tdc">Número de Tarjeta:</label>
        <input type="text" id="numero_tdc" name="numero_tdc" required><br>

        <label for="fecha_vencimiento">Fecha de Vencimiento:</label>
        <input type="month" id="fecha_vencimiento" name="fecha_vencimiento" required><br>

        <label for="cvv">CVV:</label>
        <input type="password" id="cvv" name="cvv" required><br>

        <button type="submit">Comprar</button>
    </form>
    </div>
</body>
</html>
