<?php
    require "funciones/conecta.php"; 
    $con = conecta(); 
    session_start();
    $sql = "SELECT * FROM productos WHERE status = 1 AND eliminado = 0";
    $res = $con->query($sql);
    $num = $res->num_rows;
?>
<html>
    <head>
        <title>Lista de Productos</title>
        <link rel="stylesheet" href="estilos/productos.css"> 
        <link rel="stylesheet" href="estilos/styles.css"> 
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>
    <body>

        <?php require "menu.php"; ?>
        <div class="contenedor-principal">
                <h1>Lista de Productos <?php echo "($num)" ?></h1>
                <div class="encabezado">
                        <span class="encabezado-nombre">Nombre</span>
                        <span class="encabezado-rol">Costo</span>
                        <span class="encabezado-correo">Descripcion</span>
                        <span class="encabezado-opciones">Imagen</span>
                </div>
                <div class="lista-empleados">
                    <!-- Fila de encabezados -->
                    <?php
                        $res = $con->query($sql); // Ejecutar la consulta
                        $num = $res->num_rows; // Obtener el número de filas
                        
                        for ($i = 0; $i < $num; $i++) {
                            $row = $res->fetch_array(); // Obtener la fila correspondiente al índice actual
                        
                            $id = $row['id'];
                            $nombre = $row['nombre'];
                            $descripcion = $row['descripcion'];
                            $costo = $row['costo'];
                            $ruta = 'Administrador/productos/archivos/' . $row['archivo'];
                            $archivoAlt = htmlspecialchars($row['archivo_n']);
                        
                            echo "<div class='empleado' id='fila-$id'>";
                            echo "<span class='empleado-nombre'>$nombre</span>";
                            echo "<span class='empleado-correo'>$$costo</span>";
                            echo "<a href='productos_detalle.php?id=$id' class='link-detalle'>";
                            echo "<span class='empleado-correo'>$descripcion</span>";
                            echo "</a>";
                            echo '<a href="productos_detalle.php?id=' . urlencode($id) . '">';
                            echo '<img src="' . htmlspecialchars($ruta) . '" alt="' . $archivoAlt . '" style="width: 100%; height: auto;">';
                            echo '</a>';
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
        </div>
        <!-- Pie de Página -->
        <footer>
            <p>Derechos Reservados © 2024</p>
            <p><a href="#">Términos y Condiciones</a></p>
            <p>
                <a href="#">Facebook</a> | 
                <a href="#">Twitter</a> | 
                <a href="#">Instagram</a>
            </p>
        </footer>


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
