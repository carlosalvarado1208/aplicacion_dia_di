<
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

// Recibir datos del formulario
$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$cedula = $_POST['cedula'];
$fk_admin = $_POST['fk_operador_administrador'];

// Insertar en la base de datos
$sql = "INSERT INTO operador (nombre, apellidos, cedula, fk_operador_administrador)
        VALUES ('$nombre', '$apellidos', '$cedula', '$fk_admin')";

if ($conexion->query($sql) === TRUE) {
    header("Location: operador_creado.html");
    exit();
} else {
    echo "Error al registrar: " . $conexion->error;
}

$conexion->close();
?>