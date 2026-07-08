<?php

$title = 'Dashbord | Php';

require_once './functions/compteur.php';
$annee = (int)date('Y');
$annee_selection = empty($_GET['annee']) ? null : (int)$_GET['annee'];
$mois_selection = empty($_GET['mois']) ? null : $_GET['mois'];
if ($annee_selection && $mois_selection) {
    $total = nombre_vues_mois($annee_selection, $mois_selection);
    $detail = nombre_vues_detail_mois($annee_selection, $mois_selection);
} else {
    $total = nombre_vues();
}
$mois = [
    '01' => 'janvier',
    '02' => 'fevrier',
    '03' => 'mars',
    '04' => 'avril',
    '05' => 'mai',
    '06' => 'juin',
    '07' => 'juillet',
    '08' => 'août',
    '09' => 'septembre',
    '10' => 'octobre',
    '11' => 'novembre',
    '12' => 'decembre',
];
?>

<?php require './layout/header.php' ?>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="list-group">
                <?php for($i = 0; $i < 5; $i++): ?>
                    <a class="list-group-item <?php if($annee - $i === $annee_selection): ?>active<?php endif; ?>" href="dashbord.php?annee=<?= $annee - $i ?>"><?= $annee - $i ?></a>
                    <?php if($annee - $i === $annee_selection): ?>
                        <div class="group-list">
                            <?php foreach($mois as $numero => $nom): ?>
                                <a class="list-group-item <?= $numero === $mois_selection ? 'active' : '' ?>" href="dashbord.php?annee=<?= $annee_selection ?>&mois=<?= $numero ?>"><?= $nom ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <strong style="font-size: 3em;"><?= $total ?></strong><br>
                    Visite<?php if ($total > 1): ?>s<?php endif; ?> total
                </div>
            </div>
            <?php if (isset($detail)): ?>
                <h2>Détail de visite pour le mois</h2>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Jour</th>
                            <th>Nombre de visite</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detail as $ligne): ?>
                            <tr>
                                <td><?= $ligne['jour'] ?></td>
                                <td><?= $ligne['visites'] ?> Visite<?php if ($ligne['visites'] > 1): ?>s<?php endif; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>