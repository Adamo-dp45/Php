<?php

class Message {

    const LIMIT_NAME = 3;
    const LIMIT_MESSAGE = 10;
    private $name;
    private $message;
    private $date;

    public static function fromJSON(string $json): Message|null
    {
        $data = json_decode($json, true);
        if(!empty($data)) {
            return new self($data['name'], $data['message'], new DateTime("@" . $data['date']));
        }
        return null;
    }

    public function __construct(string $name, string $message, ?DateTime $date = null)
    {
        $this->name = $name;
        $this->message = $message;
        $this->date = $date ?: new DateTime;
    }

    public function isValid(): bool
    {
        return empty($this->getError()) ;
    } // Notre formulaire est valide que si on 'a pas d'erreur de validation

    public function  getError(): array
    {
        $errors = [];
        if(strlen($this->name) < self::LIMIT_NAME) {
            $errors['name'] = 'Votre pseudo est trop court';
        }
        if(strlen($this->message) < self::LIMIT_MESSAGE) {
            $errors['message'] = 'Votre message est trop court';
        }
        return $errors;
    }

    public function toHTML(): string 
    {
        $name = htmlentities($this->name);
        $this->date->setTimezone(new DateTimeZone('Europe/Paris'));
        $date = $this->date->format('d/m/Y à H:i');
        $message = nl2br(htmlentities($this->message));
        return <<<HTML
        <p>
            <strong>{$name}</strong> <em>le {$date}</em><br>
            {$message}
        </p>
HTML;
    }

    public function toJson(): string
    {
        return json_encode([
            'name' =>  $this->name,
            'message' => $this->message,
            'date' => $this->date->getTimestamp()
        ]);
    }
}