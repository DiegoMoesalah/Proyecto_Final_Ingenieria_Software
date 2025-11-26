<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars($_POST['nombre']);
    $correo = htmlspecialchars($_POST['correo']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    // Destinatario
    $to = "miemail@dominio.com";  // Cambia esto por tu correo de destino
    $subject = "Nuevo mensaje de contacto";

    // Contenido del mensaje
    $message = "
    Nombre: $nombre\n
    Correo: $correo\n
    Mensaje:\n$mensaje\n
    ";

    // Cabeceras
    $headers = "From: $correo\r\n";
    $headers .= "Reply-To: $correo\r\n";

    // Enviar correo
    if (mail($to, $subject, $message, $headers)) {
        $_SESSION['mensaje'] = '¡Mensaje enviado correctamente!';
    } else {
        $_SESSION['mensaje'] = 'Hubo un error al enviar el mensaje. Inténtalo nuevamente.';
    }

    // Redirigir de vuelta al formulario de contacto
    header('Location: contacto_formulario.php');
    exit;
} else {
    echo "Método no permitido.";
}
?>
