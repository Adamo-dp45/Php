<?php

use App\App;
use App\Application\Session\PHPSession;
use App\Auth;
use App\Category\Repository\CategoryRepository;
use App\Connexion;
use App\Router;

PHPSession::start();

$title = "Categories";
$nav = "admin.categories";
$pdo = App::getPDO();
$category = (new CategoryRepository($pdo))->findAll(); 
?>

<?php if(isset($_GET['delete'])): ?>
    <div class="alert alert-success">
        L'enregistrement a bien été supprimé
    </div>
<?php endif; ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Titre</th>
            <th>
                <a href="<?= $r->url('admin.categories.new') ?>" class="btn btn-primary">Nouveau</a>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($category as $cat): ?>
            <tr>
                <td><?= $cat->getID() ?></td>
                <td>
                    <a href="<?= $r->url('admin.categories.edit', ['id' => $cat->getID()]) ?>">
                        <?= $cat->getName() ?>
                    </a>
                </td>  
                <td>
                    <a href="<?= $r->url('admin.categories.edit', ['id' => $cat->getID()]) ?>" class="btn btn-primary">Editer</a>
                    <form action="<?= $r->url('admin.categories.delete', ['id' => $cat->getID()]) ?>" method="post"  onsubmit="return confirm('Voulez vous vraiment supprimé l\'enregistrement')" style="display: inline;">
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>