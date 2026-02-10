<?php
// enviar_horario.php con PHPMailer

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluye los archivos de PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php'; // Solo si usas SMTP

// Iniciar sesión para acceder al maestro_id
session_start();

if (!isset($_SESSION['maestro_id'])) {
    echo json_encode(['success' => false, 'message' => 'Sesión no iniciada.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$correo_destino = filter_var($input['correo'], FILTER_VALIDATE_EMAIL);

if (!$correo_destino) {
    echo json_encode(['success' => false, 'message' => 'Correo no válido']);
    exit;
}

// Generar el PDF y obtener su contenido
ob_start();
$pdf_content = include 'generar_pdf_horario.php';
ob_end_clean();

if (empty($pdf_content)) {
    echo json_encode(['success' => false, 'message' => 'Error al generar el PDF.']);
    exit;
}

// Configuración de PHPMailer
$mail = new PHPMailer(true);

try {
    // Configuración del servidor SMTP de tu hosting
    $mail->isSMTP();
    $mail->Host       = 'smtp.hostinger.com'; // Servidor de salida (SMTP)
    $mail->SMTPAuth   = true;
    $mail->Username   = 'coordinacion@supi.click'; // Tu correo completo
    $mail->Password   = '9^[mCNvG'; // ¡IMPORTANTE! Reemplaza esto con la contraseña de tu buzón.
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Para el puerto 465, usa ENCRYPTION_SMTPS.
    $mail->Port       = 465; // Puerto del servidor de salida (SMTP)

    // Configuración del remitente y destinatario
    $mail->setFrom('coordinacion@supi.click', 'Coordinacion Supi');
    $mail->addAddress($correo_destino);

    // Contenido del correo
    $mail->isHTML(true);
    $mail->Subject = 'Tu Horario de Docente';
    $mail->Body    = 'Hola,<br><br>Adjunto su horario  en formato PDF.<br><br>Saludos,<br>El equipo de Coordinación';
    $mail->AltBody = 'Hola, aquí está su horario de docente ,adjunto en PDF.';

    // Adjuntar el PDF
    $mail->addStringAttachment($pdf_content, 'horario_docente.pdf', 'base64', 'application/pdf');

    $mail->send();
    echo json_encode(['success' => true, 'message' => 'Correo enviado correctamente.']);

} catch (Exception $e) {
    // Aquí PHPMailer te dará un error detallado
    echo json_encode(['success' => false, 'message' => "Error al enviar el correo. Mailer Error: {$mail->ErrorInfo}"]);
}
?>