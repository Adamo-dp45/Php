<?php

use App\App;
use App\Application\Builder\Form;
use App\Auth;
use App\Category\Repository\CategoryRepository;
use App\Category\Validator\CategoryValidator;
use Valitron\Validator;

$id = (int)$params['id'];
$nav = "admin.categories";

$pdo = App::getPDO();
$categoryTable = new CategoryRepository($pdo);
$category = $categoryTable->find($id);

$errors = [];
$success = false;

if(!empty($_POST)) {
    Validator::lang('fr');
    $v = new CategoryValidator($_POST, $categoryTable, $category->getID());
    $category
    ->setName(strip_tags($_POST['name']))
    ->setSlug(strip_tags($_POST['slug']));

    if($v->validate()) {
        $categoryTable->update($category);
        $success = true;
    } else {
        $errors = $v->errors();
    }
}

$form = new Form($category, $errors); 
?>

<?php if($success): ?>
    <div class="alert alert-success">
        La categorie a bien été modifié
    </div>
<?php endif; ?>
<?php if(!empty($errors)): ?>
    <div class="alert alert-danger">
        La categorie n'a pas pu être modifié, merci de corriger vos erreurs
    </div>
<?php endif; ?>
<h1>Editer la categorie <?= $category->getName() ?></h1>

<?php require "_form.php" ?>