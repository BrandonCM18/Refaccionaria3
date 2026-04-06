<?php
$host = "127.0.0.1";
$port = "5432";
$dbname = "refaccionaria";
$user = "postgres";
$password = "Axel180601";

try {
    $conexion = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}
?>
