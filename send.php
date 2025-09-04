<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$nomComplet = $_POST['name'];
$email = $_POST['email'];
$sujet = $_POST['subject'];
$message = $_POST['message'];


$mail = new PHPMailer(true);

try {
    // Configuration SMTP
    $mail->isSMTP();
    $mail->Host = $_ENV['MAIL_HOST'];
    $mail->SMTPAuth = true;
    $mail->Username = $_ENV['MAIL_USERNAME'];
    $mail->Password = $_ENV['MAIL_PASSWORD'];
    $mail->SMTPSecure = $_ENV['MAIL_SMTPSECURE'];
    $mail->Port = $_ENV['MAIL_PORT'];

    // Email vers toi
    $mail->setFrom($email, "$nomComplet");
    $mail->addAddress('douteroland30@gmail.com'); 
    $mail->Subject = "Nouveau message de contact";
    $mail->Body = "Nom: $nomComplet\nEmail: $email\nMessage:\n$message";
    $mail->send();

    // Email de confirmation
    $mail->clearAddresses();
    $mail->addAddress($email);
    $mail->Subject = "Confirmation de réception de votre message";
    $mail->Body = "Bonjour $nomComplet,\n\nNous avons bien reçu votre message et vous répondrons dès que possible.\n\nMerci de nous avoir contactés.\n\n— L'équipe Bessan Arch";
    $mail->send();

    echo "Message envoyé avec succès.";
} catch (Exception $e) {
    echo "Erreur lors de l'envoi : {$mail->ErrorInfo}";
}
?>
