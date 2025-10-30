<?php
include("db.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$edificio = $_POST['edificio'];
$tipo_fuga = $_POST['tipo_fuga'];
$descripcion = $_POST['descripcion'];

$sql = "INSERT INTO reportes_fugas (nombre, correo, edificio_id, tipo_fuga_id, descripcion)
VALUES ('$nombre', '$correo', '$edificio', '$tipo_fuga', '$descripcion')";

if($conexion->query($sql) === TRUE)
{
    echo "Reporte enviado correctamente.";
}
else
{
    echo "Error: " . $conexion->error;
}
?>
