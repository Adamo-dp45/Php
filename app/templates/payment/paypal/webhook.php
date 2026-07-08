<?php

use App\Http\Api\Payment\Cart;
use App\Http\Api\Payment\PayPalCheckout;

$client_id = '';
$client_secret = '';

$cart = new Cart();
// -- Un code de base qui me permet de créer une request de type psr
$psr17Factory = new \Nyholm\Psr7\Factory\Psr17Factory();
$creator = new \Nyholm\Psr7Server\ServerRequestCreator(
    $psr17Factory, // 'ServerRequestFactory'
    $psr17Factory, // 'UriFactory'
    $psr17Factory, // 'UploadedFileFactory'
    $psr17Factory  // 'StreamFactory'
);
$request = $creator->fromGlobals();
// --
$payment = new PayPalCheckout($client_id, $client_secret, true);
$payment->handle($request, $cart);