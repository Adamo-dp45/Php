<?php

use Gotenberg\Gotenberg;
use Gotenberg\Stream;

$pathToSavingDirectory = PDF;

$faker = \Faker\Factory::create('fr_FR');
ob_start();
require PDF . '/index.php';
$content = ob_get_clean();

$filename = Gotenberg::save(
    Gotenberg::chromium('http://localhost:3000/')
        ->pdf()
        ->singlePage() // Pour avoir le pdf en une page
        ->outputFilename('mypdf') // !! spécifier un nom de fichier de sortie
        /*
            ->header() -- Pour générer des en-têtes dans le pdf
            ->footer() -- !! bas de page dans le pdf
            ->margins( -- !! définir des marges dans le pdf
                top: '20mm',
                bottom: '20mm',
                left: '15mm',
                right: '15mm'
            )
        */

        // ->assets(Stream::path(PDF, '/style.css')) -- !! ajouter des assets css ou js et a besoin de permission au dossier
        ->html(Stream::string('index.html', $content)), // !! envoyer le HTML via un stream
        // ->url('https://grafikart.fr/') -- !! convertir une url

        /*
            ->assets(Stream::string('style.css', 'body{font-family: Arial, Helvetica, sans-serif;}')) -- !! définir le contenu directement
            ->html(Stream::string('index.html', '<html><head><link rel="stylesheet" type="text/css" href="style.css"></head><body><p>Hello, world!</p></body></html>')) -- !!
        */
    $pathToSavingDirectory
);