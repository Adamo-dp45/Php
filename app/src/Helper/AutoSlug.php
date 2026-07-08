<?php

    namespace App\Helper;

    class AutoSlug {
    
        /**
         * Génère un slug à partir du titre de l'article
         * @param string $string
         * @return string
        */
        public static function generateSlug(string $string) 
        {
            // Convertir la chaîne en minuscules
            $slug = strtolower($string);
            // Remplacer les caractères spéciaux
            $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
            // Supprimer les tirets en trop
            $slug = trim($slug, '-');
            return $slug;
        }

    }