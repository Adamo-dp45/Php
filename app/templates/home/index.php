<?php

use App\Attribute\HelloController;
use App\Attribute\Route;

/*
    - header("Content-Type: text/html; charset=UTF-8"); -- Permet de définir le type de contenu
    - header("Cache-Control: no-store, no-cache, must-revalidate"); -- Permet de désactiver la mise en cache
    - header("Expires: Thu, 19 Nov 1981 08:52:00 GMT"); -- Pour la date d'expiration passée
    - header("Pragma: no-cache"); -- Pour la compatibilité avec les navigateurs plus anciens
    -- header("X-Robots-Tag: noindex, nofollow", true) -- Pour empêcher les robots d’indexation d’indexer cette page, ce qui est recommandé pour les pages d’erreur 404 afin de ne pas les afficher dans les résultats de recherche
*/

$title = "Accueil | Php";

// -- Annotation de class -- //
$class = new ReflectionClass(HelloController::class);
$routeAttributes = $class->getAttributes(Route::class);
$prefix = '';
if(!empty($routeAttributes)) {
    $prefix = $routeAttributes[0]->newInstance()->getPath();
}

$reflection = new ReflectionClass(HelloController::class);
foreach($reflection->getMethods() as $method) {
    // dump($method->getAttributes()); -- On aura les attributs liées à notre méthode
    // dump($method->getAttributes(Route::class, ReflectionAttribute::IS_INSTANCEOF)); -- ReflectionAttribute::IS_INSTANCEOF - toutes les class qui ont hérité de Route pourront être capturé
    $routeAttributes = $method->getAttributes(Route::class);
    if(empty($routeAttributes)) {
        continue;
    }
    foreach($routeAttributes as $routeAttribute) {
        $route = $routeAttribute->newInstance(); // Permet d'avoir l'annotation sous forme d'objet
        dump($prefix . $route->getPath());
        dump($route->getMethod());
    }

    // Pour avoir les paramètre de ma méthode
    $params = [];
    foreach($method->getParameters() as $param) {
        $params[] = match($param->getName()) {
            'request' => 'Request',
            'name' => 'Adama', // --
            default => $param->getName() ?? null // En temps normal $args[$param->getName()] ?? null
        };
    }
    dump($params);
}

/*
    PHPSession::start();
    $pdo = App::getPDO();
    Auth::cookie($pdo);
    $user = App::getAuth()->user();

    $config = parse_ini_file(dirname(dirname(__DIR__)) . '/.env.ini', true);
    echo $config['APP']['APP_NAME'];
    echo $config['DATABASE']['DB_HOST'];
*/
?>

<style>
    .anime {
        animation: anime 4s infinite;
    }
    @keyframes anime {
        from { transform: scale(0.9); }
        50% { transform: scale(1); }
        to { transform: scale(0.9); }
    }
</style>

<div class="container">
    <p class="display-6 anime">Api</p>
    <ul>
        <li class="lead">
            <a href="<?= $r->url('open') ?>">OpenWeather</a>
        </li>
        <li class="lead">
            <a href="<?= $r->url('chatgpt') ?>">Chatgpt</a>
        </li>
        <li class="lead">
            <a href="<?= $r->url('paypal') ?>">PayPal</a>
        </li>
        <li class="lead">
            <a href="<?= $r->url('stripe') ?>">Stripe</a>
        </li>
        <li class="lead">
            <a href="<?= $r->url('youtube') ?>">Youtube</a>
        </li>
        <li class="lead">
            <a href="<?= $r->url('gotenberg') ?>">Gotenberg</a>
        </li>
    </ul>

    <p class="display-6 anime">Js</p>
    <ul>
        <li class="lead">
            <a href="<?= $r->url('select') ?>">Select</a>
        </li>
        <li class="lead">
            <a href="<?= $r->url('flip') ?>">Animation flip</a>
        </li>
    </ul>

    <p class="display-6 anime">Php</p>
    <ul>
        <li class="lead">
            <a href="<?= $r->url('downloads') ?>">Downloads</a>
        </li>
    </ul>
</div>