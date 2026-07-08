<?php

// -- La page permet juste d'affiché une confirmation côté utilisateur et peut lire la session mais la vraie confirmation côté serveur sera faite par le webhook

use Stripe\Stripe;

$clientSecret = '';

Stripe::setApiKey($clientSecret);
$sessionId = $_GET['session_id'] ?? null;
$session = null;
if ($sessionId) {
    try {
        $session = \Stripe\Checkout\Session::retrieve($sessionId);
        if ($session->payment_status === 'paid') {
            // -
        } else {
            throw new Exception();
        }
    } catch (Exception $e) {
        // -
    }
}

/*
    - $session->id -- L'id de la session
    - $session->amount_total -- Le montant total en centime
    - $session->metadata->cart_id -- Le cart_id passé en metadata
    - ..
*/
?>

<div class="container">
    <h1>Paiement réussi</h1>
    <p>
        Votre commande a été prise en compte et elle va être envoyée dans les plus bref délai
    </p>
</div>