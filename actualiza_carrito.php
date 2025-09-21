<?php
session_start();

// Verificar si se ha enviado un ID de producto y una cantidad
if (isset($_POST['producto_id']) && isset($_POST['cantidad'])) {
    $producto_id = (int)$_POST['producto_id'];
    $cantidad = (int)$_POST['cantidad'];

    // Si la cantidad es válida
    if ($producto_id > 0 && $cantidad > 0) {
        // Buscar el producto en el carrito
        $key = array_search($producto_id, $_SESSION['carrito']);
        if ($key !== false) {
            // Actualizamos la cantidad en el carrito
            $_SESSION['carrito'][$key] = ['id' => $producto_id, 'cantidad' => $cantidad];
            // Redirigir de vuelta al carrito
            header('Location: carrito.php');
            exit();
        }
    }
}

// Redirigir al carrito si algo salió mal
header('Location: carrito.php');
exit();
?>
