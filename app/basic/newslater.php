<?php

$title = 'Newslater | Php';
$error = null;
$success = null;
$email = null;
if (!empty($_POST['email'])) {
    $email = htmlspecialchars($_POST['email']);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) { // 'filter_var' permet de filtrer une variable avec un filtre
        $file = __DIR__ . DIRECTORY_SEPARATOR . 'cli' . DIRECTORY_SEPARATOR . date('Y-m-d'); // Si on veut mettre l'extenction : . '.txt'
        file_put_contents($file, $email . PHP_EOL, FILE_APPEND); // 'PHP_EQL' designe un signe de fin de ligne
        $success = 'Votre email a bien été enregistré';
    } else {
        $error = 'Email invalide';
    }
}
?>

<?php require './layout/header.php' ?>

<div class="container">
    <h2 class="display-6">S'inscrire à la newsletter</h2>
    <p class="lead">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Ex quaerat, in nostrum, assumenda explicabo nihil corrupti, sit neque soluta quidem aliquid tenetur itaque quae? Qui quas similique illo magni incidunt.
    </p>

    <?php if($error): ?>
        <div class="alert alert-danger">
            <?= $error; ?>
        </div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success">
            <?= $success; ?>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-group mb-2">
            <input type="email" name="email" placeholder="Entrer votre email" class="form-control" required value="<?= $email; ?>">
        </div>
        <button type="submit" class="btn btn-primary mb-3">S'inscrire</button>
    </form>
</div>

<?php require './layout/footer.php' ?>
