<?php
// index.php - prueba básica en PHP

// Mostrar un mensaje de bienvenida
echo "<h1>¡Hola Mundo desde PHP en Plesk!</h1>";

// Información básica del servidor
echo "<p>Fecha y hora actual del servidor: " . date("Y-m-d H:i:s") . "</p>";
echo "<p>PHP versión: " . phpversion() . "</p>";

// Probar variables de entorno
echo "<h2>Variables de entorno:</h2>";
echo "<pre>";
print_r($_SERVER);
echo "</pre>";
