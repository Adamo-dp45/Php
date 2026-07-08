<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebCrypto</title>
    <script src="./app.js" defer></script>
</head>
<body>

    <!--
        -- Notre objectif est quand on envoi un fichier ça ne soit le fichier qui soit directement envoyé mais la version chiffré et qu'on soit ensuite capable de la déchiffré

        - Le principe de webcrypto, on a 3 mmethodes à utilisés, d'abord on récupère la clé grâce a 'importKey', à partir de cette clé on vas dérivé une nouvelle clé qui va nous servir qui va nous servir au chiffrement et enfin on va utilisé la partie chiffrement, quand on veut déchiffré les choses on doit redérivé la clé et ensuite on utilise la méthode 'decrypt'
    -->

    <!--
        On peut améliorer en mettant en place toute la partie chiffrement et déchiffrement côté service worker, parceque si on choisi un algo qui est long ça peut bloquer totalement l'interface pendant qu'il est en train de faire le traitement, donc en le faisant ainsi on pourrai avoir un chiffrement long et qui s'exécute en tâche de fond sans forçement bloquer le fraide principale et l'interface de l'utilisateur
    -->

    <div class="container py-2">
        <h1>Envoyer un fichier</h1>
        <form action="upload.php" enctype="multipart/form-data" method="post">
        <div class="mb-2">
            <label for="inputPassword" class="form-label">Mot de passe</label> <!-- Master password -->
            <input value="0000" type="password" id="inputPassword" class="form-control" aria-describedby="passwordHelpBlock">
            <div id="passwordHelpBlock" class="form-text">
                Entrez un mot de passe sécurisé pour chiffrer vos fichiers
            </div>
        </div>
        <div>
            <label for="inputFile" class="form-label">Fichier</label>
            <input type="file" name="file" id="inputFile" class="form-control">
        </div>
        <div class="mt-2">
            <button class="btn btn-primary">Envoyer le fichier</button>
        </div>
        </form>

        <hr>

        <h1>Fichier envoyés</h1>
        <?php $files = glob('encrypted/*'); ?>
        <ul class="list-group">
            <?php foreach ($files as $file) : ?>
            <li class="list-group-item">
                <a href="<?= $file ?>"><?= $file ?></a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

</body>
</html>