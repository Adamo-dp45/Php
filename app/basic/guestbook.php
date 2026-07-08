<?php

require './class/Message.php';
require './class/GuestBook.php';

$title = 'Livre d\'or | Php';
$errors = null;
$sucess = false;

$guesbook = new GuestBook(__DIR__ . DIRECTORY_SEPARATOR . 'cli' . DIRECTORY_SEPARATOR . 'messages');
if(isset($_POST['name'], $_POST['message'])) {
    $message = new Message($_POST['name'], $_POST['message']);
    if($message->isValid()) {
        $guesbook->addMessage($message);
        $sucess = true;
        $_POST = [];
    } else {
        $errors = $message->getError();
    }
}
$message = $guesbook->getMessage();
?>

<?php require './layout/header.php' ?>

<div class="container">
    <h4 class="display-6">Livre d'or</h4>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
            Formulaire invalide
        </div>
    <?php endif; ?>

    <?php if($sucess): ?>
        <div class="alert alert-success">
            Merci pour votre message
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-group mb-3">
            <input type="text" name="name" id="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?php if(isset($_POST['name'])): ?><?= htmlspecialchars($_POST['name']) ?><?php endif; ?>" placeholder="Votre pseudo">
            <?php if(isset($errors['name'])): ?>
                <div class="invalid-feedback">
                    <?= $errors['name'] ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-group mb-3">
            <textarea name="message" id="message" class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>" placeholder="Votre message"><?php if(isset($_POST['name'])): ?><?= htmlspecialchars($_POST['message']) ?><?php endif; ?></textarea>
            <?php if(isset($errors['message'])): ?>
                <div class="invalid-feedback">
                    <?= $errors['message'] ?>
                </div>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>

    <?php if(!empty($message)): ?>
        <h1 class="mt-4">Vos Messages</h1>
        <?php foreach($message as $mes): ?>
            <?php if($mes !== null): ?>
                <?= $mes->toHTML() ?>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require './layout/footer.php' ?>