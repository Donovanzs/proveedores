<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "proveedores_db";

$conexion = mysqli_connect($servidor, $usuario, $password, $basedatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>