<?php

use App\App;
use App\Application\Builder\Form;
use App\Application\Session\PHPSession;
use App\Category\Repository\CategoryRepository;
use App\Post\Repository\PostRepository;
use App\Auth\Security\UserChecker;
use App\Helper\Helper;
use App\Post\Attachement\PostAttachement;
use App\Post\Validator\PostValidator;
use App\Security\TokenCsrf;

PHPSession::start();
// UserChecker::checkRoles(['ADMIN'] ,$r->url('login'));

$title = "Administration articles";
$nav = "admin.posts";

$id = (int)$params['id'];
$pdo = App::getPDO();

$postTable = new PostRepository($pdo);
try {
    $post = $postTable->find($id);
} catch(Exception $e) {
    Helper::RedirectFlash('danger', $e->getMessage(), $r->url('admin.posts'));
}
$categoriTable = new CategoryRepository($pdo);
$categories = $categoriTable->list();
$categoriTable->hydratePosts([$post]);

$errors = [];
$success = false;

if(!empty($_POST)) {

    if (!TokenCsrf::validateToken($_POST['csrf'])) {
        Helper::RedirectFlash('danger', 'Token CSRF invalide', $r->url('admin.posts.edit', ['id' => $post->getId()]));
    }

    $data = array_merge($_POST, $_FILES);
    $v = new PostValidator(array_merge($_POST, $_FILES), $postTable, $post->getID(), $categories); 
    if($v->validate()) {
        /// Objet::hydrate($post, $_POST, ['name', 'slug', 'content']);
        $post
            ->setName(strip_tags($data['name']))
            ->setSlug(strip_tags($data['slug']))
            ->setContent(strip_tags($data['content']))
            ->setCreatedAt(strip_tags($data['created_at']))
            ->setImage($data['image']);

        $pdo->beginTransaction();
        PostAttachement::upload($post);
        $postTable->update($post);
        $postTable->attachCategories($post->getID(), $_POST['categories_ids']);
        $pdo->commit();

        $categoriTable->hydratePosts([$post]);
        $success = true;

    } else {
        $errors = $v->errors();
    }
}

$form = new Form($post, $errors); 
?>

<?php if($success): ?>
    <div class="alert alert-success">
        L'article a bien été modifié
    </div>
<?php endif; ?>

<?php if(!empty($errors)): ?>
    <div class="alert alert-danger">
        L'article n'a pas pu être modifié, merci de corriger vos erreurs
    </div>
<?php endif; ?>
<h1>Editer l 'article <span class="text-primary"><?= $post->getName() ?></span></h1>

<?php require "_form.php" ?>