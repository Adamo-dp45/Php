<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if(isset($descript)): ?>
        <meta name="description" content="<?= $descript ?? '' ?>">
    <?php endif; ?>
    <?php if(isset($keywords)): ?>
        <meta name="keywords" content="<?= $keywords ?? '' ?>">
    <?php endif; ?>
    <?php if(isset($author)): ?>
        <meta name="author" content="<?= $author ?? '' ?>">
    <?php endif; ?>
    <title><?= isset($title) ? htmlentities($title) : 'Php' ?></title>
    <link rel="icon" href="../../images/php.png" type="image/svg+xml">
    <link rel="apple-touch-icon" href="../../images/php.png"> <!-- Iphone -->
    <link rel="stylesheet" href="../../dist/app.css?v=<?= filemtime('dist/app.css') ?>" media="screen"> <!-- http://localhost:8080/app.css -->
    <script src="../../dist/app.js?v=<?= filemtime('dist/app.js') ?>" defer></script> <!-- http://localhost:8080/app.js -->

    <!--
        -- Pour le partage réseaux sociaux et aperçu
            - 'Open Graph' utilisé par facebook, linkedIn, whatsApp
            - 'Twitter Card' pour twitter
    -->
    <meta property="og:title" content="App">
    <meta property="og:description" content="Une application php">
    <meta property="og:image" content="https://"> <!-- L'image en https  -->
    <meta property="og:url" content="https://"> <!-- Le nom de domaine -->
    <meta property="og:type" content="website">
    <meta property="article:author" content="Damo">
    <meta property="article:published_time" content="2024-02-17T10:00:00+00:00">

    <meta name="twitter:card" content="summary_image">
    <meta name="twitter:title" content="App - Trouvez vos article">
    <meta name="twitter:description" content="Un service fiable pour trouver des articles">
    <meta name="twitter:image" content="https://">

    <!--
        -- Pour que google affiche des résultats enrichis lorsqu'un utilisateur recherche notre site on a 'Google Structured Data Testing Tool'
            - Types existent : BreadcrumbList, itemListElement, LocalBusiness, Product, Article..

        - Ensuite on ajoute le site à 'Google Search Console'
            - On ajoute le site dans propriété de domaine
            - !! vérifie la propriété avec un fichier html ou un enregistrement dns
            - !! soumet notre 'sitemap.xml' pour un meilleur référencement
    -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Page de connexion - Php",
            "url": "https://www.monsite.com/connexion",
            "description": "Accédez à votre compte sur Php pour gérer vos informations personnelles et vos commandes",
            "breadcrumb": {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "name": "Accueil",
                        "item": "https://www.php.com"
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "name": "Connexion",
                        "item": "https://www.php.com/connexion"
                    }
                ]
            },
            "itemListElement": [
                --
            ]
        }
    </script>
</head>
<body class="d-flex flex-column vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-3">
        <a href="/" class="navbar-brand text-light mx-3">Php</a>
        <ul class="navbar-nav">
            <li class="nav-item">
                <a href="<?= $r->url('posts') ?>" class="nav-link <?php if(isset($nav) && $nav == 'posts'): ?>active<?php endif ?>">Articles</a>
            </li>
            <li class="nav-item">
                <a href="<?= $r->url('table') ?>" class="nav-link <?php if(isset($nav) && $nav == 'table'): ?>active<?php endif ?>">Tableau</a>
            </li>
            <li class="nav-item">
                <a href="<?= $r->url('table.dynamic') ?>" class="nav-link <?php if(isset($nav) && $nav == 'table.dynamic'): ?>active<?php endif ?>">Tableau dynamique</a>
            </li>
        </ul>
        <div class="navbar-nav ms-auto mb-2 mb-lg-0">
            <?php if(isset($_SESSION['USER'])): ?>
            <div class="nav-item">
                <a href="<?= $r->url('logout') ?>" class="nav-link">Deconnexion</a>
            </div>
            <?php else: ?>
            <div class="nav-item">
                <a href="" class="nav-link <?php if(isset($nav) && $nav === "login"): ?>active<?php endif; ?>">Se connecter</a>
            </div>
            <div class="nav-item">
                <a href="" class="nav-link <?php if(isset($nav) && $nav === "sign"): ?>active<?php endif; ?>">S'inscrire</a>
            </div>
            <?php endif; ?>
        </div>
    </nav>

    <main class="mb-3">
        <?php require "../templates/partials/flash.php" ?>
        <?= $content ?>
    </main>

    <footer class="footer bg-light py-4 mt-auto">
        <div class="container">
            <?php if(defined('DEBUG_TIME')): ?>
                Page généré en <?= round(1000 * (microtime(true) - DEBUG_TIME)) ?> ms
            <?php endif ?>
        </div>
    </footer>
</body>
</html>