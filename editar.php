<?php

require_once "conexion.php";

$id = $_GET["id"];

$sql = "SELECT * FROM usuarios WHERE id = :id";

$stmt = $conexion->prepare($sql);

$stmt->execute([":id" => $id]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<h1>Editar usuario</h1>

<form action="actualizar.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $usuario["id"]; ?>">

    <input type="text" name="nombre" value="<?php echo $usuario["nombre"]; ?>" required>
    
    
    <input type="text" name="apellido" value="<?php echo $usuario["apellido"]; ?>" required>

    <input type="email" name="correo" value="<?php echo $usuario["correo"]; ?>" required>

    <input type="text" name="telefono" value="<?php echo $usuario["telefono"]; ?>">

    <button type="submit">Actualizar usuario</button>


