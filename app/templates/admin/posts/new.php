<?php

use App\App;
use App\Application\Builder\Form;
use App\Application\Session\PHPSession;
use App\Auth\Security\UserChecker;
use App\Category\Repository\CategoryRepository;
use App\Helper\Helper;
use App\Post\Attachement\PostAttachement;
use App\Post\Post;
use App\Post\Repository\PostRepository;
use App\Post\Validator\PostValidator;
use App\Security\TokenCsrf;

PHPSession::start();
// UserChecker::checkRoles(['ADMIN'] ,$r->url('login'));

$title = "Nouvel article";
$nav = "admin.posts";

$pdo = App::getPDO();
$postTable = new PostRepository($pdo);
$post = new Post();
$categoriTable = new CategoryRepository($pdo);
$categories = $categoriTable->list();

$errors = [];
$success = false;

if(!empty($_POST)) {

    if (!TokenCsrf::validateToken($_POST['csrf'])) {
        Helper::RedirectFlash('danger', 'Token CSRF invalide', $r->url('admin.posts.new'));
    }

    $data = array_merge($_POST, $_FILES);
    $v = new PostValidator($data, $postTable, $post->getID(), $categories); 
    if($v->validate()) {
        $post
            ->setName(strip_tags($data['name']))
            ->setSlug(strip_tags($data['slug']))
            ->setContent(strip_tags($data['content']))
            ->setCreatedAt($data['image'])
            ->setCreatedAt($data['created_at']);
        $pdo->beginTransaction(); // Histoire que tous ce passe au sein d'une même transation
        PostAttachement::upload($post);
        $postTable->create($post);
        $postTable->attachCategories($post->getID(), $_POST['categories_ids']);
        $pdo->commit();
        $success = true;

    } else {
        $errors = $v->errors();
    }
}

$form = new Form($post, $errors); 
?>

<?php if($success): ?>
    <div class="alert alert-success">
        L'article a bien été enregistré 
    </div>
<?php endif; ?>

<?php if(!empty($errors)): ?>
    <div class="alert alert-danger">
        L'article n'a pas pu être enregistré, merci de corriger vos erreurs
    </div>
<?php endif; ?>
<h1>Créer un nouvel article</h1>

<?php require "_form.php" ?>