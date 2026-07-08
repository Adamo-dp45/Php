<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php if(isset($title)): ?>
            <?php echo $title; ?>
        <?php else: ?>
            Php
        <?php endif; ?>
    </title>
    <link rel="stylesheet" href="./layout/app.css">
    <script src="./layout/app.js" defer></script>
</head>
<body>

    <header>
        <nav class="navbar navbar-expand-md navbar-dark bg-dark mb-4">
            <div class="container-fluid">
            <a class="navbar-brand" href="#">Mon site</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="nav-link <?php if($_SERVER['SCRIPT_NAME'] === '/index.php'): ?>active<?php endif;?>" aria-current="page" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($_SERVER['SCRIPT_NAME'] === '/contact.php'): ?>active<?php endif;?>" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($_SERVER['SCRIPT_NAME'] === '/jeu.php'): ?>active<?php endif;?>" href="jeu.php">Jeu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($_SERVER['SCRIPT_NAME'] === '/newslater.php'): ?>active<?php endif;?>" href="newslater.php">Newslater</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($_SERVER['SCRIPT_NAME'] === '/cookie.php'): ?>active<?php endif;?>" href="cookie.php">Cookie</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($_SERVER['SCRIPT_NAME'] === '/dashbord.php'): ?>active<?php endif;?>" href="dashbord.php">Dashbord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($_SERVER['SCRIPT_NAME'] === '/guestbook.php'): ?>active<?php endif;?>" href="./guestbook.php">Livre d'or</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($_SERVER['SCRIPT_NAME'] === '/login.php'): ?>active<?php endif;?>" href="login.php">Se connecter</a>
                    </li>
                </ul>
            </div>
            </div>
        </nav>
    </header>