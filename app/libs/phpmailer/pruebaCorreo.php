
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/src/Exception.php';
require_once __DIR__ . '/src/PHPMailer.php';
require_once __DIR__ . '/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Configuración SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'tucorreo@gmail.com';         // 🔁 Tu correo real
    $mail->Password   = 'tu_app_password';            // 🔁 Contraseña de aplicación de Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Remitente y destinatario
    $mail->setFrom('tucorreo@gmail.com', 'Sistema VENTAS');
    $mail->addAddress('destinatario@gmail.com');      // 🔁 Correo al que enviarás la prueba

    // Contenido del mensaje
    $mail->isHTML(true);
    $mail->Subject = 'Prueba de envío de correo';
    $mail->Body    = '<h3>¡Funciona!</h3><p>Este es un correo de prueba enviado desde PHPMailer.</p>';

    $mail->send();
    echo '✅ Correo enviado correctamente';
} catch (Exception $e) {
    echo "❌ Error al enviar el correo: {$mail->ErrorInfo}";
}
