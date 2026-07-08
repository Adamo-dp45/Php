<?php

use App\App;
use App\Category\Repository\CategoryRepository;

$pdo = App::getPDO();
$table = new CategoryRepository($pdo);
$table->delete($params['id']);

header('Location: ' . $r->url('admin.categories') . '?delete=1');