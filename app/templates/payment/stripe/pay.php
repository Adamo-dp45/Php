<?php

use App\Http\Api\Payment\Cart;
use App\Http\Api\Payment\StripeCheckout;

$clientSecret = '';
$cart = new Cart();
$payment = new StripeCheckout($clientSecret);
$payment->startPayment($cart);