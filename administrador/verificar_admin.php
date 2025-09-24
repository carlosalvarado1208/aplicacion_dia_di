<?php
$host = '127.0.0.1';
$port = '3307';
$dbname = 'di_dia_app';
$user = 'root';
$password = '';

// Conectar
$conexion = new mysqli($host, $user, $password, $dbname, $port);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$nombre = $_POST['NOMBRE'];
$cedula = $_POST['CEDULA'];

// Convertir ambos campos a minúscula para comparación sin mayúsculas o tildes
$sql = "SELECT * FROM administrador 
        WHERE LOWER(NOMBRE) = LOWER(?) AND CEDULA = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $nombre, $cedula);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    // Redirige si encuentra el administrador
    header("Location:opciones_admi.html");
    exit;
} 

else {
    echo "<h2>Administrador no encontrado. Verifique los datos.</h2>";
    echo "<a href='javascript:history.back()'>Volver</a>";
}

$stmt->close();
$conexion->close();
?>
