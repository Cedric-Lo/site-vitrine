<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

// === CONFIG SMTP === //
$mail = new PHPMailer(true);

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $nom     = htmlspecialchars($_POST["name"]);
        $email   = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
        $message = htmlspecialchars($_POST["message"]);

        // === CONFIGURATION SMTP ===
        $mail->isSMTP();
        $mail->Host       = 'smtp.oceamail.com';      // ou smtp.orange.fr, etc.
        $mail->SMTPAuth   = true;
        $mail->Username   = 'contact@arcolib.fr';  // adresse d'envoi
        $mail->Password   = 'yQ5unZ)2@(B6'; // mot de passe ou mot de passe d'application
$mail->SMTPSecure = false; // ou '', mais false est plus clair
$mail->Port       = 25;

        // === CONFIG EMAIL ===
        $mail->setFrom($email, $nom);
        $mail->addAddress('cedric.lormel@arcolib.fr'); // destinataire

        $mail->Subject = "Nouveau message depuis MyGespro";
        $mail->Body    = "Nom: $nom\nEmail: $email\n\nMessage:\n$message";

        // === ENVOI ===
        $mail->send();

        // === LOG dans un fichier ===
        $log = "[" . date("Y-m-d H:i:s") . "] - Nom: $nom | Email: $email | Message: $message\n";
        file_put_contents(__DIR__ . '/logs/messages.log', $log, FILE_APPEND);

        echo "<p style='font-family:sans-serif; color:green; text-align:center;'>Merci ! Votre message a bien été envoyé.</p>";
    }
} catch (Exception $e) {
    echo "<p style='font-family:sans-serif; color:red; text-align:center;'>Erreur lors de l'envoi du message : {$mail->ErrorInfo}</p>";
}
?>
