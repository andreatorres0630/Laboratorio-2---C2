<?php
session_start();
include 'conexion.php';

if ($_POST) {
    $user = $_POST['txt_usuario'];
    $pass = $_POST['txt_clave'];

    $sql = "SELECT * FROM usuario WHERE nombre_usuario = '$user' AND clave = '$pass'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $_SESSION['usuario_logueado'] = $user;
        header("Location: panel_principal.php");
    } else {
        echo "<p style='color:red;'>Usuario o contraseña incorrectos</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head><title>Acceso al Sistema</title></head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        <input type="text" name="txt_usuario" placeholder="Usuario" required><br><br>
        <input type="password" name="txt_clave" placeholder="Contraseña" required><br><br>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>