<?php

declare(strict_types=1);

use App\Http\Api\CurlException;
use App\Http\Api\HttpException;
use App\Http\Api\OpenWeather;

$weather = new OpenWeather('');
$forecast = [];
$error = null;
try {
    // $forecast = $weather->getForecast('Montpellier,fr');
    $today = $weather->getToday('Montpellier,fr');
} catch(CurlException | Error $e) {
    $error = 'Erreur API';
} catch(HttpException $e) {
    $error = 'Erreur classique : ' . $e->getMessage();
}

?>

<div class="container">
    <?php if($error): ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php else: ?>
        <div>
            <ul>
                <li>En ce moment <?= $today['description'] ?> <?= $today['temp'] ?>°C</li>
                <?php foreach($forecast as $day): ?>
                <li><?= $day['date']->format('d/m/Y') ?> <?= $day['description'] ?> <?= $day['temp'] ?>°C</li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>
</div>