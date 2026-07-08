<?php

use App\Helper\EnvLoader;

EnvLoader::load(ENV_PATH);

$client = new Google_Client();
$client->setApplicationName('App');
$client->setDeveloperKey(EnvLoader::get('YOUTUBE_API_KEY'));
$youtube = new Google_Service_YouTube($client);

try { // GET https://www.googleapis.com/youtube/v3/search
    $searchResponse = $youtube->search->listSearch('id,snippet', [ // Prend en premier paramètre les parties de la ressource à récupérer, voir dans la documentation - Reference - search - list ou Reférence - videos - list
        'q' => 'grafikart',
        'order' => 'relevance', // 'relevance' par défaut mais si on veut les plus récent on peut le faire par 'date', 'rating', 'title'
        'maxResults' => 10, // On n'est limité à 50 par requête, si on veut plus il faut faire plusieurs requêtes avec le paramètre 'pageToken'
        'type' => 'video', // On peut chercher que des vidéos, sinon par défaut il nous renvoi des lives, des chaînes ou des playlists
    ]);
    $token = $searchResponse->getNextPageToken(); // 'nextPageToken' pour récupérer la page suivante
    $searchResponse = $youtube->search->listSearch('id,snippet', [
        'q' => 'grafikart',
        'order' => 'relevance',
        'maxResults' => 20,
        'type' => 'video',
        'pageToken' => $token
    ]);

    // -- Plus d'informations sur une vidéo - Reference - Videos - list
    $first = $youtube->videos->listVideos('id,snippet,statistics,contentDetails', ['id' => $searchResponse['items'][0]['id']['videoId']])['items'][0]; // On recupère un seule ici pour éviter de faire une boucle
    // 'views' => $video['statistics']['viewCount'] ?? 0,
    // 'likes' => $video['statistics']['likeCount'] ?? 0,
} catch(\Exception $e) {

}
?>

<div class="container">
    <h2 class="display-6 mb-3">Dernière vidéos</h2>
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-3">
                <img src="<?= $first['snippet']['thumbnails']['high']['url'] ?>" class="card-img-top" alt="<?= htmlspecialchars($first['snippet']['title']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($first['snippet']['title']) ?></h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($first['snippet']['description'])) ?></p>
                    <p><em>Durée : </em><?php (new DateInterval($first['contentDetails']['duration']))->format('%im %s') ?></p>
                    <a href="https://www.youtube.com/watch?v=<?= $first['id'] ?>" class="btn btn-primary" target="_blank" rel="noopener">Regarder sur YouTube</a>
                </div>
            </div>
        </div>
        <?php foreach($searchResponse['items'] as $video): ?>
            <div class="col-md-4">
                <div class="card mb-3">
                    <img src="<?= $video['snippet']['thumbnails']['medium']['url'] ?>" class="card-img-top" alt="<?= htmlspecialchars($video['snippet']['title']) ?>"> <!-- 'medium' au lieu on peut mettre 'high' pour avoir le plus grand -->
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($video['snippet']['title']) ?></h5>
                        <p class="card-text"><?= nl2br(htmlspecialchars($video['snippet']['description'])) ?></p>
                        <a href="https://www.youtube.com/watch?v=<?= $video['id']['videoId'] ?>" class="btn btn-primary" target="_blank" rel="noopener">Regarder sur YouTube</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>