<?php

    namespace App\Helper;

use App\Application\Session\Flash;

    class Helper {

        /**
         * Redirige avec un message flash
         * @param string $message
         * @param string $path
         * @return never
        */
        public static function redirectFlash(string $type, string $message, string $path)
        {
            Flash::flash($type, $message);
            header('Location: ' . $path); exit;
        }

        /**
         * Redirige avec plusieurs messages flash
         * @param string $message
         * @param string $path
         * @return never
        */
        public static function redirectGflash(string $message, string $path)
        {
            Flash::gflash($message);
            header('Location: ' . $path); exit;
        }

        public static function generateMatricule(int $user_id): string 
        {
            $timestamp = time();
            return strtoupper("APP-{$user_id}-" . dechex($timestamp));
        }

        /**
         * Permet de regénérer un code d'invitation unique
         * @param \PDO $pdo
         * @param mixed $longueur
         * @return string
        */
        public static function generateInvitationCode(\PDO $pdo, $longueur = 16): string
        {
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            $charactersLength = strlen($characters);

            do {
                ## Générer un code aléatoire de la longueur spécifiée
                $code = '';
                for ($i = 0; $i < $longueur; $i++) {
                    $code .= $characters[random_int(0, $charactersLength - 1)];
                }
                ## Vérifier si le code existe déjà dans la base
                $stmt = $pdo->prepare("SELECT id FROM post WHERE invitation_code = ?");
                $stmt->execute([$code]);
            } while ($stmt->rowCount() > 0); ## Répéter si le code existe déjà
            return $code;
        }

        /**
         * Génère les chemins corrects pour les fichiers statiques (CSS, JS, images, etc.) en tenant compte du mode d'exécution de l'application
         * Use : asset('assets/css/style.css') : http://localhost/monsite/assets/css/style.css
         * @param string $path
         * @return string
        */
        public function asset(string $path): string
        {
            // Détection de l'environnement (dev/prod)
            $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443;
            $scheme = $isSecure ? 'https' : 'http';

            // Définition du chemin de base
            $baseUrl = $scheme . '://' . $_SERVER['HTTP_HOST'];

            // Détection du sous-répertoire si l'application n'est pas à la racine
            $scriptName = dirname($_SERVER['SCRIPT_NAME']);
            if ($scriptName !== '/') {
                $baseUrl .= $scriptName;
            }
            // Génération du chemin absolu
            return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
        }

    }