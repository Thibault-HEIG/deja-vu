<?php
// PHPMailer is loaded by hand: the autoloader of autoLoader.php looks for
// src/PHPMailer/PHPMailer/<Class>.php, so for emails/PHPMailer/ it would fall back
// to scanning every file of src/ and load the first one with a matching name.
require_once __DIR__ . '/PHPMailer/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;

/**
 * Sends emails to one recipient: create one EmailManager per recipient.
 * The PHPMailer object keeps every address it was given, so sharing a manager
 * between two people would send each later email to both of them.
 */
class EmailManager {
    private PHPMailer $mailer;
    private string $to;
    private string $fromEmail;
    private string $fromName;

    public function __construct(string $to, string $fromEmail = '', string $fromName = 'Déjà-vu') {
        $this->mailer = new PHPMailer(true); // true: PHPMailer throws exceptions when it fails
        $this->to = $to;
        $this->fromEmail = $fromEmail ?: (string) getenv('FROM_EMAIL');
        if ($this->fromEmail === '') {
            throw new RuntimeException('FROM_EMAIL is missing in the configuration.');
        }
        $this->fromName = $fromName;
    }

    /**
     * Throws an exception when the email cannot be sent.
     */
    public function send(Email $email): void {
        $this->configureMailer();

        // Expéditeur et destinataire
        $this->mailer->setFrom($this->fromEmail, $this->fromName);
        $this->mailer->addAddress($this->to);

        // Contenu
        $this->mailer->Subject = $email->getSubject();
        $this->mailer->Body = $email->getHtmlBody();
        $this->mailer->AltBody = $email->getTextBody();

        $this->mailer->send();
    }

    private function configureMailer(): void {
        $this->mailer->isSMTP();
        $this->mailer->Timeout = 10; // Abandonne après 10 s au lieu de 300 s
        $this->mailer->Host = getenv('MAIL_HOST');
        $this->mailer->Port = filter_var(getenv('MAIL_PORT'), FILTER_VALIDATE_INT);
        $this->mailer->SMTPAuth = filter_var(getenv('MAIL_AUTHENTICATION'), FILTER_VALIDATE_BOOLEAN);
        if ($this->mailer->SMTPAuth) {
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $this->mailer->Username = getenv('MAIL_USERNAME');
            $this->mailer->Password = getenv('MAIL_PASSWORD');
        }
        $this->mailer->CharSet = 'UTF-8';
        $this->mailer->Encoding = 'base64';
        $this->mailer->isHTML(true);
    }
}
