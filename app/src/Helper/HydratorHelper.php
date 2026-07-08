<?php

    namespace App\Helper;

    class HydratorHelper {

        /**
         * Remplit un objet à partir d'un tableau associatif.
         * @param object $object L'objet à remplir
         * @param array $data Tableau associatif (clé => valeur)
         * @param string|null $prefix Préfixe à ignorer (ex: 'category_')
        */
        public static function hydrateObject(object $object, array $data, ?string $prefix = null): void
        {
            foreach($data as $key => $value) {

                # Si un préfixe est défini, on le retire de la clé
                if ($prefix && str_starts_with($key, $prefix)) {
                    $key = substr($key, strlen($prefix));
                }

                $method = 'set' . str_replace(' ', '', ucwords(str_replace('_', ' ', $key)));

                if(method_exists($object, $method)) {
                    $object->$method($value);
                }
            }
        }

    }