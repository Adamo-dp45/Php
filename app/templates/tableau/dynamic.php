<?php

use App\App;
use App\Application\Builder\QueryBuilder;
use App\Application\Session\PHPSession;
use App\Table;

PHPSession::start();

$title = "Tableau dynamique";
$nav = "TabDynamique";
$pdo = App::getPDO();

$query = (new QueryBuilder($pdo))->from('post');

if(!empty($_GET['q'])) {
    $query
        ->where("name LIKE :nom")
        ->setParam('nom', '%' . $_GET['q'] . '%');
}
$table = new Table($query, $_GET);
$table
    ->sortable('id', 'name', 'created_at')
/*
    ->format('prix', function($value) {
        return NumberHelper::price($value);
    });
*/
    ->columns([
    'id' => 'ID',
    'name' => 'Nom',
    'slug' => 'Slug',
    'created_at' => 'Date de creation'
]);
?>

<form action="" method="get">
    <div class="form-group">
        <input type="text" class="form-control" name="q" placeholder="Rechercher par nom .." value="<?php if(isset($_GET['q'])): ?><?= $_GET['q'] ?><?php endif; ?>"> 
    </div>
    <button class="btn btn-primary mt-2 mb-3">Rechercher</button>
</form>

<?= $table->render() ?>