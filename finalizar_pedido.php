<?php
require "funciones/conecta.php";
$con = conecta();
session_start();

// Obtener el ID del cliente desde la sesión
$id_cliente = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 0;

if ($id_cliente == 0) {
    echo "Error: No se ha encontrado el cliente.";
    exit;
}

// Obtener el ID del pedido activo
$sql = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res = $con->query($sql);

if ($res->num_rows == 0) {
    echo "Error: No hay pedidos activos para este cliente.";
    exit;
} else {
    $row = $res->fetch_assoc();
    $id_pedido = intval($row['id']);

    // Actualizar el estado del pedido a "finalizado"
    $sql_update = "UPDATE pedidos SET status = 1 WHERE id = $id_pedido";
    if ($con->query($sql_update) === TRUE) {
        echo "El pedido ha sido finalizado con éxito.";
        header("Location: carrito.php");

    } else {
        echo "Error al finalizar el pedido.";
    }
}
?>
