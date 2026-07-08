<?php

use App\Helper\EnvLoader;

EnvLoader::load(ENV_PATH);

$client = new Google_Client();
$client->setClientId(EnvLoader::get('YOUTUBE_CLIENT_ID'));
$client->setClientSecret(EnvLoader::get('YOUTUBE_CLIENT_SECRET'));
$client->setRedirectUri('http://localhost:8000/oauth');
$client->setScopes('https://www.googleapis.com/auth/youtube');

$youtube = new Google_Service_YouTube($client);

if(isset($_GET['code'])) { // On recupère un token d'accès
    $client->authenticate($_GET['code']);
    $_SESSION['token'] = $client->getAccessToken();
    header('Location : ' . $r->url('oauth'));
    exit;
}

if(isset($_SESSION['token'])) {
    $client->setAccessToken($_SESSION['token']);
}

if($client->getAccessToken()) {
    $snipet = new Google_Service_YouTube_VideoSnippet();
    $snipet->setTitle('Video de test');
    $snipet->setDescription('Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aut est officiis necessitatibus repellat fuga itaque facilis ad minima beatae ducimus nulla aliquam corrupti sint dicta deleniti, accusantium similique! Iusto, similique?');
    $snipet->setTags(['tag1', 'tag2']);
    $snipet->setCategoryId('12');

    $status = new Google_Service_YouTube_VideoStatus();
    $status->setPrivacyStatus('private');

    $video = new Google_Service_YouTube_Video();
    $video->setSnippet($snipet);
    $video->setStatus($status);

    $client->setDefer(true); // Les prochaines requêtes ne seront pas envoyés, on vas pouvoir les recupérer les résultats mais pour le modifier l'exécuter manuelement
    $request = $youtube->videos->insert('status,snipet', $video); // Pour créer une vidéo
    $file = __DIR__ . '/video.mp4';
    $media = new Google_Http_MediaFileUpload($client, $request, 'video/*', file_get_contents($file)); // On peut aussi envoyer les vidéos par morceau
    $video = $client->execute($request);

    // -- Ajout d'une thumbnail - Reférence - Thumbnails - set
    $video_id = $video->getId();
    $request = $youtube->thumbnails->set($video_id);
    $file = __DIR__ . '/image.jpg';
    $media = new Google_Http_MediaFileUpload($client, $request, 'image/jpeg', file_get_contents($file));
    $client->execute($request);
    $client->setDefer(true);
    ?>
        <h1 class="display-6">Vidéo uploadé avec succès : <?= $video_id ?></h1>
    <?php

} else {
    ?>
    <div class="container">
        <h2 class="display-6">Accès interdit</h2>
        <p class="lead">Vous devez <a href="<?= $client->createAuthUrl() ?>">autoriser</a> l'application à accéder à votre compte</p>
    </div>
    <?php
}