<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombres = htmlspecialchars($_POST['nombres']);
    $apellidos = htmlspecialchars($_POST['apellidos']);
    $email = htmlspecialchars($_POST['email']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    $destinatario = "contacto@movilhealth.com"; 
    $asunto = "Nuevo mensaje de contacto desde el formulario";

    $cuerpo = "
    <html>
    <head>
        <title>Formulario de contacto</title>
    </head>
    <body>
        <h2>Nuevo mensaje de contacto</h2>
        <p><strong>Nombres:</strong> $nombres</p>
        <p><strong>Apellidos:</strong> $apellidos</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Teléfono:</strong> $telefono</p>
        <p><strong>Mensaje:</strong></p>
        <p>$mensaje</p>
    </body>
    </html>
    ";

    $cabeceras = "MIME-Version: 1.0" . "\r\n";
    $cabeceras .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
    $cabeceras .= "From: $email" . "\r\n";

    if (mail($destinatario, $asunto, $cuerpo, $cabeceras)) {
        echo "Gracias por contactarnos. Te responderemos pronto.";
    } else {
        echo "Hubo un problema al enviar tu mensaje. Por favor, inténtalo de nuevo más tarde.";
    }
}
?>
