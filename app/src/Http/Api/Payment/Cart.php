<?php

namespace App\Http\Api\Payment;

class Cart {

    public function getId(): string
    {
        return uniqid();
    }

    public function getProduits(): array
    {
        return [
            [
                'name' => 'Peluche raton laveur',
                'price' => 1499 
            ],
            [
                'name' => 'Nourriture',
                'price' => 200
            ]
        ];
    }

    public function getTotal(): int
    {
        return array_reduce($this->getProduits(), fn(int $acc, array $product) => $acc + $product['price'], 0);
    }

    public function setSessionId(string $sessionId)
    {
        $_SESSION['cart'] = $sessionId;
    }
}