<?php

namespace App;

class Objet {

    public static function hydrate($objet, array $data, array $fields): void
    {
        foreach($fields as $field) {
            $method = 'set' . str_replace(' ', '', ucwords(str_replace('_', ' ', $field)));
            $objet->$method($data[$field]);
        }
    }
}