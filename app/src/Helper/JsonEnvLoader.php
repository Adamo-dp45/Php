<?php

namespace App\Helper;

class JsonEnvLoader {

    private static $config = [];

    public static function load(string $filePath)
    {
        if (!file_exists($filePath)) {
            throw new \Exception("Le fichier json est introuvable : $filePath");
        }
        self::$config = json_decode(file_get_contents($filePath), true);
    }

    public static function get(string $key, $default = null)
    {
        return self::$config[$key] ?? $default;
    }

}

/*
    JsonEnvLoader::load(__DIR__ . '/config.json');
    echo JsonEnvLoader::get('APP_NAME');
*/