<?php
session_start();

use App\App;
use App\Post\Repository\PostRepository;

$pdo = App::getPDO();
$title = "Mes articles";
$nav = "posts";

$table = new PostRepository($pdo);
// list() ou []
list($posts, $paginnation) = $table->findPaginated(); // Ma methode findPa.. retourne un tableau, list donne la prémière valeur a post et la deuxième a pagi..

/*
    $paginatedQuery = new PaginatedQuery(
        "SELECT * FROM post ORDER BY created_at DESC",
        "SELECT COUNT(id) FROM post"
    );
    $posts = $paginatedQuery->getItem(Post::class);

    $postByID = [];
    foreach($posts as $post) {
        $postByID[$post->getID()] = $post;
    }
    $categories = $pdo->query('SELECT c.*, pc.post_id
        FROM post_category pc
        JOIN category c ON c.id = pc.category_id
        WHERE pc.post_id IN (' . implode(',', array_keys($postByID)) .')'
    )->fetchAll(PDO::FETCH_CLASS, Category::class);
    foreach($categories as $category) {
        $postByID[$category->getPostID()]->addCategory($category);
    }
*/

$link = $r->url('home');
?>

<?php if(isset($_GET['dex'])): ?>
    <div class="alert alert-success">
        Vous êtes bien deconnecter
    </div>
<?php endif; ?>

<h1 class="display-6 mb-3">Mon blog</h1>

<div class="row g-3 mb-3">
    <?php foreach($posts as $pos): ?>
        <div class="col-md-3 offset-md-4"> <!-- 'offset-md-4' permet de laisser des colonnes vides -->
            <?php require "../templates/post/card.php"  ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="d-flex justify-content-center gap-1 my-5">
    <?= $paginnation->previousLink($link) ?>
    <?= $paginnation->chiffre() ?>
    <?= $paginnation->nextLink($link) ?>
</div>