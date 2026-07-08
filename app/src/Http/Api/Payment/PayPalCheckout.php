<?php

namespace App\Http\Api\Payment;

use PayPalCheckoutSdk\Payments\AuthorizationsCaptureRequest;
use Psr\Http\Message\ServerRequestInterface;

class PayPalCheckout {

    public function __construct(
        private readonly string $clientId,
        private readonly string $clientSecret,
        private readonly bool $sandbox = true
    )
    {
    }

    /**
     * Permet de générer l'interface utilisateur paypal
     * @return void
     */
    public function ui (Cart $cart): string
    {
        $client_id = 'AavPI_B62c2AxAiZALn1XeJe6O69i9kuODNKHPf1pN374kvzjoIeqdjkx7CSX4CJ9yfdYkTW7aRMWD-e';
        $client_secret = 'EK234al2HuHInk0WLs70lydV4XRK_gynpHnJwh8Fo7cRxDGUupB2BOEItXpK1N34i24mu-COmnAEdm8X';

        $order = json_encode([
            'purchase_units' => [
                [
                    'description' => 'Panier php',
                    'items' => array_map(function ($product) {
                        return [
                            'name' => $product['name'],
                            'quantity' => 1,
                            'unit_amount' => [
                                'value' => number_format($product['price'] / 100, 2, '.', ""), // Parceque mes sommes sont en centimes d'euros
                                'currency_code' => 'EUR',
                            ]
                        ];
                    }, $cart->getProduits()),
                    'amount' => [ // Le montant total de la commande
                        'currency_code' => 'EUR', // Ou - XOF
                        'value' => number_format($cart->getTotal() / 100, 2, '.', ""), // Le total du panier en centimes
                        'breakdown' => [ // Quand on utilise le 'items' on doit détailé les montants ici
                            'item_total' => [
                                'currency_code' => 'EUR',
                                'value' => number_format($cart->getTotal() / 100, 2, '.', "")
                            ]
                        ]
                    ]
                ]
            ]
        ]);
        return <<<HTML
            <script src="https://www.paypal.com/sdk/js?client-id={$client_id}&currency=EUR&intent=authorize"></script> <!--
                Si on utilise le 'intent=authorize' on change le code du 'onApprove'
            -->
            <div id="paypal-button-container"></div>
            <script>
                paypal.Buttons({
                    createOrder: (data, actions) => { // Permet de dire c'est un bouton qui va créer une commande
                        return actions.order.create({$order});
                    },
                    onApprove: async (data, actions) => {
                        const authorization = await actions.order.authorize() // '.authorize()' lorsque l'autorisation à été accepté au lieu du '.capture()'
                        const authorizationId = authorization.purchase_units[0].payments.authorizations[0].id
                        await fetch('/webhook', {
                            method: 'post',
                            headers: {
                                'content-type': 'application/json'
                            },
                            body: JSON.stringify({authorizationId})
                        })
                        alert('Votre paiement a bien été enregistré')
                    },
                    /*
                        onCancel: function (data) { -- Si on veut personnaliser l'annulation
                            alert('Paiement annulé.');
                        },
                        onError: function (err) { -- Si on veut personnaliser l'erreur
                            alert('Erreur lors du paiement.');
                        }
                    */
                }).render('#paypal-button-container');
            </script>
HTML;
    }

    public function handle(ServerRequestInterface $request, Cart $cart): void
    {
        if ($this->sandbox) {
            $environment = new \PayPalCheckoutSdk\Core\SandboxEnvironment($this->clientId, $this->clientSecret);
        } else {
            $environment = new \PayPalCheckoutSdk\Core\ProductionEnvironment($this->clientId, $this->clientSecret);
        }
        $client = new \PayPalCheckoutSdk\Core\PayPalHttpClient($environment);
        $authorizationId = $request->getParsedBody()['authorizationId'];
        $request = new \PayPalCheckoutSdk\Payments\AuthorizationsGetRequest($authorizationId);
        $authorizationResponse = $client->execute($request);
        $amount = (int)round(floatval($authorizationResponse->result->amount->value) * 100);
        if ($authorizationResponse->result->amount->value !== number_format($cart->getTotal() / 100, 2, '.', "")) {
            throw new PaymentAmountMissmatchException($amount, $cart->getTotal());
        }

        // - On peut récupérer l'order créé par le bouton
        $orderId = $authorizationResponse->result->supplementary_data->related_ids->order_id;
        // $request = new OrdersGetRequest($orderId);
        // $orderResponse = $client->execute($request);

        /* - Ici on pourrait 
            - Vérifier si le stock est disponible
            - Verrouiller le produit (retirer du stock pour éviter une commande en parallèle entre temps)
            - Sauvegarder les informations de l'utilisateur
        */

        // - On capture l'autorisation
        $request = new AuthorizationsCaptureRequest($authorizationId);
        $response = $client->execute($request);
        if ($response->result->status !== 'COMPLETED') {
            throw new \Exception();
        }
    }

}