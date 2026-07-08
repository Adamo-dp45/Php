<?php

namespace App\ExceptionFound;

class ExceptionFound extends \Exception {

    public function __construct(string $table, $id)
    {
        $this->message = "Aucun enregistrement ne correspond à l'$id de la table $table";
    }
}