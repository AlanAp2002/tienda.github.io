<?php
///respuesta_index.php
    require "funciones/conecta.php"; 

    $con = conecta(); 

    $correo = $_REQUEST['correo'];
    $pass = $_REQUEST['pass'];   

    $sql = "SELECT * FROM clientes WHERE correo = '$correo' AND eliminado = 0";
    $res = $con->query($sql); 
    $num = $res->num_rows;

    // Verificar si se encontró el correo en la base de datos
    if ($num > 0) {
        $row = $res->fetch_assoc();

        // Verificar si la contraseña encriptada coincide con la contraseña almacenada en la base de datos
        if (password_verify($pass, $row['pass'])) {
            session_start();
            $_SESSION['usuario'] = $row['nombre']; // Guardar el nombre del usuario en la sesión
            $_SESSION['id_usuario'] = $row['id']; // Guardamos el ID en la sesión

            echo 1; 
        } else {
            echo 0; 
        }
    } else {
        echo 10; 
    }
?>