<?php

    namespace App\Helper;

    class CryptHelper {

        /**
         * Permet de crypter une chaîne de caractère
         * @param mixed $data
         * @param mixed $key
         * @return string
        */
        public function encrypt($data, $key): string
        {
            $iv = openssl_random_pseudo_bytes(16); ## Génère un vecteur d'initialisation
            $encryptedData = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
            return base64_encode($encryptedData . '::' . $iv);
        }

        /**
         * Permet de decrypter une chaîne de caractère crypter
         * @param mixed $data
         * @param mixed $key
         * @return bool|string
        */
        public function decrypt($data, $key) 
        {
            list($encryptedData, $iv) = explode('::', base64_decode($data), 2);
            return openssl_decrypt($encryptedData, 'AES-256-CBC', $key, 0, $iv);
        }

    }

    /*
        $key = 'votre_clé_secrète';
        $originalData = 'Message sensible à protéger';
        $encryptedData = encrypt($originalData, $key);
        echo "Données cryptées : $encryptedData<br>";

        $decryptedData = decrypt($encryptedData, $key);
        echo "Données décryptées : $decryptedData";
    */