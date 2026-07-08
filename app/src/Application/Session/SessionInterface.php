<?php

namespace App\Application\Session;

interface SessionInterface {

    /**
     * Permer de sauvegarder une donnée dans la session
     * @param string $key
     * @param mixed $value
     */
    public function set(string $key, $value): void;

    /**
     * Permet de récupérer une donnée de la session
     * @param string $key
     * @return mixed
     */
    public function get(string $key);

    /**
     * Permet de vérifier si une donnée existe dans la session
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool;

    /**
     * Permet de supprimer une donnée de la session
     * @param string $key
     */
    public function remove(string $key): void;

}