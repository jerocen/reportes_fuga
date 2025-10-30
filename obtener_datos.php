<?php
include("db.php");

$tipo = $_GET['tipo'] ?? ''; // puede ser 'edificios' o 'tipos_fugas'

if ($tipo === 'edificios')
{
    $result = $conexion->query("SELECT id, numero FROM edificios");
    $data = [];
    while ($row = $result->fetch_assoc())
    {
        $data[] = $row;
    }
    echo json_encode($data);
}

if($tipo === 'tipos_fugas')
{
    $result = $conexion->query("SELECT id, tipo FROM tipos_fugas");
    $data = [];
    while ($row = $result->fetch_assoc())
    {
        $data[] = $row;
    }
    echo json_encode($data);
}
?>
