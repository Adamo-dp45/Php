<?php

const DBHOST = 'db';
const DBUSER = 'test';
const DBPASSWORD = 'test';
const DBNAME = 'app';

$dsn = 'mysql:host=' . DBHOST . ';dbname=' . DBNAME;
try {
    $db = new PDO($dsn, DBUSER, DBPASSWORD);
} catch(PDOException $e) {
    echo 'Une erreur est survenue sur le serveur' . $e->getMessage();
    exit;
}