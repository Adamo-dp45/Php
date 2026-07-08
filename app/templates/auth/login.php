<?php

use App\App;
use App\Security\TokenCsrf;
use App\Application\Session\Flash;
use App\Application\Session\PHPSession;

PHPSession::start();

define('GOOGLE_ID', '596826342838-cinfi270njavvu9sc16d19fri99cui1k.apps.googleusercontent.com');
define('SCOPE', 'https://www.googleapis.com/auth/userinfo.profile https://www.googleapis.com/auth/userinfo.email');

/*
    if($auth->user() !== null) {
        header('Location: /');
        exit;
    }
*/

$title = "Se connecter";
$nav = "login";
$error = false;

if(!empty($_POST)) {

    if (!TokenCsrf::validateToken($_POST['csrf'])) {
        Flash::flash('danger', 'Token CSRF invalide');
        header('Location: ' . $r->url('login')); exit;
    }

    $pdo = App::getPDO();
    $auth = App::getAuth();

    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    $remeber = $_POST['remember'] ?? null;

    try {
        $user = $auth->login($username, $password, $remeber);
    } catch(Exception $e) {
        Flash::flash('danger', $e->getMessage());
        header('Location: ' . $r->url('login')); exit;
    }
    if($user) {
        header('Location: ' . $r->url('profile')); exit; 
    } else {
        password_hash($password, PASSWORD_ARGON2I);
        $error = true;
    }
}

?>

<style>
    .form-signin {
        max-width: 400px;
        padding: 1rem;
    }

    .form-signin .label {
        color: var(--text-color);
        font-size: 0.9rem;
    }

    .form-signin .form-floating:focus-within {
        z-index: 2;
    }

    .form-signin input[type="text"] {
        margin-bottom: -1px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
    }

    .form-signin input[type="password"] {
        margin-bottom: 10px;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
    }
</style>

<div class="form-signin w-100 m-auto">
    <form action="" method="post" class="js-form-disabled mb-4">
        <?= TokenCSRF::getFormField() ?>
        <h1 class="display-5 mb-3 text-primary fw-normal">Se connecter</h1>
        <div class="form-floating">
            <input type="text" name="username" class="form-control" id="floatingInput" placeholder="name@example.com" autofocus required autocomplete="off" value="<?= isset($_POST['username']) ? htmlentities($_POST['username']) : '' ?>">
            <label class="label" for="floatingInput">NOM D'UTILISATEUR OU EMAIL</label>
        </div>
        <div class="form-floating">
            <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required autocomplete="off">
            <label class="label" for="floatingPassword">MOT DE PASSE</label>
        </div>
        <?php if($error): ?>
            <alert-message type="danger" duration="5">
                Identifiant ou mot de passe incorrect &#41;&#58;
            </alert-message>
        <?php endif; ?>
        <div class="form-check text-start my-3">
            <input class="form-check-input" type="checkbox" value="remember-me" id="flexCheckDefault">
            <label class="form-check-label" for="flexCheckDefault">
                Se souvenir de moi
            </label>
        </div>
        <div class="mt-3">
            <a class="text-decoration-none text-danger" href="">Mot de passe oublié !</a>
        </div>
        <div class="mt-3">
            <p>
                <small class="text-body-secondary">Si vous n'avez pas de compte, <a href="<?= $r->url('sign') ?>" class="fw-bold">Inscrivez vous.</a></small>
            </p>
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit">Se connecter</button>
    </form>
    <div class="text-center mb-5">
        <h5 class="fs-3">Se connecter via réseau social</h5>
        <a href="https://accounts.google.com/o/oauth2/v2/auth?scope=<?= SCOPE ?>&access_type=online&response_type=code&redirect_uri=<?= urlencode('http://localhost:8000/google') ?>&client_id=<?= GOOGLE_ID ?>" class="btn btn-danger">Se connecter avec Google</a>
    </div>
</div>