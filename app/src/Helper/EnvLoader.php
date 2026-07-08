<?php

namespace App\Helper;

class EnvLoader {

    protected static $variables = [];

    /**
     * Permet de charger les variables d'environnement depuis le fichier '.env'
     */
    public static function load(string $filePath)
    {
        if (!file_exists($filePath)) {
            throw new \Exception("Le fichier .env est introuvable : $filePath");
        }
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) { // Pour ignorer les commentaires
                continue;
            }
            [$name, $value] = array_map('trim', explode('=', $line, 2));
            $value = trim($value, '"'); // Pour retirer les guillemets
            self::$variables[$name] = $value;
            putenv("$name=$value");
        }
    }

    /**
     * Permet de récupérer la valeur d'une variable d'environnement
     * @param string $name
     * @param mixed $default
     */
    public static function get(string $name, $default = null)
    {
        return self::$variables[$name] ?? getenv($name) ?? $default;
    }

}