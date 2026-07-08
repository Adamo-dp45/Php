<?php

$file = __DIR__ . DIRECTORY_SEPARATOR . 'text.txt'; // Permet de trouver le chemin absolue d'un fichier, \\ - Séparateur mais marche que sur windows
$size = @file_put_contents($file, 'Salut les gens', FILE_APPEND); // 'file_put_contents' permet d'écrire dans un fichier, 'FILE_APPEND' permet de rajouter les nouvelles informations au fichier au lieu de les remplacés
if ($size === false) {
    echo 'Impossible d\'écrire dans le fichier';
} else {
    echo 'Ecriture réussi';
}
echo file_get_contents($file); // 'file_get_contents' permet de lire un fichier, peut aussi lire une url json

// -- Lire des gros fichier
$resource = fopen($file, 'r'); // mode 'r' : Lecture seule
// echo fread($resource, 10); -- Permet de lire un certains nombre de caractère
$k = 0;
while ($line = fgets($resource)) { // 'fgets' permet de lire le fichier ligne par ligne, le '=' me permet de faire une assignation dans la boucle
    $k++; // On déplace le curseur dans le fichier
    if ($k === 1200) { // On veut lire la 1200ème ligne du fichier, si on laisse par defaut il lira tout le fichier ligne par ligne si on retape
        // fwrite($resource, 'Salut les gens'); -- Permet d'écrire dans un fichier 'r+'
        echo $line;
        break;
    }
}
fclose($ressource); // Pour fermer le fichier
/*
    - 'r+' ouvre en mode lecture et écriture et place le curseur au début du fichier
    - 'w' ouvre en mode écriture seule, place le curseur au début du fichier et réduit la taille du fichier à 0
    - 'w+' ouvre en mode lecture et écriture, place le curseur au début du fichier et réduit la taille du fichier à 0
    - 'a' ouvre en mode écriture seule et place le curseur à la fin du fichier
*/