<?php

use App\App;
use App\Application\Builder\Form;
use App\Auth;
use App\Category\Category;
use App\Category\Repository\CategoryRepository;
use App\Category\Validator\CategoryValidator;
use Valitron\Validator;

$nav = "admin.categories";

$pdo = App::getPDO();
$categoryTable = new CategoryRepository($pdo);
$category = new Category(); 
$errors = [];
$success = false;

if(!empty($_POST)) {
    Validator::lang('fr');
    $v = new CategoryValidator($_POST, $categoryTable); 
    if($v->validate()) {
        $category
        ->setName(strip_tags($_POST['name']))
        ->setSlug(strip_tags($_POST['slug']));
        $categoryTable->create($category);
        $success = true;

    } else {
        $errors = $v->errors();
    }
}

$form = new Form($category, $errors); 
?>

<?php if($success): ?>
    <div class="alert alert-success">
        La categorie a bien été enregistré 
    </div>
<?php endif; ?>
<?php if(!empty($errors)): ?>
    <div class="alert alert-danger">
        La categorie n'a pas pu être enregistré, merci de corriger vos erreurs
    </div>
<?php endif; ?>
<h1>Créer une nouvelle categorie</h1>

<?php require "_form.php" ?>