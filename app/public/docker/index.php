<?php

require_once 'connect.php';

$sql = 'SELECT * FROM `post`';
$query = $db->query($sql);
var_dump($query->fetchAll());