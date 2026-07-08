<?php

    namespace App\Helper;

    class ManifestHelper {

        public static function ManifiestAssets($manifestPath)
        {
            if (!file_exists($manifestPath)) {
                throw new \Exception("Le fichier manifest.json est introuvable.");
            }
            $manifestContent = file_get_contents($manifestPath);
            return json_decode($manifestContent, true);
        }

        /*
            function getManifestAssetsCached($manifestPath)
            {
                static $cachedAssets = null;

                if ($cachedAssets === null) {
                    $cachedAssets = getManifestAssets($manifestPath);
                }

                return $cachedAssets;
            }
        */
    }