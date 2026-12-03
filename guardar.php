<?php

require_once "conexion.php";

$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$correo = $_POST["correo"];
$telefono = $_POST["telefono"];

$sql = "INSERT INTO usuarios (nombre, apellido, correo, telefono)
        VALUES (:nombre, :apellido, :correo, :telefono)";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    ":nombre" => $nombre,
    ":apellido" => $apellido,
    ":correo" => $correo,
    ":telefono" => $telefono
]);

echo "<script>
        alert('Usuario creado con éxito');
        window.location.href = 'index.php';
      </script>";
exit();

?>
