<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebCrypto Service Worker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script>
        window.addEventListener("load", () => {
            if ("serviceWorker" in navigator) {
                navigator.serviceWorker.register("/sw.js")
            }
        })
    </script>
    <script src="./app.js" defer></script>
</head>
<body>

    <div class="container">
        <h1>Envoyer un fichier</h1>
        <form action="">
            <div class="mb-2">
                <label for="inputPassword" class="form-label">Mot de passe</label>
                <input value="0000" type="password" id="inputPassword" class="form-control" aria-describedby="passwordHelpBlock">
                <div id="passwordHelpBlock" class="form-text">
                Entrez un mot de passe sécurisé pour chiffrer vos fichiers
                </div>
            </div>
            <div>
                <label for="inputFile" class="form-label">Fichier</label>
                <input type="file" id="inputFile" class="form-control">
            </div>
            <div class="mt-2">
                <button class="btn btn-primary" disabled>Envoyer le fichier</button>
            </div>
        </form>

        <hr>

        <h1>Fichier envoyés</h1>
        <?php $files = glob('encrypted/*'); ?>
        <ul class="list-group">
            <?php foreach($files as $file): ?>
            <li class="list-group-item">
                <a href="<?= $file ?>"><?= $file ?></a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

</body>
</html>