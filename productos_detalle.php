<?php  
  require "funciones/conecta.php";  
  session_start();  
  $con = conecta();  
  $id = $_REQUEST['id'];  
  require "menu.php";
  $sql = "SELECT nombre, codigo, descripcion, costo, stock, archivo_n, archivo FROM productos WHERE id = $id";  
  $resultado = $con->query($sql);

  if ($resultado) {    
      if ($productos = $resultado->fetch_assoc()) {        
          $ruta_foto = "Administrador/productos/archivos/" . $productos['archivo']; // Ruta completa a la foto        
          $nombre_foto_original = $productos['archivo_n']; // Nombre original del archivo        
          $foto_a_mostrar = $ruta_foto; // Variable para almacenar la ruta de la foto a mostrar          
          
          // Si no existe la foto del producto, usar la imagen por defecto
          if ($productos['archivo'] == '') {            
              $foto_a_mostrar = "archivos/faltaimagen.jpg";        
          }        

          echo "<div class='empleado-info'>";        
          echo "<img src='$foto_a_mostrar' alt='Imagen de producto' class='empleado-imagen'>"; // Usa la ruta de la foto a mostrar        
          echo "<title>Datos del producto </title>";        
          echo "<h2>Datos del producto:</h2>";        
          echo "<p>Nombre: {$productos['nombre']} </p>";        
          echo "<p>Codigo: {$productos['codigo']}</p>";        
          echo "<p>Descripcion: {$productos['descripcion']}</p>";        
          echo "<p>Costo:$ {$productos['costo']}</p>";        
          echo "<p>Existencias: {$productos['stock']}</p>";        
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
      } else {        
          echo "Error: Producto no encontrado con ID: $id";    
      }
  } else {    
      echo "Error al buscar datos del producto: " . $con->error;
  }
  
  $con->close(); // Cerrar la conexión a la base de datos
?>

<!-- Incluir el bloque de jQuery si aún no está incluido -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- Agregar la función JS para agregar el producto al carrito -->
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
<footer>
            <p>Derechos Reservados © 2024</p>
            <p><a href="#">Términos y Condiciones</a></p>
            <p>
                <a href="#">Facebook</a> | 
                <a href="#">Twitter</a> | 
                <a href="#">Instagram</a>
            </p>
        </footer>
<style>
  /* Aquí van los estilos que ya proporcionaste */
  .empleado-info { 
    border: 1px solid #ccc; 
    padding: 20px; 
    border-radius: 5px; 
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); 
    position: relative; 
  }

  .empleado-imagen { 
    position: absolute; 
    top: 20px; 
    right: 20px; 
    width: 200px; 
    height: 250px; 
    border-radius: 0%; 
    object-fit: cover; 
    border: 3px solid #ccc; 
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); 
  }

  .empleado-info p { 
    margin-bottom: 10px; 
  }

  .empleado-info span { 
    font-weight: bold; 
  }

  button { 
    background-color: #007bff; 
    color: #fff; 
    border: none; 
    padding: 10px 20px; 
    border-radius: 5px; 
    font-size: 16px; 
    cursor: pointer; 
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
  }

  button[type="submit"] { 
    background-color: #28a745; 
  }

  button[type="submit"]:not([name="producto_id"]) { 
    background-color: #3546dc; 
  }

  input[type="number"] { 
    width: 60px; 
    padding: 5px; 
    border: 1px solid #ccc; 
    border-radius: 5px; 
    text-align: center; 
    font-size: 14px;
  }
</style>
