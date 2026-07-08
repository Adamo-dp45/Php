<?php

    namespace App\Helper;

use PDO;

    class PreferHelper {

        public static function isFavorite(PDO $pdo, int $user_id, int $product_id): bool 
        {
            $query = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = :user_id AND product_id = :product_id");
            $query->execute(['user_id' => $user_id, 'product_id' => $product_id]);
            return $query->fetchColumn() > 0;
        }
    }