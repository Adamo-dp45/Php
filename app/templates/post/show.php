<?php

use App\App;
use App\Application\Session\PHPSession;
use App\Category\Repository\CategoryRepository;
use App\Post\Repository\PostRepository;

PHPSession::start();

$id = (int)$params['id'];
$slug = $params['slug'];

$pdo = App::getPDO();
$posts = new PostRepository($pdo);
$post = $posts->find($id);
(new CategoryRepository($pdo))->hydratePosts([$post]); // Pour les listing des catégories

if($post === false) {
    throw new Exception("Aucun article ne correspond à cet ID");  
}
if($post->getSlug() !== $slug) {
    $url = $r->url('post', ['slug' => $post->getSlug(), 'id' => $id]);
    // http_response_code(301); // Permet de faire une redirection en permenance
    header('Location: ' . $url);
}

/* -- Categorie de l'article
    $query = $pdo->prepare("
        SELECT c.id, c.slug, c.name
        FROM post_category pc
        JOIN category c ON pc.category_id = c.id
        WHERE pc.post_id = :id"
    );
    $query->execute(['id' => $post->getID()]);
    $category = $query->fetchAll(PDO::FETCH_CLASS, Category::class);
*/
?>

<h1><?= $post->getName() ?></h1>
<div class="text-muted"><?= $post->getCreatedAt()->format('Y-m-d H:i:s') ?></div>
<?php foreach($post->getCategories() as $key => $cate): ?>
    <?php if($key > 0): // Si l'article a plus de 2 categories il, mettra une virgule entre ?> 
        ,
    <?php endif; // Si je veut coller la virgule a la fin du texte il faut j'enlève tous les espace dans cette condition ?>
    <a href="<?= $r->url('category', ['slug' => $cate->getSlug(), 'id' => $cate->getID()]); ?>"><?= htmlentities($cate->getName()) ?></a>
<?php endforeach; ?>
<?php if($post->getImage()): ?>
    <p>
        <img src="<?= $post->getImageURL('large') ?>" class="" style="width: 100%;">
    </p>
<?php endif; ?>
<p><?= $post->getFormatContent() ?></p>