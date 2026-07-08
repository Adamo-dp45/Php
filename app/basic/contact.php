<?php

$title = "Contact | Php";
$nav = "contact";

require_once 'config.php';
require_once 'functions/functions.php';

date_default_timezone_set('Europe/Paris');

$heure = (int)($_GET['heure'] ?? date('G')); // Pour récupérer l'heure d'aujourd'hui
$jour = (int)($_GET['jour'] ?? date('N') - 1);
$crenaux = CRENAUX[$jour]; // Pour récupérer les crénaux d'aujourd'hui
$ouvert = in_crenaux($heure, $crenaux); // Pour récupérer l'état d'ouverture du magasin
$color = 'green';
if(!$ouvert) {
    $color = 'red';
}
?>

<?php require './layout/header.php' ?>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h4 class="display-6">Nous Contactez</h4>
            <div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus hic odio odit, veritatis delectus doloremque consequuntur, dolore esse facilis necessitatibus officiis culpa nemo minima. Quos cumque fugiat dicta numquam ullam.</div>
        </div>
        <div class="col-md-4">
            <h2>Horaire d'ouverture</h2>
            <?php if($ouvert): ?>
                <div class="alert alert-success">
                    Le magasin sera ouvert
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    Le magasin sera fermé
                </div>
            <?php endif; ?>
            <form action="" method="get">
                <div class="form-group mb-2">
                    <?= select('jour', $jour, JOURS) ?>
                    <!-- <select class="form-control" name="jour">
                        <?php /* foreach (JOURS as $k => $jour): ?>
                        <option value="< $k ?>">< $jour ?></option>
                        <?php endforeach; */ ?>
                    </select> -->
                </div>
                <div class="form-group mb-2">
                    <input type="number" name="heure" class="form-control" value="<?= $heure ?>">
                </div>
                <button type="submit" class="btn btn-primary mb-2">Voir si le magasin est ouvert</button>
            </form>
            <ul>
                <?php foreach(JOURS as $k => $jour): ?>
                    <li> <!-- if ($k + 1 === (int)date('N')): ?>style="color: < $color; ?>" -->
                        <strong><?= $jour ?></strong> :
                        <?= crenaux_html(CRENAUX[$k]); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?php require './layout/footer.php'; ?>