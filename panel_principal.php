<?php
session_start();
include 'conexion.php';

// Seguridad: Si no ha hecho login, lo manda al inicio
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: index.php");
    exit();
}

// Lógica para guardar nuevos reportes (Validación básica)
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
<head><title>Panel de Reportes</title></head>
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
    <table border="1" style="width: 80%; border-collapse: collapse;">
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