<?php

use App\Http\Api\Payment\Cart;
use App\Http\Api\Payment\StripeCheckout;

$clientSecret = '';
$webhookSecret = ''; // Un code fourni lors de la création du webhook pour vérifier que la requête vient de Stripe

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
$cart = new Cart();
$payment = new StripeCheckout($clientSecret, $webhookSecret);
$payment->handle($request);