<?php

/*
    -- La session est une sorte de cookie top secret, l'utilisateur ne peut ni modifier ou lire les informations à l'intérieur mais ne dure que pendant la navigation de l'utilisateur
        - La fonction 'session_start()' permet de démarrer une session mais doit être au début de la page car il va modifier les en têtes qui sont envoyés au navigateur
*/
session_start();
$title = 'Acceuil | Php';

if(isset($_SESSION['user'])) {
    $_SESSION['user'] = 'Admin';
}
// unset($_SESSION['user']); -- Pour supprimer une session
?>

<?php require "./layout/header.php" ?>

<div class="container">
    <h1 class="display-6">Acceuil</h1>
    <?php if(isset($_SESSION['user'])): ?>
    <p class="lead">
        Admin connecté
    </p>
    <?php endif; ?>
</div>

<?php require "./layout/footer.php" ?>