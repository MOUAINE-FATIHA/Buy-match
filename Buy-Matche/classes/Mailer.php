<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/../vendor/autoload.php';

class Mailer {
    private PHPMailer $mail;
    public function __construct() {
        $this->mail = new PHPMailer(true);
        try {
            $this->mail->isSMTP();
            $this->mail->Host ='sandbox.smtp.mailtrap.io' ;
            $this->mail->SMTPAuth= true;
            $this->mail->Username='28bcbbfb934ad8';       
            $this->mail->Password= '15c2f1a42b41eb' ;       
            $this->mail->Port = 2525;
            $this->mail->SMTPSecure= PHPMailer::ENCRYPTION_STARTTLS ;
            $this->mail->setFrom('no-reply@buymatch.com','BuyMatch') ;
        } catch (Exception $e) {
            die("Mailer Error:{$e->getMessage()}");
        }
    }

    public function sendTicket(string $toEmail, string $toName, string $pdfPath) {
        try {
            $this->mail->addAddress($toEmail, $toName);
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Votre billet pour le match';
            $this->mail->Body    = "Bonjour $toName,<br><br>Merci pour votre achat ! Veuillez trouver votre billet ci-joint.<br><br>— BuyMatch";

            $this->mail->addAttachment($pdfPath);

            $this->mail->send();
        } catch (Exception $e) {
            throw new Exception("Erreur envoi email: {$this->mail->ErrorInfo}");
        }
    }
}