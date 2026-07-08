<?php

require_once './functions/functions.php';

if (est_connectee()) {
    header('Location: /dashbord.php'); // 'header Location' permet de rediriger l'utilisateur
    exit();
}

$title = 'Se connecter | Php';
$erreur = null;
$password = '$2y$12$VX4r4QIzvdnFSJ7Fz18vRub1Gda2x2o726XPK8wlbeLQWkwa0RpwW';
if (!empty($_POST['pseudo']) && !empty($_POST['motdepasse'])) {
    if ($_POST['pseudo'] === 'admin' && password_verify($_POST['motdepasse'], $password)) {
        session_start();
        $_SESSION['auth'] = 1;
        header('Location: /dashbord.php');
        exit();
    } else {
        $erreur = 'Identifiant incorrect';
    }
}
?>

<?php require './layout/header.php'; ?>

<div class="container">
    <?php if ($erreur): ?>
        <div class="alert alert-danger">
            <?= $erreur ?>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-group">
            <input type="text" name="pseudo" placeholder="Entrer votre nom d'utilisateur" class="form-control mb-3">
        </div>
        <div class="form-group">
            <input type="password" name="motdepasse" placeholder="Entrer votre mot de passe" class="form-control mb-3">
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
</div>

<?php require './layout/footer.php'; ?>