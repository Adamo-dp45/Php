<?php

use App\App;
use App\Application\Session\PHPSession;
use App\Helper\FilterHelper;
use App\Helper\URLHelper;
use App\Post\Post;

PHPSession::start();

$pdo = App::getPDO();
$nav = "table";
$perPage = 12;
$range = 2;

$query = "SELECT * FROM post";
$queryCount = "SELECT COUNT(id) as count FROM post";
$sortable = ['id', 'name', 'slug', 'created_at'];

// Recherche par Nom 
$param = [];
if(!empty($_GET['q'])) {
    $query .= " WHERE name LIKE :nom";
    $queryCount .= " WHERE name LIKE :nom";
    $param['nom'] = '%' . $_GET['q'] . '%';
}

// Orgainisation
if(!empty($_GET['sort']) && in_array($_GET['sort'], $sortable)) {
    $direction = $_GET['dir'] ?? 'asc';
    if(!in_array($direction, ['asc', 'desc'])) {
        $direction = 'asc';
    }
    $query .= " ORDER BY " . $_GET['sort'] . " $direction";
} 

// Paginnation  
$page = (int)($_GET['p'] ?? 1); 
$offset = ($page-1) * $perPage;

$query .= " LIMIT $perPage OFFSET $offset";

$item = $pdo->prepare($query);
$item->execute($param);
$posts = $item->fetchAll(PDO::FETCH_CLASS, Post::class);

$item = $pdo->prepare($queryCount);
$item->execute($param);
$count = (int)$item->fetch()['count'];

$pages = ceil($count / $perPage);
?>

<form action="" method="get">
    <div class="form-group">
        <input type="text" class="form-control" name="q" placeholder="Rechercher par nom .." value="<?php if(isset($_GET['q'])): ?><?= $_GET['q'] ?><?php endif; ?>"> 
    </div>
    <button class="btn btn-primary mt-2 mb-3">Rechercher</button>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th><?= FilterHelper::sort('id', 'ID', $_GET) ?></th>
            <th><?= FilterHelper::sort('name', 'Nom', $_GET) ?></th>
            <th><?= FilterHelper::sort('slug', 'Slug', $_GET) ?></th>
            <th><?= FilterHelper::sort('created_at', 'Date de création', $_GET) ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($posts as $post): ?>
        <tr>
            <td>#<?= $post->getID() ?></td>
            <td><?= $post->getName() ?></td>
            <td><?= $post->getSlug() ?></td>
            <td><?= $post->getCreatedAt()->format('d/m/Y H:i:s') ?></td>
        </tr>
        <?php endforeach; ?> 
    </tbody>
</table>

<div>
<?php if($pages > 1 && $page > 1): ?>
    <a href="?<?= URLHelper::withParam($_GET, 'p', $page - 1) ?>" class="btn btn-primary">Page precedente</a>
<?php endif; ?> 

<?php if($pages <= 1): ?>
    <?php // Pas de pagination si une seule page ?>
<?php elseif($pages <= 7): ?>

    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php if($i == $page): ?>
            <a class='btn btn-light active'><?= $i ?></a> 
        <?php else: ?>
            <a class='btn btn-primary' href="?<?= URLhelper::withParam($_GET, 'p', $i) ?>"><?= $i ?></a>
        <?php endif ?>
    <?php endfor; ?>
<?php else: ?>

    <?php if($page > 1 + $range): // Si plus de 7 pages ?>
        <a class='btn btn-primary' href="?<?= URLhelper::withParam($_GET, 'p', 1) ?>">1</a>
    <?php endif; ?>
    <?php if($page > 2 + $range): ?>
        <div>...</div>
    <?php endif; ?>

    <?php for($i = max(1, $page - $range); $i <= min($pages, $page + $range); $i++): ?>
        <?php if($i == $page): ?>
            <a class='btn btn-light active'><?= $i ?></a>
        <?php else: ?>
            <a class='btn btn-primary' href="?<?= URLhelper::withParam($_GET, 'p', $i) ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if($page < $pages - $range): ?>
        <?php if($page < $pages - $range - 1): ?>
            <div>...</div>
        <?php endif; ?>
        <a class='btn btn-primary' href="?<?= URLhelper::withParam($_GET, 'p', $pages) ?>"><?= $pages ?></a>";
    <?php endif; ?>

<?php endif ?>

<?php if($pages > 1 && $page < $pages): ?>
    <a href="?<?= URLhelper::withParam($_GET, 'p', $page + 1) ?>" class="btn btn-primary">Page suivante</a>
<?php endif; ?>
</div>