<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);
try {
    // Configuration SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.oceamail.com';      // ou smtp.orange.fr, etc.
        $mail->SMTPAuth   = true;
        $mail->Username   = 'contact@arcolib.fr';  // adresse d'envoi
        $mail->Password   = 'yQ5unZ)2@(B6'; // mot de passe ou mot de passe d'application
        $mail->SMTPSecure = false; // ou '', mais false est plus clair
        $mail->Port       = 25;

    // Destinataire
    $mail->setFrom('noreply@mygespro.com', 'MYGESPRO');
    $mail->addAddress('contact@mygespro.com');
    
    // Contenu
    $mail->isHTML(false);
    $mail->Subject = 'Nouveau message de ' . $_POST['name'];
    $mail->Body    = "Nom: {$_POST['name']}\nEmail: {$_POST['email']}\n\nMessage:\n{$_POST['message']}";
    
    $mail->send();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $mail->ErrorInfo]);
}
?>