<?php

$title = "Jeux | Php";

$aDeviner = 150;
$erreur = null;
$sucess = null;
$value = null;
if (isset($_POST['chiffre'])) {
    $value = (int)$_POST['chiffre'];
    if ($value > $aDeviner) {
        $erreur = "Votre chiffre est trop grand"; 
    } elseif ($value < $aDeviner) {
        $erreur = "Votre chiffre est trop petit";
    } else {
        $sucess = "Bravo vous avez devinez: $aDeviner";
    }
} 

/* -- GET
    if (isset($_GET['chiffre'])) {
        if ($_GET['chiffre'] > $aDeviner) {
            $erreur = "Votre chiffre est trop grand"; 
        } elseif ($_GET['chiffre'] < $aDeviner) {
            $erreur = "Votre chiffre est trop petit";
        } else {
            $sucess = "Bravo vous avez devinez: $aDeviner";
        }
        $value = (int)$_GET['chiffre'];
    } 
*/

// -- Notre objectif ici est de créer un formulaire qui permet de cocher différente cases et qui vas nous donner le prix de la glace

$parfums = [ // Pour les parfums on vas avoir des checkbox, on vas autorisé l'utilisateur a choisir plusieurs parfum
    'Fraise'=> 4,
    'Chocolat'=> 5,
    'Vanille'=> 3,
];

$cornets = [ // Pour les cornets on vas avoir des radio car on ne peut avoir à la fois un pot et un cornet
    'Pot'=> '2',
    'Cornet'=> '3',
];

$supplements = [ // Pour les suppléments on vas avoir des checkbox
    'Pepites de chocolat' => 1,
    'Chantilly' => 0.5,  
];

// -- Prix
$ingredients = [];
$total = 0;
if (isset($_GET['parfum'])) {
    foreach($_GET['parfum'] as $parfum) {
        if(isset($parfums[$parfum])) {
            $ingredients[] = $parfum;
            $total += $parfums[$parfum];
        }
    }
}

if (isset($_GET['suppléments'])) {
    foreach($_GET['suppléments'] as $supplement) {
        if(isset($supplements[$supplement])) {
            $ingredients[] = $supplement;
            $total += $supplements[$supplement];
        }
    }
}

if (isset($_GET['cornets'])) {
    $cornet = $_GET['cornets'];
        if(isset($cornets[$cornet])) {
            $ingredients[] = $cornet;
            $total += $cornets[$cornet];
        }
}

require_once './functions/functions.php';
?>

<?php require './layout/header.php' ?>

<div class="container">
    <?php if ($erreur): ?>
        <div class="alert alert-danger">
            <?= $erreur ?>
        </div>
        <?php elseif ($sucess): ?>
        <div class="alert alert-success">
            <?= $sucess ?>
        </div>
    <?php endif; ?>

    <?php
    /*
        if (isset($_GET['chiffre'])): ?>
        <?php if ($_GET['chiffre'] > $aDeviner): ?>
            Votre chiffre est trop grand
        <?php elseif ($_GET['chiffre'] < $aDeviner): ?>
            Votre chiffre est trop petit
        <?php else: ?>
            Bravo, vous avez deviner le chiffre: < $aDeviner; ?>
        <?php endif; ?>
        <?php endif;
    */
    ?>

    <form action="" method="post" class="mb-3">
        <div class="form-group">
            <input type="nombre" class="form-control" name="chiffre" placeholder="Entre 0 et 1000" value="<?php echo $value; /* if (isset($_GET['chiffre'])) { echo htmlentities($_GET['chiffre']); } */ ?>">
        </div>
        <button type="submit" class="btn btn-primary mt-3">Deviner</button>
    </form>

    <h2 class="display-6 mb-3">Composer votre glace</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Votre glace</h5>
                    <ul>
                        <?php foreach($ingredients as $ingredient): ?>
                            <li><?= $ingredient; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Prix total: </strong><?= $total; ?> €</p> 
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <form action="" method="get">
                <!-- Parfums -->
                <h3>Choisissez vos parfums</h3>
                <?php foreach ($parfums as $parfum => $prix): ?>
                    <div class="checkbox">
                        <label>
                            <?= checkbox('parfum', $parfum, $_GET) ?> 
                            <?= $parfum ?> - <?= $prix ?> €
                        </label>
                    </div>
                <?php endforeach; ?>
                <!-- Cornets -->
                <h3>Choisissez votre cornet</h3>
                <?php foreach ($cornets as $cornet => $prix): ?>
                    <div class="checkbox">
                        <label>
                            <?= radio('cornets', $cornet, $_GET) ?> 
                            <?= $cornet ?> - <?= $prix ?> €
                        </label>
                    </div>
                <?php endforeach; ?>
                <!-- Suppléments -->
                <h3>Choisissez vos suppléments</h3>
                <?php foreach ($supplements as $supplement => $prix): ?>
                    <div class="checkbox">
                        <label>
                            <?= checkbox('suppléments', $supplement, $_GET) ?> 
                            <?= $supplement ?> - <?= $prix ?> €
                        </label>
                    </div>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-primary mt-3">Composer ma glasse</button>
            </form>
        </div>
    </div>
</div>

<?php require './layout/footer.php'; ?>
