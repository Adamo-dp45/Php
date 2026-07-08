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
    <title><?= isset($title) ? htmlentities($title) : 'Admin' ?> | App</title>
    <link rel="stylesheet" href="../../dist/app.css?v=<?= filemtime('dist/app.css') ?>"> <!-- http://localhost:8080/admin.css -->
    <script src="../../dist/app.js?v=<?= filemtime('dist/app.js') ?>" defer></script>
</head>
<body class="d-flex flex-column vh-100">
    <nav class="navbar navbar-expand-lg navbar-light bg-primary mb-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= $r->url('admin') ?>">Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pou" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="pou">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a href="<?= $r->url('admin.posts') ?>" class="nav-link <?php if(isset($nav) && $nav == 'admin.posts'): ?>active<?php endif ?>">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $r->url('admin.categories') ?>" class="nav-link <?php if(isset($nav) && $nav == 'admin.categories'): ?>active<?php endif ?>">Categories</a>
                    </li>
                    <?php if(isset($_SESSION['USER'])): ?>
                    <li class="nav-item">
                        <a href="<?= $r->url('logout') ?>" class="nav-link">Deconnexion</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="mb-3">
        <?php require "../templates/partials/flash.php" ?>
        <div class="container">
            <?= $content ?>
        </div>
    </main>

    <footer class="footer bg-light py-4 mt-auto">
        <div class="container">
            <div id="toggle" class="toggle"></div>
            <?php if(defined('DEBUG_TIME')): ?>
                Page généré en <?= round(1000 * (microtime(true) - DEBUG_TIME)) ?> ms
            <?php endif ?>
        </div>
    </footer>
</body>
</html>