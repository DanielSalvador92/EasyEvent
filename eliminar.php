<?php

require_once "conexion.php";

$id = $_GET["id"];

$sql = "DELETE FROM usuarios WHERE id = :id";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    ":id" => $id
]);

echo "Usuario eliminado correctamente";

?>