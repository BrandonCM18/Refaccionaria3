<?php
include 'codigo.php'; // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['direccion'];
        $contrasena = $_POST['contrasena'];

        // Validar los datos básicos
        if (empty($nombre) || empty($correo) || empty($contrasena)) {
            die("Error: Todos los campos obligatorios deben completarse.");
        }

        // Cifrar la contraseña
        $contrasenaCifrada = password_hash($contrasena, PASSWORD_DEFAULT);

        // Verificar si el correo ya existe
        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = :correo");
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            die("Error: El correo ya está registrado. <a href='login.html'>Inicia sesión aquí</a>.");
        }

        // Insertar el usuario en la base de datos
        $query = "INSERT INTO usuarios (nombre, correo, telefono, direccion, contrasena) 
                  VALUES (:nombre, :correo, :telefono, :direccion, :contrasena)";
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':contrasena', $contrasenaCifrada);

        if ($stmt->execute()) {
            echo "Registro exitoso. <a href='login.html'>Inicia sesión aquí</a>.";
        } else {
            die("Error: No se pudo completar el registro.");
        }
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>