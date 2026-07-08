<?php

use App\Http\Api\Payment\Cart;
use App\Http\Api\Payment\PayPalCheckout;

$title = 'PayPal JS SDK Standard Integration';
$cart = new Cart();

$client_id = '';
$client_secret = '';
?>

<div class="container">
    <h2 class="display-5">Panier</h2>
    <div class="list-group mb-3">
        <?php foreach($cart->getProduits() as $product): ?>
        <div class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <?= $product['name'] ?>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <?= $product['price'] ?> EUR
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php
        $payment = new PayPalCheckout($client_id, $client_secret, true);
        echo $payment->ui($cart);
    ?>
</div>