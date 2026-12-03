<?php
require_once "conexion.php";

// Consultas para obtener los totales reales de tu base de datos
// (Ajusta los nombres de las tablas si en tu Easy_Event.sql se llaman diferente)
$total_usuarios = $conexion->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();

// Si ya tienes una tabla de eventos, descomenta la siguiente línea y borra el 0:
// $total_eventos = $conexion->query("SELECT COUNT(*) FROM eventos")->fetchColumn();
$total_eventos = 0; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - EasyEvent</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f6f9; display: flex; }
        .sidebar { width: 220px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .sidebar h2 { margin-top: 0; font-size: 20px; border-bottom: 1px solid #34495e; padding-bottom: 10px; }
        .sidebar a { display: block; color: #ecf0f1; text-decoration: none; padding: 10px 0; }
        .sidebar a:hover { color: #3498db; }
        .main { flex: 1; padding: 30px; }
        .cards { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex: 1; }
        .card h3 { margin: 0 0 10px 0; color: #7f8c8d; font-size: 14px; text-transform: uppercase; }
        .card p { margin: 0; font-size: 28px; font-weight: bold; color: #2c3e50; }
        .panel { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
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

    <!-- Contenido principal -->
    <div class="main">
        <h1>Panel de Control General</h1>

        <!-- Tarjetas de información de valor -->
        <div class="cards">
            <div class="card">
                <h3>Total Usuarios</h3>
                <p><?php echo $total_usuarios; ?></p>
            </div>
            <div class="card">
                <h3>Eventos Activos</h3>
                <p><?php echo $total_eventos; ?></p>
            </div>
            <div class="card">
                <h3>Estado del Sistema</h3>
                <p style="color: #27ae60; font-size: 20px;">En línea</p>
            </div>
        </div>

        <!-- Resumen rápido -->
        <div class="panel">
            <h2>Últimos usuarios registrados</h2>
            <?php
            $ultimos = $conexion->query("SELECT nombre, apellido, correo FROM usuarios ORDER BY id DESC LIMIT 5");
            while ($fila = $ultimos->fetch(PDO::FETCH_ASSOC)) {
                echo "<p>• " . $fila['nombre'] . " " . $fila['apellido'] . " (" . $fila['correo'] . ")</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>
