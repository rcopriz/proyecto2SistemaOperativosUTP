
<?php
// Configuración de conexión
$host = 'mariadb';   // nombre del servicio definido en podman-compose.yml
$user = 'appuser';
$pass = 'apppass';
$db   = 'appdb';

// Intentar conexión
$mysqli = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($mysqli->connect_errno) {
    echo "<h2 style='color:red;'>❌ Error de conexión: " . $mysqli->connect_error . "</h2>";
    exit();
}

// Consulta de prueba
$result = $mysqli->query("SELECT NOW() AS fecha_actual");
$row = $result->fetch_assoc();
$fecha = $row['fecha_actual'];

// Mostrar resultado
echo "<h1>✅ Conexión a MariaDB exitosa</h1>";
echo "<p>Fecha actual del servidor SQL: <strong>$fecha</strong></p>";
echo "<p>Servidor PHP: " . phpversion() . "</p>";

// Verificar que mysqli esté cargado
if (extension_loaded('mysqli')) {
    echo "<p>Extensión <b>mysqli</b> está cargada correctamente ✔️</p>";
} else {
    echo "<p>⚠️ Extensión mysqli no cargada</p>";
}

// Cerrar conexión
$mysqli->close();
?>

