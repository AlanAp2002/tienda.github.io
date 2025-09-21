<?php
    require "funciones/conecta.php";
    $con = conecta();
    session_start();  // Inicia la sesión para verificar si hay una sesión activa
    $sql = "SELECT * FROM productos WHERE status = 1 AND eliminado = 0 ORDER BY RAND() LIMIT 6";
    $res = $con->query($sql);
    $num = $res->num_rows;
?>


<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Promociones y Productos</title>
        <link rel="stylesheet" href="estilos/styles.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
    </head>
<body>
    <!-- Encabezado -->
    <?php require "menu.php"; ?>
    
    <section class="carousel">
        <h1>Promociones</h1>
        <?php
        $query = "SELECT archivo, archivo_n FROM promociones ORDER BY RAND() LIMIT 3";
        $result = $con->query($query);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $ruta = 'Administrador/promociones/archivos/' . $row['archivo'];
                echo '<img src="' . $ruta . '" alt="' . htmlspecialchars($row['archivo_n']) . '">';
            }
        } else {
            echo "No se encontraron promociones.";
        }
        ?>
    </section>

    <!-- Sección de Productos -->
    <section class="productos">
        <h2>Productos Destacados</h2>
        <div class="product-grid">
        <?php

            $res = $con->query($sql); // Ejecutar la consulta
            $num = $res->num_rows; // Obtener el número de filas
   
            for ($i = 0; $i < $num; $i++) {
                $row = $res->fetch_array(); // Obtener la fila correspondiente al índice actual
                        
                $id = $row['id'];
                $nombre = $row['nombre'];
                $costo = $row['costo'];
                $ruta = 'Administrador/productos/archivos/' . $row['archivo'];
                $archivoAlt = htmlspecialchars($row['archivo_n']);
                        
                echo "<div class='empleado' id='fila-$id'>";
                echo '<a href="productos_detalle.php?id=' . urlencode($id) . '">';
                echo '<img src="' . htmlspecialchars($ruta) . '" alt="' . $archivoAlt . '" style="width: 100%; height: auto;">';
                echo '</a>';
                echo '<p>';
                echo "<span class='empleado-nombre'>$nombre</span>";
                echo '<p>';
                echo "<span class='empleado-correo'>$$costo</span>";
                echo '<p>';
                echo "<a href='productos_detalle.php?id=$id' class='link-detalle'>";
                echo "</a>";
                echo "<span class='empleado-opciones'>";
                if (isset($_SESSION['usuario'])) {
                    echo '<button onclick="agregarProducto('.$id.')">Agregar</button>';
                    echo '<input type="number" min="1" value="1" id="cantidad'. $id .'">';
                    echo '<div id="mensaje'.$id.'"></div>';
                } else {
                    echo '<form method="post" action="login.php">';
                    echo '<button type="submit">Iniciar sesión para comprar</button>';
                    echo '</form>';
                }
                    echo "</span>";
                    echo "</div>";
                }
                        
            ?>

        </div>
    </section>


    <!-- Pie de Página -->
    <section>
        <footer>
            <p>Derechos Reservados © 2024</p>
            <p><a href="#">Términos y Condiciones</a></p>
            <p>
                <a href="#">Facebook</a> |
                <a href="#">Twitter</a> |
                <a href="#">Instagram</a>
            </p>
        </footer>
    </section>
    <script>
        function agregarProducto(idP) {
            var cant = $('#cantidad' + idP).val();
            var idCliente = <?php echo isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 'null'; ?>; // Obtener el ID del cliente de la sesión
            
            console.log('ID del Producto:', idP, 'Cantidad:', cant, 'ID del Cliente:', idCliente);  // Depuración
            
            if (cant > 0 && idCliente !== null) { // Asegurarse de que el cliente esté autenticado
                $.ajax({
                    url: 'agregarProducto.php',
                    type: 'post',
                    dataType: 'text',
                    data: { idP: idP, cant: cant, idCliente: idCliente }, // Agregar el ID del cliente
                    success: function(res) {
                        console.log('Respuesta del servidor:', res);  // Depuración
                        if (res == 1) {
                            $('#mensaje' + idP).html('Agregado!!!');
                        } else {
                            $('#mensaje' + idP).html('Error al agregar.');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert('Error: ' + textStatus + ', ' + errorThrown);
                    }
                });
            } else {
                if (idCliente === null) {
                    alert('Debe iniciar sesión para agregar productos.');
                } else {
                    alert('La cantidad debe ser mayor a 0.');
                }
            }
        }
    </script>

    </body>
</html>
