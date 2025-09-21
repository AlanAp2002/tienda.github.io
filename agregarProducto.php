<?php
// agregarProducto.php


require "funciones/conecta.php";
$con = conecta();
if (!isset($_REQUEST['idP']) || !isset($_REQUEST['cant']) || !isset($_REQUEST['idCliente'])) {
    echo "Error: Faltan datos.";
    exit;
}

// Recibe variables
$idP  = intval($_REQUEST['idP']); // Asegurarse de que sea un entero
$cant = intval($_REQUEST['cant']); // Asegurarse de que sea un entero
$id_cliente = intval($_REQUEST['idCliente']); // ID del cliente enviado

if ($cant <= 0) {
    echo "Error: La cantidad debe ser mayor a 0.";
    exit;
}

// Obtener id_pedido
$sql = "SELECT * FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
$res = $con->query($sql);
$num = $res->num_rows;

if ($num == 0) {
    // Crear un nuevo pedido si no existe
    $fecha = date('Y-m-d H:i:s'); // Fecha y hora actual
    $sql = "INSERT INTO pedidos (fecha, id_cliente) VALUES ('$fecha', $id_cliente)";
    if ($con->query($sql)) {
        $id_pedido = $con->insert_id; // Obtener el ID del nuevo pedido
    } else {
        echo "Error al crear el pedido.";
        exit;
    }
} else {
    // Obtener el ID del pedido existente
    $row = $res->fetch_assoc();
    $id_pedido = intval($row['id']);
}

// Obtener precio del producto
$sql = "SELECT costo FROM productos WHERE id = $idP";
$res = $con->query($sql);
$num = $res->num_rows;

if ($num > 0) {
    $row = $res->fetch_assoc();
    $costo = floatval($row['costo']);
} else {
    echo "Error: Producto no encontrado.";
    exit;
}

// Agregar producto al pedido
$sql = "SELECT * FROM pedidos_productos WHERE id_producto = $idP AND id_pedido = $id_pedido";
$res = $con->query($sql);
$num = $res->num_rows;

if ($num == 0) {
    // Insertar nuevo producto
    $sql = "INSERT INTO pedidos_productos (id_pedido, id_producto, cantidad, costo) 
            VALUES ($id_pedido, $idP, $cant, $costo)";
} else {
    // Actualizar cantidad si el producto ya existe en el pedido
    $sql = "UPDATE pedidos_productos 
            SET cantidad = cantidad + $cant 
            WHERE id_producto = $idP AND id_pedido = $id_pedido";
}

// Ejecutar la consulta de inserción o actualización
if ($con->query($sql)) {
    echo 1; // Éxito
} else {
    echo "Error al agregar el producto.";
}
?>
