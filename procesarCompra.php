<?php
// Incluir conexión a la base de datos
require 'conexion.php';

// Obtener los datos enviados por el cliente
$data = json_decode(file_get_contents("php://input"), true);
$carrito = $data['carrito'];
$idUsuario = $_SESSION['id_usuario']; // Supongamos que ya tienes una sesión iniciada con el usuario autenticado

if (empty($carrito) || !$idUsuario) {
    echo json_encode(['success' => false, 'message' => 'Carrito vacío o usuario no autenticado']);
    exit;
}

try {
    // Iniciar la transacción
    $pdo->beginTransaction();

    // Insertar el pedido
    $stmt = $pdo->prepare("INSERT INTO pedidos (id_usuario, fecha_pedido, total) VALUES (?, NOW(), ?)");
    $total = array_reduce($carrito, fn($sum, $item) => $sum + ($item['precio'] * $item['cantidad']), 0);
    $stmt->execute([$idUsuario, $total]);
    $idPedido = $pdo->lastInsertId();

    // Insertar los detalles del pedido y actualizar el stock
    foreach ($carrito as $item) {
        // Insertar en detalle_pedidos
        $stmt = $pdo->prepare("INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        $stmt->execute([$idPedido, $item['id'], $item['cantidad'], $item['precio']]);

        // Actualizar el stock de productos
        $stmt = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$item['cantidad'], $item['id']]);
    }

    // Confirmar la transacción
    $pdo->commit();

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    // Revertir en caso de error
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>