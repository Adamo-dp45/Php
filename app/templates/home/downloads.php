<?php

// -- Téléchargement de fichier en php - Le principe est de permettre aux gens de télécharger un fichier sans forcément donner un accès direct au chemin de ce dernier, on souhaite par exemple que la personne soit connectée pour lancer le téléchargement

// - Sol 1
// header('Location: Tchat.zip'); -- Permet de télécharger un fichier, mais l'inconvenient est qu'on voit l'adresse du fichier finale

// - Sol 2
$file = '/home/dev/Documents/poo.zip';
header('Content-Type: application/octet-stream'); // On force le telechargement - application/pdf..
header('Content-Transfer-Encoding: Binary'); // On lui envoi un ficiher binaire
header('Content-Disposition: attachment; filename="' . basename($file) . '"');

// echo readfile($file); -- Ou avec 'exit'
readfile($file); // L'inconvenient est que suivant la taille du fichier readfile va prendre du temps, donc si le fichier depasse la limitation de notre serveur ça va bloquer
// exit;

/*
    header('Content-Description: File Transfer');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file));
*/

// -- Apache
/*
    - sudo apt-get install xsendfile : Le module apache permettant de renvoyer des fichiers
    - sudo apt-get install libapache-mod-xsendfile : Lorsqu'il va s'installer, il va recharger automatiquement la configuration d'apache et activer le module
        - Pour l'utiliser on vas modifier notre virtualhost pour activer xsendfile et lui dire ou se situe les différents fichiers, on peut le faire aussi au travers du .htaccess
            - sudo vim /etc/apache2/sites-available/001.monsite.conf
            - Dans <VirtualHost>
                XSendFile On
                XSendFilePath /home/dev/Documents : Indique ou se situe les fichiers qui vont être renvoyé par xsendfile
            - sudo service apache2 reload
*/
header('X-Sendfile ' . $file); // Permet de dire au système de télécharger, est compris par apache, $file url du fichier en absolue et son chemin doit être dans le XSendFilePath, Si je regarde au niveau du téléchargement on verra que c'est la page php qui est affiché comme source et l'utilisateur ne peut pas partager le lien car il renverai sur la page php ou il devra s'authentifié..

// -- Nginx
/*
    - X-Accel : Le module nginx permettant de renvoyer des fichiers, l'avantage est qu'il est préconfigurer
    - Pour l'utiliser on vas modifier notre virtualhost et lui dire ou se situe les différents fichiers
        - sudo vim /etc/nginx/sites-enabled/monsite.conf
            location /downloads {
                internal; -- Pour ce système fonctionne, redirection interne
                alias /home/dev/Documents; -- Alias vers le véritable dossier, quand on vas se rendre sur /downloads il ira vers ce chemin 
            }
        - sudo service nginx reload
*/
header('X-Accel-Redirect: /downloads/' . basename($file));

// - L'avantage de passer par les serveurs est que ça libère le proccessus php pendant la période de téléchargement