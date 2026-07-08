<?php

use App\App;
use App\Application\Session\Flash;
use App\Application\Session\PHPSession;
use GuzzleHttp\Client;

session_start();

define('GOOGLE_ID', '');
define('GOOGLE_SECRET', '');

$client = new Client( [
    'timeout'  => 8.0,
    'verify' => '../templates/api/cacert.pem' // Certificat curl ou le faire dans php.ini
]);

try {
    $response = $client->request('GET', 'https://accounts.google.com/.well-known/openid-configuration'); // Ce document nous permet d'avoir les différents endpoints
    $discoveryJSON = json_decode((string)$response->getBody()); // On le converti en objet
    $tokenEndpoint = $discoveryJSON->token_endpoint; // Url pour avoir le token
    $userinfoEndpoint = $discoveryJSON->userinfo_endpoint;
    $response = $client->request('POST', $tokenEndpoint, [
        'form_params' => [
            'code' => $_GET['code'],
            'client_id' => GOOGLE_ID,
            'client_secret' => GOOGLE_SECRET,
            'redirect_uri' => 'http://localhost:8000/google',
            'grant_type' => 'authorization_code'
        ]
    ]);
    $accessToken = json_decode($response->getBody())->access_token; // On extrait l'access_token
    $response = $client->request('GET', $userinfoEndpoint, [ // On appel les infos de l'utlisateur
        'headers' => [
            'Authorization' => 'Bearer ' . $accessToken
        ]
    ]);
    $response = json_decode($response->getBody());

    if ($response->email_verified === true) {

        $pdo = App::getPDO();
        $check = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $check->execute(array($response->email));
        $data = $check->fetch();
        $row = $check->rowCount();

        if($row == 0) {

            $password = password_hash('azeazeazeaze', PASSWORD_ARGON2ID);
            $item = $pdo->prepare('INSERT INTO users(pseudo, email, password) VALUES(:pseudo, :email, :password)');
            $item->execute([
                'pseudo' => $response->name,
                'email' => $response->email,
                'password' => $password,
            ]);

            // Flash::flash('success',  "Vous êtes bien connecter");
            $_SESSION['USER'] = $pdo->lastInsertId();

            $users = $pdo->prepare('UPDATE users SET sign_at = NOW() WHERE id = ?');
            $users->execute([$pdo->lastInsertId()]);
            header('Location: ' . $r->url('home')); exit;

        } else {
            $udapte = $pdo->prepare('UPDATE users SET sign_token = null, sign_at = NOW() WHERE id = ?');
            $udapte->execute([$data['id']]);

            // Flash::flash('success',  "Vous êtes bien connecter");
            $_SESSION['USER'] = $data['id'];
            header('Location: ' . $r->url('home')); exit;
        }
    }
} catch (Exception) {
    // Flash::flash('danger', "La connexion a votre compte gmail a échoué, verifié votre connexion");
    header('Location: ' . $r->url('home')); exit;
}