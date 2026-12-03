<?php

$host = "localhost";
$basedatos = "Easy_Event";
$usuario = "root";
$password = "";

try {

    $conexion = new PDO(
        "mysql:host=$host:3306;dbname=$basedatos;charset=utf8mb4",
        $usuario,
        $password
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    

} catch (PDOException $e) {

    die("Error de conexión: " . $e->getMessage());

}

?>