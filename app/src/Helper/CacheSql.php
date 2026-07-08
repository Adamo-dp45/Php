<?php

    namespace App\Helper;

    class CacheSql {

        private $cacheDir;

        public function __construct(string $cacheDir = CACHE_DIR)
        {
            $this->cacheDir = $cacheDir;
            if (!is_dir($this->cacheDir)) {
                mkdir($this->cacheDir, 0777, true);
            }
        }

        public function set($key, $data, $ttl = 3600)
        {
            $filePath = $this->getCacheFilePath($key);
            $cacheData = [
                'data' => $data,
                'expiry' => time() + $ttl
            ];
            file_put_contents($filePath, serialize($cacheData));
        }

        public function get($key)
        {
            $filePath = $this->getCacheFilePath($key);
            if (!file_exists($filePath)) {
                return null;
            }

            $cacheData = unserialize(file_get_contents($filePath));
            if (time() > $cacheData['expiry']) {
                unlink($filePath);
                return null;
            }
            return $cacheData['data'];
        }

        public function delete($key)
        {
            $filePath = $this->getCacheFilePath($key);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        public function clear()
        {
            $files = glob($this->cacheDir . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }

        /**
         * Génére le chemin du fichier cache à partir de la clé, en utilisant un hash MD5 pour éviter les problèmes de noms de fichiers conflictuels
         * @param mixed $key
         * @return string
         */
        private function getCacheFilePath($key)
        {
            return $this->cacheDir . '/' . md5($key) . '.cache';
        }

    }


    /*
        $cache = new Cache();
        $cacheKey = 'homepage_section';
        $cachedContent = $cache->get($cacheKey);

        if (!$cachedContent) {
            // Supposons que ce contenu soit coûteux à générer
            $cachedContent = '<h1>Contenu généré dynamiquement</h1>';
            $cache->set($cacheKey, $cachedContent, 3600); // Cache pendant 1 heure
        }
        echo $cachedContent;

        $cache->set('user_profile_123', ['name' => 'John Doe', 'age' => 30], 3600);
        $userProfile = $cache->get('user_profile_123');
        if ($userProfile) {
            echo 'Profil récupéré depuis le cache: ' . print_r($userProfile, true);
        } else {
            echo 'Le cache a expiré ou les données ne sont pas encore mises en cache.';
        }

        // Supprimer un cache spécifique
        $cache->delete('user_profile_123');

        // Vider tout le cache
        $cache->clear();

        - **Compression des Données** : Vous pouvez compresser les données avant de les stocker pour économiser de l'espace disque, surtout si vous stockez de grandes quantités de données.

        Exemple : `gzcompress($data)` avant de `file_put_contents` et `gzuncompress($data)` lors de la lecture avec `file_get_contents`.
    */