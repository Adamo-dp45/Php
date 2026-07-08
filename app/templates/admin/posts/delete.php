<?php

use App\App;
use App\Application\Session\Flash;
use App\Application\Session\PHPSession;
use App\Post\Repository\PostRepository;
use App\Auth\Security\UserChecker;
use App\Post\Attachement\PostAttachement;

PHPSession::start();
// UserChecker::checkRoles(['ADMIN'] ,$r->url('login'));

$id = (int)$params['id'];
$pdo = App::getPDO();

$table = new PostRepository($pdo);

try {
    $post = $table->find($id);
    PostAttachement::detach($post);
    $table->delete($id);
    Flash::flash('success', 'L\'article a été supprimé avec succès');
} catch(Exception $e) {
    $pdo->rollBack();
    Flash::flash('danger', $e);
}
header('Location: ' . $r->url('admin.posts') . '?delete=1');