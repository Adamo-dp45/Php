<?php

use App\App;

$pdo = App::getPDO();
$type = empty($_GET['type']) ? 'department' : $_GET['type'];

if ($type === 'department') {
    $table = 'departements';
    $foreign = 'region_id';
} else if ($type === 'city') {
    $table = 'villes';
    $foreign =  'departement_id';
} else {
    throw new Exception('Unknown type ' . $type);
}

$query = $pdo->prepare("SELECT id, name FROM $table WHERE $foreign = ?");
$query->execute([$_GET['filter']]);
$items = $query->fetchAll();

header('Content-Type: application/json');
echo json_encode(array_map(function ($item) {
    return [
        'label' => $item['name'],
        'value' => $item['id']
    ];
}, $items));

exit;