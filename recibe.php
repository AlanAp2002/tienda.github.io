<?php
// Verificar que el formulario se haya enviado correctamente
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Capturar los datos del formulario
    $nombre = htmlspecialchars($_POST['nombre']);
    $apellidos = htmlspecialchars($_POST['apellidos']);
    $correo = htmlspecialchars($_POST['correo']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    // Dirección de correo del destinatario
    $to = "tiendaOnline@localhost";

    // Asunto del correo
    $subject = "Nuevo mensaje de contacto";

    // Cuerpo del correo
    $body = "
        <html>
        <head>
            <title>Mensaje de contacto</title>
        </head>
        <body>
            <h2>Nuevo mensaje recibido</h2>
            <p><strong>Nombre:</strong> $nombre $apellidos</p>
            <p><strong>Correo:</strong> $correo</p>
            <p><strong>Mensaje:</strong></p>
            <p>$mensaje</p>
        </body>
        </html>
    ";

    // Encabezados del correo
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: <$correo>" . "\r\n";

    // Enviar el correo
    if (mail($to, $subject, $body, $headers)) {
        echo "Correo enviado exitosamente.";
    } else {
        echo "Error al enviar el correo. Verifica tu configuración.";
    }
} else {
    echo "Acceso no autorizado.";
}

header("Location: contacto.php");
?>
