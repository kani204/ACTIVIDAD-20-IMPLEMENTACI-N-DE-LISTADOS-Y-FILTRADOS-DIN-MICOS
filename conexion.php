<?php
/**
 * Archivo de conexión a la base de datos MySQL
 * Actividad 20 - Listados y Filtrados Dinámicos
 */

// Configuración de la base de datos
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "inmobiliaria";

// Crear conexión
$conexion = mysqli_connect($servidor, $usuario, $password, $base_datos);

// Verificar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Establecer charset UTF-8
mysqli_set_charset($conexion, "utf8");

// Función para cerrar la conexión
function cerrarConexion($conexion) {
    mysqli_close($conexion);
}
?>
