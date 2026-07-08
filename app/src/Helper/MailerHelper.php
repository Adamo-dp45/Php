<?php

namespace App\Helper;

use PHPMailer\PHPMailer\PHPMailer;

class MailerHelper {

    private $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true); // 'true' pour activer les exceptions
    }

    /**
     * Permet d'envoyer un email
     * @param string $sujet
     * @param string $messages
     * @param string $from
     * @param string $to
     * @return void
     */
    public static function email(string $sujet, string $messages, string $from, string $to)
    {
        self::$mailer->isSMTP();
        // self::$mailer->isSendmail(); - Pour utiliser sendmail
        self::$mailer->Host = 'localhost'; // Le host du serveur smtp, 'smtp.gmail.com' pour gmail
        self::$mailer->Port = 1025; // Le port tcp '587' si on définie 'SMTPSecure' à 'PHPMailer::ENCRYPTION_STARTTLS'
        self::$mailer->SMTPAuth = false; // Pour activer l'authentification du smtp
        self::$mailer->SMTPSecure = false; // Pour activer le crytage tls on met 'PHPMailer::ENCRYPTION_STARTTLS'
        // self::$mailer->Username = bakayokoadama507@gmail.com; -- Le nom d'utilisateur smtp
        // self::$mailer->Password = 'humnoaixdpfjymlt'; -- Le mot de passe smtp

        self::$mailer->CharSet = "UFT-8";
        self::$mailer->setFrom($from); // Lui qui envoie le message
        self::$mailer->addAddress($to); // Lui qui reçoit le message
        // self::$mailer->addReplyTo($from); -- Lui à qui on repond
        // self::$mailer->addAddress('joe@example.net', 'Joe User'); -- Pour envoyer à d'autre personnes

        self::$mailer->isHTML(true); // Pour activer le html
        self::$mailer->Subject = $sujet;
        self::$mailer->Body = $messages;
        self::$mailer->AltBody = $messages;
        self::$mailer->send();
    }

    /**
     * Permet de lire un fichier et le retourne en chaîne de caractère
     * @param mixed $url
     * @param array $data
     * @return bool|string
     */
    public static function getPage($url, array $data = []) 
    {
        extract($data);
        ob_start();
        require $url;
        $content = ob_get_contents();
        ob_end_clean();
        return $content;
    }

}