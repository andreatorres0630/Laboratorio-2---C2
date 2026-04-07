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
<head><title>Acceso al Sistema</title>

<style>
    :root {
        --azul-profundo: #1a5276;
        --azul-agua: #3498db;
        --azul-claro: #ebf5fb;
        --blanco: #ffffff;
        --gris-suave: #bdc3c7;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--azul-claro);
        color: #333;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
        margin: 0;
    }

    /* Contenedores de Formulario */
    form {
        background: var(--blanco);
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
        margin-bottom: 30px;
    }

    h1, h2, h3 {
        color: var(--azul-profundo);
    }

    /* Inputs y Botones */
    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid var(--gris-suave);
        border-radius: 6px;
        box-sizing: border-box; /* Importante para el ancho */
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: var(--azul-agua);
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s;
    }

    button:hover {
        background-color: var(--azul-profundo);
    }

   
    table {
        width: 100%;
        max-width: 900px;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden; /* Para que los bordes redondeados se vean */
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    th {
        background-color: var(--azul-profundo);
        color: white;
        padding: 15px;
        text-align: left;
    }

    td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }

    tr:hover {
        background-color: #f1f7ff;
    }


    a {
        color: var(--azul-agua);
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        <input type="text" name="txt_usuario" placeholder="Usuario" required><br><br>
        <input type="password" name="txt_clave" placeholder="Contraseña" required><br><br>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>