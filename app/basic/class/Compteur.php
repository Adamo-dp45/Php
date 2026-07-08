<?php

class Compteur {

    public const INCREMENT = 1;

    public function __construct(protected $fichier)
    {
    }

    public function incrementer(): void
    {
        $compteur = 1;
        if(file_exists($this->fichier)) {
            $compteur = (int)file_get_contents($this->fichier);
            $compteur += static::INCREMENT; // static et non self car on veut que quand une autre class hérite de celle là, la valeur défini dans sa constante soit utiliser
        }
        file_put_contents($this->fichier, $compteur);
    }

    public function recuperer(): int
    {
        if(!file_exists($this->fichier)) {
            return 0;
        }
        return file_get_contents($this->fichier);
    }
}

/*
    - Quand une fonction retourne 'never' : cela veut dire qu'il renvoi une 'exception' ou un 'exit'
    - Quand une fonction retourne 'self' : La valeur doit être une instance de la même class que celle dans laquelle la déclaration de type est utilisé
    - Quand une fonction retourne 'static' : La valeur doit être une instance de la même class que celle sur laquelle la méthode est appelée
*/