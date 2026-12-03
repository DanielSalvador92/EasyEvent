<?php
require_once "conexion.php";

$sql ="SELECT * FROM usuarios";
$resultado =$conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios - EasyEvent</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f6f9; display: flex; }
        .sidebar { width: 220px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .sidebar h2 { margin-top: 0; font-size: 20px; border-bottom: 1px solid #34495e; padding-bottom: 10px; }
        .sidebar a { display: block; color: #ecf0f1; text-decoration: none; padding: 10px 0; }
        .sidebar a:hover { color: #3498db; }
        .main { flex: 1; padding: 30px; }
    </style>
</head>
<body>

    <!-- Menú lateral de navegación -->
    <div class="sidebar">
        <h2>EasyEvent</h2>
        <a href="dashboard.php">📊 Inicio / Dashboard</a>
        <a href="index.php">👥 Gestión de Usuarios</a>
        <a href="eventos.php">📅 Gestión de Eventos</a>
        <a href="#">🎟️ Reservas / Boletos</a>
    </div>

    <!-- Contenido principal de tu index -->
    <div class="main">
        <h1> Usuarios registrados</h1>

        <h2> Registrar Usuarios</h2>

        <form action="guardar.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre" required>

            <input type="text" name="apellido" placeholder="Apellido" required>
            
            <input type="email" name="correo" placeholder="Correo electronico" required>

            <input type="text" name="telefono" placeholder="Telefono">

            <button type="submit">Guardar usuario</button>
        </form>

        <br>

        <?php
        while ($usuario = $resultado->fetch(PDO::FETCH_ASSOC)) {
            echo $usuario["id"] . " - ";
            echo $usuario["nombre"] . " ";
            echo $usuario["apellido"] . " - ";
            echo $usuario["correo"];

            echo ' <a href="editar.php?id=' .$usuario["id"] . '">Editar</a>';
            echo ' <a href="eliminar.php?id=' .$usuario["id"] . '">Eliminar</a>';

            echo "<br>";
        }
        ?>
    </div>

</body>
</html>
