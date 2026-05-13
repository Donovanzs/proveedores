<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$celular = $_POST['celular'];
$email = $_POST['email'];

$sql = "INSERT INTO proveedores 
(nombre, direccion, telefono_residencial, celular, email)
VALUES 
('$nombre', '$direccion', '$telefono', '$celular', '$email')";

$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    echo "Proveedor guardado correctamente";
} else {
    echo "Error al guardar: " . mysqli_error($conexion);
}

?>