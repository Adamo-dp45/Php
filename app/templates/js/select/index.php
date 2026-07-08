<?php

use App\App;

$title = 'Select Ajax | App';
$pdo = App::getPDO();
$nav = "home";
?>

<div class="container">
    <h1>Select Ajax</h1>
    <p>
        L'objectif est de lier 3 selects afin que l'utilisateur puisse sélectionner sa ville.
    </p>
    <form action="">
        <div class="row">
        <div class="col-sm-4">
            <div class="form-group">
            <select id="region" 
                class="form-control linked-select"
                data-target="#department"
                data-source="/list?type=department&filter=$id"
            > <!--
                'linked-select' indique que c'est un select lié
                'data-target' la cible de ce select
                'data-source' contient l'url pour récupérer les données
            -->
                <option value="0">Sélectionnez votre région</option>
                <?php
                    $regions = $pdo->query('SELECT id, name FROM regions');
                    foreach($regions as $region) {
                        ?>
                        <option value="<?= $region['id'] ?>"><?= $region['name']; ?></option>
                        <?php
                    }
                ?>
            </select>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
            <select id="department" class="form-control linked-select" data-target="#city" data-source="/list?type=city&filter=$id" style="display: none;">
                <option value="0">Sélectionnez votre département</option>
            </select>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
            <select id="city" name="city" class="form-control" style="display: none;">
                <option value="0">Sélectionnez votre ville</option>
            </select>
            </div>
        </div>
        </div>
    </form>
</div>