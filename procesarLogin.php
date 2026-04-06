<?php
include 'codigo.php'; // Conexión a la base de datos
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $correo = $_POST['correo'];
        $contrasena = $_POST['contrasena'];

        // Verificar si el correo existe
        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = :correo");
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar contraseña
            if (password_verify($contrasena, $usuario['contrasena'])) {
                // Contraseña correcta
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                header('Location: index.html');
                exit();
            } else {
                die("Error: Contraseña incorrecta.");
            }
        } else {
            die("Error: Correo no registrado.");
        }
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>