<?php
session_start();

// Verificar si el ID del producto está en la sesión
if (isset($_POST['id'])) {
    $producto_id = $_POST['id'];

    // Verificar si el producto existe en el carrito
    if (isset($_SESSION['carrito'][$producto_id])) {
        // Eliminar el producto del carrito
        unset($_SESSION['carrito'][$producto_id]);
        echo "Producto eliminado del carrito.";
    } else {
        echo "El producto no está en tu carrito.";
    }
} else {
    echo "No se ha recibido el ID del producto.";
}
?>
