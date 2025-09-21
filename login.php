<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link rel="stylesheet" href="estilos/login.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <?php require "menu.php"; ?>
    </head>
    <body>
        <div class="login-container">
            <h1>Iniciar Sesión</h1>
            <form id="forma01" action="index.php" method="POST">
                <div class="grupo-formulario">
                    <label for="correo">Correo electrónico:</label>
                    <input type="text" id="correo" name="correo" placeholder="usuario@ejemplo.com">
                </div>
                <div class="grupo-formulario">
                    <label for="pass">Contraseña:</label>
                    <input type="password" id="pass" name="pass" placeholder="Contraseña">
                </div>
                <input type="submit" value="Iniciar Sesión" id="botonIniciar">
                <div id="mensaje"></div>
            </form>
        </div>
        <script>
            $(document).ready(function() {
                $('#botonIniciar').click(function(e) {
                    e.preventDefault();  // Evitar el envío por defecto
                    validarFormulario();
                });
            });

            function validarFormulario() {
                const correo = $('#correo').val();
                const pass = $('#pass').val();
                if (correo == '' || pass == '') {
                    alert("Faltan campos por llenar");
                } else {
                    $.ajax({
                        url: 'respuesta_login.php',
                        type: 'post',
                        dataType: 'text',
                        data: { correo: correo, pass: pass },
                        success: function(res) {
                            if (res == 1) {
                                $('#forma01').submit();  // Enviar el formulario después de la validación
                            } else {
                                $('#mensaje').show();
                                $('#mensaje').html('Correo o contraseña incorrectos');
                                setTimeout(function() {
                                    $('#mensaje').html('');
                                    $('#mensaje').hide();
                                }, 5000);
                            }
                        },
                        error: function() {
                            alert('Error en la solicitud');
                        }
                    });
                }
            }
        </script>
    </body>
</html>
