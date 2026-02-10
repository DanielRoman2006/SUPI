<?php
// enviar_horario_alumno_pdf.php con PHPMailer

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluye los archivos de PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php'; // Solo si usas SMTP

// Iniciar sesión para acceder al alumno_id
session_start();

if (!isset($_SESSION['alumno_id'])) {
    echo json_encode(['success' => false, 'message' => 'Sesión no iniciada.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$correo_destino = filter_var($input['correo'], FILTER_VALIDATE_EMAIL);
$grupo_id = (int)($input['grupo_id'] ?? 0);

if (!$correo_destino || $grupo_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Correo no válido o ID de grupo no especificado.']);
    exit;
}

// Generar el PDF y obtener su contenido
ob_start();
// Pasamos el ID del grupo para que el script de generación de PDF lo use
require 'generar_pdf_horario_alumno.php';
$pdf_content = ob_get_clean();

if (empty($pdf_content)) {
    echo json_encode(['success' => false, 'message' => 'Error al generar el PDF.']);
    exit;
}

// Configuración de PHPMailer
$mail = new PHPMailer(true);

try {
    // Configuración del servidor SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.hostinger.com'; // Servidor de salida (SMTP)
    $mail->SMTPAuth   = true;
    $mail->Username   = 'coordinacion@supi.click'; // Tu correo completo
    $mail->Password   = '9^[mCNvG'; // Contraseña de tu buzón
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Para el puerto 465, usa ENCRYPTION_SMTPS.
    $mail->Port       = 465; // Puerto del servidor de salida (SMTP)
    $mail->CharSet = 'UTF-8';

    // Configuración del remitente y destinatario
    $mail->setFrom('coordinacion@supi.click', 'Coordinacion Supi');
    $mail->addAddress($correo_destino);

    // Contenido del correo
    $mail->isHTML(true);
    $mail->Subject = 'Tu Horario de Alumno';
    $mail->Body    = 'Hola,<br><br>Adjunto tu horario en formato PDF.<br><br>Saludos,<br>El equipo de Coordinación';
    $mail->AltBody = 'Hola, aquí está tu horario de alumno, adjunto en PDF.';

    // Adjuntar el PDF
    $mail->addStringAttachment($pdf_content, 'horario_alumno.pdf', 'base64', 'application/pdf');

    $mail->send();
    echo json_encode(['success' => true, 'message' => 'Correo enviado correctamente.']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => "Error al enviar el correo. Mailer Error: {$mail->ErrorInfo}"]);
}
?>