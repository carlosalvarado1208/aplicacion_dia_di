<?php
$host = '127.0.0.1';
$port = '3307';
$dbname = 'di_dia_app';
$user = 'root';
$password = '';



// Conectar a la base de datos 'di_dia_app'
$conexion = new mysqli("localhost", "root", "", "di_dia_app", 3307); // puerto 3307 por XAMPP

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Capturar los datos del formulario y limpiar
$nombre = $conexion->real_escape_string($_POST['nombre']);
$apellidos = $conexion->real_escape_string($_POST['apellidos']);
$cedula = $conexion->real_escape_string($_POST['cedula']);

// Consultar si existe un operador con esos tres datos
$sql = "SELECT * FROM operador 
        WHERE nombre = '$nombre' AND apellidos = '$apellidos' AND cedula = '$cedula'";

$resultado = $conexion->query($sql);

// Verificar el resultado
if ($resultado->num_rows > 0) {
    echo "<script>alert('✅ Operador verificado correctamente.'); window.location.href='seleccionar_maquina.php';</script>";

} else {
    echo "<script>alert('❌ No se encontró un operador con esos datos.'); window.history.back();</script>";
}

$conexion->close();
?>