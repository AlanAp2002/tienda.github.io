<?php
require "funciones/conecta.php";
$con = conecta();
session_start();

// Verificar si los datos han sido enviados correctamente
if (isset($_POST['id_producto']) && isset($_POST['cantidad'])) {
    $id_producto = intval($_POST['id_producto']);
    $cantidad = intval($_POST['cantidad']);
    
    // Obtener el ID del cliente desde la sesión
    $id_cliente = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 0;
    
    if ($id_cliente == 0) {
        echo "Error: No se ha encontrado el cliente.";
        exit;
    }
    
    // Obtener el ID del pedido en curso
    $sql = "SELECT id FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
    $res = $con->query($sql);
    if ($res->num_rows == 0) {
        echo "Error: No hay pedidos activos para este cliente.";
        exit;
    }
    $row = $res->fetch_assoc();
    $id_pedido = intval($row['id']);
    
    // Actualizar la cantidad en la tabla pedidos_productos
    $sql = "UPDATE pedidos_productos 
            SET cantidad = $cantidad 
            WHERE id_pedido = $id_pedido AND id_producto = $id_producto";
    
    if ($con->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "Error: " . $con->error;
    }
} else {
    echo "Error: Datos incompletos.";
}
?>
