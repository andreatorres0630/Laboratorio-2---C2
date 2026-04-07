<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "sistema_agua";

$conexion = new mysqli($servidor, $usuario, $contrasena, $base_datos);

if ($conexion->connect_error) {
    die("Fallo en la conexión: " . $conexion->connect_error);
}
?>
