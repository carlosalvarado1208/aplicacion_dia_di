<?php
// seleccionar_maquina.php
$host = '127.0.0.1';
$port = '3307';
$dbname = 'di_dia_app';
$user = 'root';
$password = '';

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "di_dia_app", 3307);
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Consultar montacargas
$montacargas_sql = "SELECT id, nombre FROM montacargas";
$montacargas_resultado = $conexion->query($montacargas_sql);

// Consultar tractomulas
$tractomulas_sql = "SELECT id, nombre FROM tractomulas";
$tractomulas_resultado = $conexion->query($tractomulas_sql);

// Guardar resultados en arrays para pasar al HTML
$montacargas = [];
while ($row = $montacargas_resultado->fetch_assoc()) {
    $montacargas[] = $row;
}

$tractomulas = [];
while ($row = $tractomulas_resultado->fetch_assoc()) {
    $tractomulas[] = $row;
}

$conexion->close();

// Pasar datos a la vista
include 'seleccionar_maquina.html';
?>
