<?php

namespace App\Http\Api\Payment;

use Psr\Http\Message\ServerRequestInterface;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Stripe\StripeClient;
use Stripe\Webhook;

class StripeCheckout {

    public function __construct(
        private readonly string $clientSecret,
        private readonly string $webhookSecret = ''
    )
    {
        Stripe::setApiKey($clientSecret);
        Stripe::setApiVersion('2025-09-30'); /*
            - Pour spécifier la version de l'api qu'on utilise ce qui évite que tous casse du jour au lendemain
        */
    }

    public function startPayment(Cart $cart)
    {
        $cartId =  $cart->getId();
        $session = Session::create([
            'line_items' => [
                array_map(fn(array $product) => [
                    'quantity' => 1,
                    'price_data' => [
                        'currency' => 'XOF', /*
                            - 'EUR' pour la france, 'XOF' !! côte d'ivoire
                        */
                        'product_data' => [
                            'name' => $product['name']
                        ],
                        'unit_amount' => $product['price'] * 100 /*
                            - Vu que 'stripe' attend des centime, on multiplie le prix par '* 100'
                                - 200 XOF = 20000 centimes
                                - 10 EUR = 1000 EUR
                        */
                    ]
                ], $cart->getProduits())
            ], /*
                - Pour donner plus d'informations à l'utilisateur sur ce qu'il est en train d'acheter
            */
            'mode' => 'payment', // Ou.. le mode 'subscription' qui permet de démarrer un abonnement
            'success_url' => 'http://localhost:8000/success', /*
                - Si tous est ok, on redirige l'utilisateur, lorsqu'on y sera redirigé on aura aucune information, donc si on n'a besoin de passer l'id de la commande qui a été par ex on devra le faire en '?account=2241'
            */
            'cancel_url' => 'http://localhost:8000', // !! l'utilisateur anuule la commande on le redirige..
            /*
                - On.. récupérer les informations de facturation et de livraison
                    - On.. peut gérer ça de notre côté en ammond du coup on aura pas besoin de ses informations
                    - Ou.. se dire c'est 'stripe' qui va recolté les informations et ensuite je contacte l'api pour savoir ce qu'il a rentré à ses étapes
            */
            'billing_address_collection' => 'required', 
            'shipping_address_collection' => [
                'allowed_countries' => ['FR', 'CI']
            ], /*
                - 'billing_address_collection' pour rentrer l'adresse de facturation
                - 'shipping_address_collection' !! l'adresse de partie livraison
                    - 'allowed_countries' les pays dans lequels on accepte la livraison
                - 'customer' peut être intrérèssant car on.. récupérer les informations en amond et créer un customer sur stripe et se dire que cet utilisateur va correspondre a un client sur stripe, nous évite de recréer un customer à chaque fois et de les retrouvés plus rapidement dans le tableau de bord
                - ''payment_method_types' => ['card']' !! d'indiquer les méthodes de paiement autorisées pour cette session, stripe supporte d'autres type 'card' carte bancaire, 'bank_transfer' virement bancaire, 'apple_pay', 'google_pay' portefeuille apple et google
            */
            'metadata' => [
                'cart_id' => $cartId
            ], /*
                - Pour sauvegarder des informations, peut.. de savoir lorsqu'on récupère la session à quel paiement ça correspond ou utilisateur
            */
            /*
                - On.. séparer les taxes du genre si quelqu'un est en belgique il faut qu'il soit facturé avec la tva belge, pour ça on cherche la partie 'taxes' dans la documentation et rajouter les taux de taxes ensuite spécifier dans quel région ça va s'appliquer

                'automatic_tax' => [ -- Si on le fait alors qu'on n'a pas spécifier de taux de taxes ça va échoué
                    'enabled' => true
                ]
            */
        ]);

        $cart->setSessionId($session->id); // On sauvegarde l'id de la session dans notre panier
        header('HTTP/1.1 303 See Other');
        header('Location: ' . $session->url);
    }

    public function handle(ServerRequestInterface $request)
    {
        /*
            - Debug pour pouvoir appeler 'webhook.php' manuellement ce qui permet d'inspecter les choses sur la page web

            if($content = file_get_contents('checkout.completed')) { 
                $event = unserialize($content);
            } else {
                -- Code signature
                    - if checkout.session.completed
                        - file_put_contents('checkout.completed', serialize($event))
            }
            dd($event);
        */
        $signature = $request->getHeaderLine('stripe-signature');
        $body = (string)$request->getBody();
        $event = Webhook::constructEvent( /*
            - Pour construire un évènement stripe
        */
            $body,
            $signature, // L'en tête pour vérifier que la signature est valide
            $this->webhookSecret
        );
        if($event->type !== 'checkout.session.completed') {
            return;
        }

        $data = $event->data['object']; // Pour récupérer les données d'informations
        $cartId = $data->metadata->cart_id; // L'id du panier depuis les metadata pour par ex marquer mon panier comme payé en base de données

        /*
            - Quand l'utilisateur clique sur payer on crée une session, on l'a sauvegarde quelque part et on met cet id de session dans les 'metadata' de stripe
            - Lorsqu'on reçoit le retour au niveau du webhook
                - On retrouve la commande dans la base de données
                - On l'a marque comme payé

            - Si on met en place un système d'abonnement on peut s'abonner à d'autres evènements
                - 'payment_intent.succeeded' tentative de paiement qui a bien réussi, si jamais on n'a un système d'abonnement on vas avoir un renouvellement qui va être fait automatiquement et on aura des nouveaux paiements qui vont arrivés et on pourra repousser la date limite du compte
                - On n'a l'évènement de rembourssement avec lequel on pourra créer dans notre système l'annulation
                - On n'a aussi l'évènement de paiement échoue
        */

        $client = new StripeClient($this->clientSecret); // Permet d'intéragir avec l'api pour récupérer des informations supplémentaires si nécessaire
        $items = $client->checkout->sessions->allLineItems($data['id']); // Permet de récupérer la liste des items
        foreach($items as $item) {
            dump($item->description);
        }
        dd($items);
    }
}