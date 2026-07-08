<?php

use App\Helper\URLHelper;
use App\Http\Router;

require dirname(__DIR__) . "/vendor/autoload.php";

// error_reporting(0); -- Si on n'est en production permet de ne pas affiché les erreurs

// -- Debug
$whoops = new \Whoops\Run;
$whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();

define('DEBUG_TIME', microtime(true));

define('TEMPLATES_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'templates');
define('ENV_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');
define('UPLOAD_PATH', __DIR__ . DIRECTORY_SEPARATOR . 'uploads');
define('CACHE_DIR', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'var/cache');
define('PDF', __DIR__ . DIRECTORY_SEPARATOR . 'pdf');

date_default_timezone_set('Africa/Abidjan');

URLHelper::revomeParam('p');

$r = new Router(TEMPLATES_PATH);
$r
    ->get('/', 'home/index', 'home')
    ->get('/downloads', 'home/downloads', 'downloads')

    // -- Auth -- //
    ->match('/connexion', 'auth/login', 'login')
    ->match('/inscription', 'auth/sign', 'sign')
    ->get('/deconnexion', 'auth/logout', 'logout')

    // -- Blog -- //
    ->get('/posts', 'post/index', 'posts')
    ->get('/blog/category/[*:slug]-[i:id]', 'category/show', 'category') // On a mis pour la category en premier car si on fais fais l'inverse il vas aller sur l'url d'un autre article
    ->get('/blog/[*:slug]-[i:id]', 'post/show', 'post')

    // -- Admin -- //
    ->get('/admin' , 'admin/index', 'admin')
    // - Gestion des articles
    ->get('/admin/posts', 'admin/posts/index', 'admin.posts')
    ->match('/admin/post/[i:id]', 'admin/posts/edit', 'admin.posts.edit')
    ->match('/admin/post/new', 'admin/posts/new', 'admin.posts.new')
    ->post('/admin/post/delete/[i:id]', 'admin/posts/delete', 'admin.posts.delete')
    // - Gestion des categories
    ->get('/admin/categories', 'admin/category/index', 'admin.categories')
    ->match('/admin/category/[i:id]', 'admin/category/edit', 'admin.categories.edit')
    ->match('/admin/category/new', 'admin/category/new', 'admin.categories.new')
    ->post('/admin/category/delete/[i:id]', 'admin/category/delete', 'admin.categories.delete')

    ->get('/tableau', 'tableau/tableau', 'table')
    ->get('/tableau_dynamique', 'tableau/dynamic', 'table.dynamic')

    // -- Api -- //
    ->get('/google', 'api/google', 'google')
    ->get('/openweather', 'api/openweather', 'open')
    ->match('/chatgpt', 'api/chatgpt', 'chatgpt')
    ->get('/youtube', 'api/youtube', 'youtube')
    ->get('/oauth', 'api/oauth', 'oauth')
    ->get('/gotenberg', 'api/gotenberg', 'gotenberg')
    // - Paypal
    ->match('/paypal', 'payment/paypal/index', 'paypal')
    ->match('/webhook', 'payment/paypal/webhook', 'webhook')
    // - Stripe
    ->match('/stripe', 'payment/stripe/index', 'stripe')
    ->match('/payer', 'payment/stripe/pay', 'pay')
    ->match('/success', 'payment/stripe/success', 'success')
    ->match('/cancel', 'payment/stripe/cancel', 'cancel')

    // -- Javascript -- //
    ->match('/select', 'js/select/index', 'select')
    ->match('/list', 'js/select/list', 'list')
    ->get('/flip', 'js/flip/index', 'flip')
    ->get('/ajax', 'js/flip/ajax', 'ajax')

    ->run();