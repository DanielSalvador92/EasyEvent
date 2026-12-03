<?php

require_once "conexion.php";

$id = $_POST["id"];
$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$correo = $_POST["correo"];
$telefono = $_POST["telefono"];

$sql = "UPDATE usuarios
         SET nombre = :nombre,
             apellido = :apellido,
             correo = :correo,
             telefono = :telefono
        WHERE id = :id;";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    ":nombre" => $nombre,
    ":apellido" => $apellido,
    ":correo" => $correo,
    ":telefono" => $telefono,
    ":id" => $id,
]);

echo "Usuario actualizado correctamente";

?>