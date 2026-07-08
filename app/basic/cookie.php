<?php

/*
    - On ne doit sauvegarder des informations sensible dans les cookies car elles sont accessible par les utilisateurs
    - La fonction 'setcookie()' permet de créer une cookie
*/
$title = 'Cookie | Php';
$nom = null;
if (!empty($_GET['action']) && $_GET['action'] === 'deconnecter') {
    unset($_COOKIE['utilisateur']); // 'unset' pour supprimer la clé d'une cookie, mais ne la supprime pas de l'inspecteur
    setcookie('utilisateur', '', time() - 10); //¨'setcookie' pour détruire un cookie en l'envoyant dans le passé
}

if (!empty($_POST['nom'])) {
    setcookie('utilisateur', $_POST['nom'], 
    [
        'expires' => time() + 365*24*3600,
        'secure' => true,
        'httponly' => true,
    ]
);
    $nom = $_POST['nom'];
}

if (!empty($_COOKIE['utilisateur'])) {
    $nom = $_COOKIE['utilisateur'];
}

// -- Pour enregistrer des données importantes dans un cookie
$user = [
    'name' => 'John',
    'age' => 25
];
$srz = serialize($user);
setcookie('user', $srz, [
    'expires' => time() + 365*24*3600,
]); // 'serialize' permet de générer une représentation stockable d'une valeur
unserialize($srz); // Permet d'interprêter une donnée serializer

$age = null;
if (!empty($_POST['birthday'])) {
    setcookie('birthday', $_POST['birthday']);
    $_COOKIE['birthday'] = $_POST['birthday']; // On fais ça car quand on défini un cookie il est définie pour la requête suivante
}

if (!empty($_COOKIE['birthday'])) {
    $birthday = (int)$_COOKIE ['birthday'];
    $age = date('Y') - $birthday;
}
?>

<?php require './layout/header.php' ?>

<div class="container">
    <?php if ($nom): ?>
        <h1>Bonjour <?= htmlentities($nom); ?></h1>
        <a href="?action=deconnecter">Se déconnecter</a>
    <?php else: ?>
        <form action="" method="post">
            <div class="form-group mb-2">
                <input type="text" name="nom" placeholder="Entrer votre nom" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary mb-4">Se connecter</button>
        </form>
    <?php endif; ?>

    <?php if ($age && $age >= 18): ?>
        <h1 class="lead">Du contenu réservé au adultes</h1>
    <?php elseif ($age && $age !== 18): ?>
        <div class="alert alert-danger lead">Vous n'avez pas l'âge réquis pour voir le contenu</div>
    <?php else: ?>
        <form action="" method="post">
            <div class="form-group">
                <label for="birthday" class="lead mb-2">Section réservé aux adultes, entrer votre année de naissance</label>
                <select name="birthday" id="birthday" class="form-control">
                    <?php for ($i = 2010; $i > 1980; $i--): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Envoyer</button>
        </form>
    <?php endif; ?>
</div>

<?php require './layout/footer.php' ?>
