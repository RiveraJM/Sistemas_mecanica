<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluye clases de PHPMailer
require_once __DIR__ . '/src/Exception.php';
require_once __DIR__ . '/src/PHPMailer.php';
require_once __DIR__ . '/src/SMTP.php';

function enviarCorreoRecuperacion($correoDestino, $token) {
    $mail = new PHPMailer(true);

    try {
        // 🔍 DEBUG opcional para desarrollo (desactívalo en producción)
        $mail->SMTPDebug = 0; // Cambia a 2 si quieres ver errores
        $mail->Debugoutput = 'html';

        // Configura SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jhenrry.rivera@upeu.edu.pe'; // Tu correo Gmail
        $mail->Password   = 'yquv ddhj lntk kats';         // Contraseña de aplicación Gmail
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Emisor y receptor
        $mail->setFrom('jhenrry.rivera@upeu.edu.pe', 'Soporte VENTAS');
        $mail->addAddress($correoDestino);

        // Contenido
        $mail->isHTML(true);
        $mail->Subject = 'Recuperación de contraseña';
        $link = "http://localhost/VENTAS/index.php?views=resetPassword&token=$token";
        $mail->Body    = "
            <p>Hola,</p>
            <p>Has solicitado restablecer tu contraseña. Haz clic en el siguiente enlace:</p>
            <p><a href='$link'>$link</a></p>
            <p>Este enlace expirará en 1 hora.</p>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        file_put_contents(__DIR__ . '/error_mailer_log.txt', $mail->ErrorInfo); // Para debug
        return false;
    }
}
