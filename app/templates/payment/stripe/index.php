<?php

use App\Http\Api\Payment\Cart;

$clientId = '';
$clientSecret = '';

$cart = new Cart();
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

    <div>
        <a href="<?= $r->url('pay') ?>" class="btn btn-primary">Payer</a>
    </div>
</div>