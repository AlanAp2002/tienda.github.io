<?php
require "funciones/conecta.php";
$con = conecta();

// Obtener el ID del producto desde la solicitud AJAX
$id_producto = isset($_POST['id_producto']) ? intval($_POST['id_producto']) : 0;

if ($id_producto > 0) {
    // Eliminar el producto de la tabla 'pedidos_productos'
    $sql = "DELETE FROM pedidos_productos WHERE id_producto = $id_producto";
    if ($con->query($sql) === TRUE) {
        echo 'success';  // Retornar 'success' si la eliminación fue exitosa
    } else {
        echo 'error';  // Retornar 'error' si hubo algún problema
    }
} else {
    echo 'error';
}
?>
