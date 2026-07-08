<?php

use App\App;
use App\Application\Builder\Form;
use App\Security\TokenCsrf;
use App\Application\Session\Flash;
use App\Application\Session\PHPSession;
use App\Auth\Entity\User;
use App\Auth\Repository\UserRepository;
use App\Auth\Security\UserChecker;
use App\Auth\Validator\SignValidator;
use App\Helper\EnvLoader as HelperEnvLoader;
use App\Helper\Helper;
use App\Helper\MailerHelper;
use App\Infrastructure\Environment\EnvLoader;
use App\Infrastructure\Mailing\Mailer;

PHPSession::start();
UserChecker::UserConnected($r->url('home'));
HelperEnvLoader::load(ENV_PATH);

/*
    ->get('/confirmer_inscription', 'auth/confirm_sign', 'confirm_sign')
    ->match('/contactez-nous', 'auth/contact', 'contact')
    ->match('/mot_de_passe', 'auth/forget', 'forget')
    ->match('/renitialisation_du_mot_de_passe', 'auth/reset', 'reset')
    ->match('/authentification', 'auth/totp', 'totp')
    ->match('/authentificationG', 'auth/Gtotp', 'Gtotp')
    ->match('/verify', 'auth/verify', 'verify')

    // Account
    // ============
    ->match('/profil', 'profile/index', 'profile')
    ->post('/profil/avatar', 'profile/avatar', 'profile.avatar')
    ->match('/profil/modifier', 'profile/edit', 'profile.edit')
    ->get('/profil/supprimer', 'profile/delete', 'profile.delete')
    ->post('/profil/confirmer/suppression', 'profile/delete-ckeck', 'profile.delete-ckeck')
    ->get('/profil/nouveau/email', 'profile/new-mail', 'profile.new-mail')
*/

$title = "S'inscrire";
$nav = "sign";
$pdo = App::getPDO();
$auth = App::getAuth()->user();
$errors = [];

if($auth !== null) {
    header('Location: /');
    exit;
}

if(!empty($_POST)) {

    if (!TokenCsrf::validateToken($_POST['csrf'])) {
        Flash::flash('danger', 'Token CSRF invalide');
    }

    $user = new User();
    $userTable = new UserRepository($pdo);
    $v = new SignValidator($_POST, $userTable);
    $v->password = $_POST['password'];
    $v->password_repeat = $_POST['password_repeat'];
    if($v->validate()) {

        $email = htmlspecialchars(mb_strtolower(trim($_POST['email'])));
        $password = htmlspecialchars($_POST['password']);
        $password = password_hash($password, PASSWORD_ARGON2ID);
        $token = bin2hex(openssl_random_pseudo_bytes(64)); 
        $user
            ->setUsername(htmlspecialchars(trim($_POST['username'])))
            ->setEmail($email)
            ->setPassword($password)
            ->setSignToken($token);
        $userTable->create($user);
        $id = $user->getId(); # lastInsertId

        $link = HelperEnvLoader::get('URL') . $r->url('sign.check') . '?id=' . $id . '&sign_token=' . $token;
        $sujet = "Confirmation du compte";
        $messages = MailerHelper::getPage(TEMPLATES_PATH . '/mails/auth/register.php', ['link' => $link]);

        try {
            $mail = new MailerHelper();
            $mail->token($email, $sujet, $messages);
            Helper::RedirectFlash('success', 'Un email de validation a été envoyé à votre adresse. Veuillez cliquer sur le lien dans l\'email pour activer votre compte', $r->url('login'));
        } catch (Exception $e) {
            Flash::flash('danger', 'Message non envoyé: ' . $e->getMessage()); 
        }
    } else {
        $errors = $v->errors();
    }
}

$form = new Form($_POST, $errors);
?>

<main class="container m-auto w-75">
    <form action="" method="post">
        <?= TokenCSRF::getFormField() ?>
        <h1 class="text-primary text-center">S'inscrire</h1>
        <p class="lead text-center mb-4">
            Créer un nouveau compte
        </p>
        <div class="row">
            <div class="col-md-6">
                <?= $form->input('text', 'username', 'Nom d\'utilisateur', ['required' => '', 'autocomplete' => 'off']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->input('email', 'email', 'Email', ['required' => '', 'autocomplete' => 'off']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->input('password', 'password', 'Mot de passe', ['required' => '']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->input('password', 'password_repeat', 'Confirmer votre mot de passe', ['required' => '']) ?>
            </div>
        </div>
        <button type="submit" class="btn btn-lg btn-primary">S'inscrire</button>
    </form>
</main>