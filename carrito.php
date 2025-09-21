<?php
    require "funciones/conecta.php";
    $con = conecta();
    session_start();
    
    // Obtener el ID del cliente desde la sesión o la solicitud
    $id_cliente = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 0;

    if ($id_cliente == 0) {
        echo "Error: No se ha encontrado el cliente.";
        exit;
    }

    // Obtener el ID del pedido en curso o crear uno nuevo
    $sql = "SELECT * FROM pedidos WHERE id_cliente = $id_cliente AND status = 0";
    $res = $con->query($sql);
    $num = $res->num_rows;

    if ($num == 0) {
        echo "Error: No hay pedidos activos para este cliente.";
        header("Location: pedidosCerrados.php");
    } else {
        // Obtener el ID del pedido activo
        $row = $res->fetch_assoc();
        $id_pedido = intval($row['id']);
        
        // Guardar el status del pedido en una variable
        $status = intval($row['status']); // Aquí se guarda el status
    }

    // Obtener los productos del pedido
    $sql = "SELECT pp.id_producto, pp.cantidad, p.nombre, p.descripcion, pp.costo
            FROM pedidos_productos pp
            JOIN productos p ON pp.id_producto = p.id
            WHERE pp.id_pedido = $id_pedido";
    $res = $con->query($sql);
    $num = $res->num_rows;
?>

<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carrito de Compras</title>
        <link rel="stylesheet" href="estilos/carrito.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>
<body>
    <?php require "menu.php"; ?>
    
    <div class="contenedor-principal">
        <h1>Carrito de Compras </h1>
        <!-- Encabezado del carrito -->
        <div class="encabezado">
            <span class="encabezado-producto">Producto</span>
            <span class="encabezado-cantidad">Cantidad</span>
            <span class="encabezado-precio">Precio Unitario</span>
            <span class="encabezado-subtotal">Subtotal</span>
            <span class="encabezado-eliminar">Eliminar</span>
        </div>
        <!-- Lista de productos en el carrito -->
        <div class="lista-productos">
            <?php
                $total = 0;
                while ($row = $res->fetch_assoc()) {
                    $id = $row['id_producto'];
                    $nombre = $row['descripcion'];
                    $precio = $row['costo'];
                    $cantidad = $row['cantidad'];
                    $subtotal = $precio * $cantidad;
                    $total += $subtotal;
                    echo "<div class='producto' id='fila-$id'>";
                    echo "<span class='producto-nombre'>$nombre</span>";
                    echo "<span class='producto-cantidad'><input type='number' id='cantidad-$id' value='$cantidad' min='1' onchange='actualizarSubtotal($id, $precio)'></span>";
                    echo "<span class='producto-precio'>$" . number_format($precio, 2) . "</span>";
                    echo "<span class='producto-subtotal' id='subtotal-$id'>$" . number_format($subtotal, 2) . "</span>";
                    echo "<span class='producto-eliminar'><button onclick='eliminarProducto($id)'>Eliminar</button></span>";
                    echo "</div>";   
                }
                    echo "<div class='producto'>";
                    echo "<span class='producto-nombre'></span>";
                    echo "<span class='producto-cantidad'></span>";
                    echo "<span class='producto-precio'>Total =</span>";
                    echo "<div id='total-general'>$$total</div>";
                    
                    echo "<span class='producto-finalizar'><button onclick='window.location.href=\"carrito2.php\"'>Finalizar Compra</button></span>";
                    echo "</div>";
                    
            ?>
        </div>
    </div>
    <script>
        function actualizarSubtotal(id, precio) {
            let cantidad = parseInt(document.getElementById(`cantidad-${id}`).value);

            // Asegura que la cantidad sea válida
            if (isNaN(cantidad) || cantidad < 1) {
                cantidad = 1;
                document.getElementById(`cantidad-${id}`).value = cantidad;
            }

            // Calcula el subtotal
            const subtotal = cantidad * precio;
            document.getElementById(`subtotal-${id}`).textContent = `$${subtotal.toFixed(2)}`;

            // Llama a la función para actualizar la base de datos
            actualizarCantidadEnBaseDeDatos(id, cantidad);

            // Recalcular el total de todos los productos
            calcularTotal();
        }


function calcularTotal() {
    let total = 0;
    const subtotales = document.querySelectorAll('.producto-subtotal');
    subtotales.forEach(subtotalElement => {
        const subtotal = parseFloat(subtotalElement.textContent.replace('$', '').replace(',', ''));
        total += subtotal;
    });

    // Update the total displayed in the HTML
    document.getElementById('total-general').textContent = `$${total.toFixed(2)}`;
}

function actualizarCantidadEnBaseDeDatos(id_producto, cantidad) {
    $.ajax({
        url: 'actualizar_cantidad.php',
        type: 'POST',
        data: {
            id_producto: id_producto,
            cantidad: cantidad
        },
        success: function(response) {
            if (response === 'success') {
                console.log("Cantidad actualizada en la base de datos");
            } else {
                alert("Hubo un error al actualizar la cantidad.");
            }
        },
        error: function() {
            alert("Hubo un problema con la solicitud AJAX.");
        }
    });
}

function eliminarProducto(id) {
    if (confirm("¿Está seguro de que desea eliminar este producto?")) {
        $.ajax({
            url: 'eliminar_producto.php',
            type: 'POST',
            data: { id_producto: id },
            success: function(response) {
                if (response === 'success') {
                    document.getElementById(`fila-${id}`).remove();
                } else {
                    alert("Hubo un error al eliminar el producto.");
                }
            },
            error: function() {
                alert("Hubo un problema con la solicitud AJAX.");
            }
        });
    }
}

    </script>
    <footer>
        <p>Derechos Reservados © 2024</p>
        <p><a href="#">Términos y Condiciones</a></p>
        <p>
            <a href="#">Facebook</a> |
            <a href="#">Twitter</a> |
            <a href="#">Instagram</a>
        </p>
    </footer>
</body>
</html>