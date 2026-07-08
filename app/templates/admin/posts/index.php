<?php

use App\App;
use App\Application\Session\PHPSession;
use App\Auth\Security\UserChecker;
use App\Post\Repository\PostRepository;

PHPSession::start();
// UserChecker::checkRoles(['ADMIN'] ,$r->url('login'));

$title = "Administration | Articles";
$nav = "admin.posts";
$pdo = App::getPDO();
list($posts, $paginnation) = (new PostRepository($pdo))->findPaginated(); // Retourne un tableau, list donne la prémière valeur a post et la deuxième a pagi..

$link = $r->url('admin.posts');

/*
    $query = (new QueryBuilder($pdo, Club::class))
        ->from('clubs', 'c')
        ->where("u.role = 'users'")
    ;
    if(!empty($_GET['q'])) {
        $query
            ->where("c.name LIKE :name")
            ->setParam('name', '%' . htmlspecialchars($_GET['q']) . '%');
    }
    $tableQuery = (new PaginatedQuery($query, $_GET, 12))
        ->sortable('id', 'name', 'address')
    ;
    [$data, $pages] = $tableQuery->queryFetchRender();

    <form action="" method="get">
        <div class="form-group">
            <input type="text" class="form-control" name="q" placeholder="Rechercher par nom .." value="<?php if(isset($_GET['q'])): ?><?= $_GET['q'] ?><?php endif; ?>">
        </div>
        <button class="btn btn-primary mt-2 mb-3">Rechercher</button>
    </form>

    <th><?= FilterHelper::sort('id', 'ID', $_GET) ?></th>
    <th><?= FilterHelper::sort('firstname', 'Nom', $_GET) ?></th>

    <div class="paginated d-flex justify-content-center gap-1 my-5">
        <?= $tableQuery->previousLink($pages) ?>
        <?php $tableQuery->renderPageLinks($pages) ?>
        <?= $tableQuery->nextLink($pages) ?>
    </div>
*/
?>

<?php if(isset($_GET['delete'])): ?>
    <div class="alert alert-success">
        L'enregistrement a bien été supprimé
    </div>
<?php endif; ?>

  <?php if(empty($posts)): ?>
        <div class="text-center mt-4">
            <h2>Aucun <span class="text-primary">Article</span> :(</h2>
            <p class="lead">
                Aucun contenu ne correspond à votre recherche
            </p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>
                        <a href="<?= $r->url('admin.posts.new') ?>" class="btn btn-primary">Nouveau</a>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($posts as $pot): ?>
                    <tr>
                        <td><?= $pot->getID() ?></td>
                        <td>
                            <a href="<?= $r->url('admin.posts.edit', ['id' => $pot->getID()]) ?>">
                                <?= $pot->getName() ?></td>
                            </a>
                        <td>
                            <a href="<?= $r->url('admin.posts.edit', ['id' => $pot->getID()]) ?>" class="btn btn-primary">Editer</a>
                            <form action="<?= $r->url('admin.posts.delete', ['id' => $pot->getID()]) ?>" method="post" onsubmit="return confirm('Voulez vous vraiment supprimé l\'enregistrement')" style="display: inline;">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

<div class="d-flex justify-content-between my-4">
    <?= $paginnation->previousLink($link) ?>
    <?= $paginnation->nextLink($link) ?>
</div>