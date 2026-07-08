<?php

require dirname(__DIR__) . '/vendor/autoload.php';

$pdo = new PDO('mysql:dbname=php;host=localhost', 'root', 'root', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$faker = Faker\Factory::create('fr_FR');

$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec('TRUNCATE TABLE category');
$pdo->exec('TRUNCATE TABLE post');
$pdo->exec('TRUNCATE TABLE post_category');
$pdo->exec('TRUNCATE TABLE users');

$posts = [];
$categories = [];

for($i = 0; $i < 50; $i++) {
    $pdo->exec("INSERT INTO post SET name='{$faker->sentence()}', slug='{$faker->slug}', content= '{$faker->paragraphs(rand(3, 15), true)}', created_at= '{$faker->date} {$faker->time}'");
    $posts[] = $pdo->lastInsertId();
}

for($i = 0; $i < 5; $i++) {
    $pdo->exec("INSERT INTO category SET name='{$faker->sentence(3)}', slug='{$faker->slug}'");
    $categories[] = $pdo->lastInsertId();
}

foreach($posts as $post) {
    $radomCategory = $faker->randomElements($categories, rand(0, count($categories)));
    foreach($radomCategory as $category) {
        $pdo->exec("INSERT INTO post_category SET post_id=$post, category_id=$category");
    }
}

$admin = password_hash('admin', PASSWORD_ARGON2I);
$user = password_hash('user', PASSWORD_ARGON2I);

$pdo->exec("INSERT INTO users SET username = 'admin', email = 'admin@gmail.com', password = '$admin', role = 'ADMIN'");

for($i = 0; $i < 5; $i++) {
    $pdo->exec("INSERT INTO users SET username = 'user$i', email = 'user$i@gmail.com', password = '$user'");
}

$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
