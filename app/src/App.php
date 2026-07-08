<?php

namespace App;

use App\Application\Session\PHPSession;
use App\Auth\Auth;
use App\Helper\EnvLoader;

EnvLoader::load(ENV_PATH);

class App {

    public static $pdo;
    public static $auth;

    /**
     * Permet de faire la connexion à la base de données
     * @return \PDO
     */
    public static function getPDO(): \PDO
    {
        if(!self::$pdo) {
            self::$pdo = new \PDO('mysql:dbname=' . EnvLoader::get('DB_DATABASE') . ';host=' . EnvLoader::get('DB_HOST'), EnvLoader::get('DB_USERNAME'), EnvLoader::get('DB_PASSWORD'), [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
            ]);
        }
        return self::$pdo;
    }

    /**
     * Permet de retourner une instance unique de 'Auth'
     * @return Auth
     */
    public static function getAuth(): Auth
    {
        if(!self::$auth) {
            if(session_status() === PHP_SESSION_NONE) {
                PHPSession::start();
            }
            self::$auth = new Auth(self::getPDO(), $_SESSION); 
        }
        return self::$auth;
    }

}