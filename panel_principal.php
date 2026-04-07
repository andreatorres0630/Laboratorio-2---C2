<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: index.php");
    exit();
}


if (isset($_POST['btn_guardar'])) {
    $desc = htmlspecialchars($_POST['txt_desc']);
    $ubica = htmlspecialchars($_POST['txt_ubica']);

    if (!empty($desc) && !empty($ubica)) {
        $sql_insert = "INSERT INTO reportes (descripcion, ubicacion) VALUES ('$desc', '$ubica')";
        $conexion->query($sql_insert);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head><title>Panel de Reportes</title>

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
    <h1>Bienvenido: <?php echo $_SESSION['usuario_logueado']; ?></h1>
    <a href="cerrar.php">Cerrar Sesión</a>

    <hr>

    <h3>Registrar Nuevo Reporte de Agua</h3>
    <form method="POST">
        <input type="text" name="txt_desc" placeholder="Descripción del problema" required>
        <input type="text" name="txt_ubica" placeholder="Ubicación exacta" required>
        <button type="submit" name="btn_guardar">Guardar Reporte</button>
    </form>

    <hr>

    <h3>Listado de Reportes Registrados</h3>
    <table style="width: 80%; border-collapse: collapse;">
        <tr style="background-color: #ddd;">
            <th>ID</th>
            <th>Descripción</th>
            <th>Ubicación</th>
            <th>Estado</th>
            <th>Fecha</th>
        </tr>
        <?php
        $consulta = "SELECT * FROM reportes ORDER BY id DESC";
        $datos = $conexion->query($consulta);

        if ($datos->num_rows > 0) {
            while ($fila = $datos->fetch_assoc()) {
                echo "<tr>
                        <td>{$fila['id']}</td>
                        <td>{$fila['descripcion']}</td>
                        <td>{$fila['ubicacion']}</td>
                        <td>{$fila['estado']}</td>
                        <td>{$fila['fecha_registro']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No hay datos registrados.</td></tr>";
        }
        ?>
    </table>
</body>
</html>