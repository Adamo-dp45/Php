<?php

use App\App;
use App\Category\Repository\CategoryRepository;
use App\Post\Repository\PostRepository;

$id = $params['id'];
$slug = $params['slug'];
$nav = 'posts';

$pdo = App::getPDO();
$item = new CategoryRepository($pdo);
$category = $item->find($id);

if($category === false) {
    throw new Exception("Aucune category ne correspond à cet ID");  
}
if($category->getSlug() !== $slug) {
    $url = $router->generate('category', ['slug' => $category->getSlug(), 'id' => $id]);
    // http_response_code(301); -- Permet de faire une redirection en permenance
    header('Location: ' . $url);
}

$title = "{$category->getName()}";
[$posts, $paginnation] = (new PostRepository($pdo))->findPaginatedForCategory($category->getID());

/*
    $paginatedQuery = new PaginatedQuery(
        "SELECT p.* 
        FROM post p
        JOIN post_category pc ON pc.post_id = p.id
        WHERE pc.category_id = {$category->getID()}
        ORDER BY created_at DESC",
        "SELECT COUNT(category_id) FROM post_category WHERE category_id = {$category->getID()}"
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
    foreach($categories as $catego) {
        $postByID[$catego->getPostID()]->addCategory($catego);
    }
*/

$link = $r->url('category', ['slug' => $category->getSlug(), 'id' => $category->getID()]);
?>

<h1>Categorie <span class="text-success"><?= e($title) ?></span></h1>

<div class="row g-3 mb-3">
    <?php foreach($posts as $pos): ?>
        <div class="col-md-3">
            <?php require dirname(__DIR__) . "/post/card.php" ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="d-flex justify-content-center gap-3 my-5">
    <?= $paginnation->previousLink($link) ?>
    <?= $paginnation->chiffre() ?>
    <?= $paginnation->nextLink($link) ?>
</div>