### Php `php.net/manual/fr`

- php -S localhost:8000 -t public
    > -d error-reporting = E_ALL : Pour afficher les erreurs
- php -a : Permet d'écrire du php dans le terminal
- php -v : La version php
- php -m : Pour voir les modules php actifs
- php -i : Les informations complètes sur php comme phpinfo

- npm run dev - npm run watch - npm run server - npm run prod
- ./vendor/bin/phpunit tests
- ./mailpit



**Update 8.6**
- Pouvoir créer des fonctions partiellement appliquées
    - // $slug = fn($s) => str_replace(' ', '-', $s)
    - $slug = str_replace(' ', '-', ?)
    - $slug('Hello World') // Hello-World
- Une nouvelle api de polling dans le namespace Io/Poll, utile pour les dev de bibliotèque résoué de système async, `stream_select()` avant, `Io\Pull\Context` propose une abstraction capable d'utiliser différents backend selon le OS 
- Utiliser des valeurs par défaut sur les propriétés readonly : on peut pouvoir définir un nom fixe sans permettre la modification dans un héritage
- fonction `clamp()` permet de limiter une valeur entre une borne minimale et maximale
- La class Time\Duration permet de représenter une durée avec une api dédié plutôt que de manipuler systema.. des entiers ou des flottants
- L'énumération native `enum SortDirection {case Ascending; case Descending}` l'idée est d'uniformisé la représentation du sens de tri dans les différents api
- La Reflection api, ajout des méthodes $property = new Reflec..Property ->isReadable(scope: null); ->isWritable(scope: null) pour définir si une propriétés est accessible en lecture ou en écriture en tenant compte du scope fourni
- Documenter chaque paramètre(assicier directement des commnetaires de documentations au param d'une fonction), et on pourra le récupérer avec ReflectionParameter ->getDocComment()
- Php 8.6 modifie les valeurs par défaut de la configuration des sessions
    - use_strict_mode à 1
    - cookie session ne peut plus être lu en js cookie_httponly, etc...
    - cookie_samesite lax



**Docker**

- **Gotenberg** - `gotenberg.dev` - Une api pour convertir des documents en `pdf` et basé sur `goland` et `docker`
    > docker run --rm -p "3000:3000" gotenberg/gotenberg:8 : `--rm` pour supprimer le container lorsqu'on coupera la commande et on mappe sur le port `3000`
        > Utilise Google chrome pour la partie convertion HTML vers pdf - `unoconv` pour convertir tous les fichiers offices vers pdf - `PM2` pour s'assurer que ces deux outils restent allumé en permanence
    > Pour convertir un fichier HTML en pdf on vas sur `localhost:3000/forms/chromium/convert/html` en lui envoyant des paramètres, le nom du fichier doit être `index.html` - Documentation
        ```ini
        curl \
            --request POST http://localhost:3000/forms/chromium/convert/html \
            --form files=@/path/to/index.html \
            -o my.pdf
        ```
    > Pour convertir un fichier php en pdf, on n'a la librairie gotenberg `gotenberg/gotenberg-php` pour php qui permet d'intéragir avec l'api et part du principe qu'on a une implémentation HTTP installé sinon aller sur la documentation
    > On n'a aussi un système de `Webhook` qui lorsqu'on va générer un pdf et appelé l'url, plutôt que de nous renvoyé le pdf il peut envoyer le pdf à une autre url qui elle se chargerais du stockage
    > Une autre problème est que gotenberg n'a pas de système d'autorisation par défaut donc n'importe qui peut appeler l'url, donc si on veut le sécuriser il faudra bien configurer notre pare-feu ou le mettre dèrrière un proxy come ngnix avec un système d'autorisation

- **S3 - MiniO**
    > On.. tester une api `S3` en local via `MiniO` qui permet de mettre en place un serveur d'object storage qui va être compatible avec `S3` on.. l'utiliser en local pour simuler
    - Vu que quand on travaille avec un framework le système de stockage des fichiers à des niveaux d'abstraction ce qui permet en local de tester avec un système de fichier classique ensuite une fois en ligne on teste avec `S3`, cepandant dans certains on veut tester des fonctionnalités spécifiques et ne pas avoir forcement le même système de stockage de fichier en local et à distance ça peut poser certains problème 
    - Pour faire tourner `MiniO` en local on peut installer le `.exe` ou `docker` via `docker-compose.yml`
    docker compose up, puis on se rend sur `http://127.0.0.1:8900` on aura l'interface pour se connecter et on aura l'interface d'administration qui nous permet de gérer notre système d'objet storage
        > `buckets` des espaces de stockages
    - On crée un `bucket`, par défaut il est privé(donc les fichiers ne sont pas publiquement accessibles) mais on peut changer la visibilité via `Access Policy` en `Public`, pour tester on lui upload un fichier puis si on clique sur le fichier puis partager `Share` on aura un lien (on peut même avoir un lien temporaire)
    - Remarque pour ceux qui sont habitué à S3 est que minio utilie le nom du bucket dans l'url là ou dans le cas de Amazon et Aws on utilise un sous domaine donc il faudra faire attention à ça lorsqu'on va intéragir avec l'api (mais avec sylio il fait les 2)
        - En ex, on vas remplacer notre système de stockage local par ce minio au niveau de mon script
            - Dans le code php classique `image`, dépendance AWS (le S3 fait partie de cette libraire, le sdk d'amazon) :
                - `endpoint` le point d'entrée de notre object storage (api)
                - `credentials`, on se rend sur l'interface d'admin pour créer des identifiants (clé api) pour intéragir avec notre object storage via `A`
                - `use_path_style_endpoint` à `true` si on ne vas pas utilisé le système de sous domaine dans l'url mais le bucket sera la fin de l'url
                -- dans le adapter on met le nom du bucket qu'on vas utilisé
            - Dans `laravel`, dans `config/filesystemes.php` - `s3` on pourra modifier les variables d'environnement
    - Si on met le `bucket` en `Private` on aura plus accès à l'extérieur, par contre on pourra utiilisé le système de génération de lien temporaire, ex: 10s après l'affichage `image-2`
    - Si toute notre configuration fonctionne sur docker(ex: notre php fonctionne sur docker), dans la partie configuration il faudra `endpoint => 'http://minio:9000` nom du service car si on utilise le système de lien temporaire il va utilisé le `endpoint` comme nom d'hôte et du coup les liens signés ne vont pas fonctionné et quand on vas se rendre sur notre navigateur en tapant minio:9000 ça ne vas pas fonctionné car c'est une url qui fonctionne à l'intérieur du conteneur, dans ce cas on a 2 solutions (soit on donne l'accès à notre conteneur au réseau externe ou réseau de l'hôte et du coup ça nous permet de garder localhost:9000 ou soit il faudra changer le système de signature pour pouvoir remplacer par notre propre système qui pourra générer des signatures avec le bon nom d'hôte)
    Minio est véritable produits qu'on peut utiliser pour héberger un serveur S3 professionnel
    On peut aussi utiliser minio en ligne pour avoir un système d'object storage maison qu'on peut héberger nous même

 


Pourquoi j'ai l'erreur suivant lorsque j'exécute une commande Docker sur ma machine :

```
PS C:\Users\adamo\Documents\Web\Php> docker compose up           
[+] up 14/14
 ✔ Image mysql:8.0 Pulled                                                                                                  30.0s
[+] Building 60.1s (10/14)                                                                                                      
 => [internal] load local bake definitions                                                                                 0.0s
 => => reading from stdin 512B                                                                                             0.0s
 => [internal] load build definition from Dockerfile                                                                       0.6s
 => => transferring dockerfile: 1.11kB                                                                                     0.0s
 => [internal] load metadata for docker.io/library/php:8.3.30-apache-trixie                                                3.9s
 => [internal] load metadata for docker.io/library/composer:latest                                                         2.1s
 => [auth] library/composer:pull token for registry-1.docker.io                                                            0.0s
 => [auth] library/php:pull token for registry-1.docker.io                                                                 0.0s
 => [internal] load .dockerignore                                                                                          0.2s
 => => transferring context: 110B                                                                                          0.0s
 => [stage-0 1/6] FROM docker.io/library/php:8.3.30-apache-trixie@sha256:e1c7243a9fa8ab2996e1972800baa5d4874a5a1e67a9df3  18.2s
 => => resolve docker.io/library/php:8.3.30-apache-trixie@sha256:e1c7243a9fa8ab2996e1972800baa5d4874a5a1e67a9df34f2aa5748  0.1s
 => => sha256:d0d4ea2c39f41e96763dc561f014e878f9c3b7e1a13b897e77a7b1119988ee6c 889B / 889B                                 0.5s
 => => sha256:2a0b801d7f1e3d7b1d2dd45bf832c664bc23d3d66ff9d8d109f3b224ce9f78fd 243B / 243B                                 0.9s
 => => sha256:79b094a6a742b7fdc596f15854cb257b1311d40d230db3e29b41222b2dd333ba 248B / 248B                                 0.7s
 => => sha256:bd5f94b940435188be209dde1f683295851ae5ce9ea4f5b5dd9ceb511e0ca894 2.46kB / 2.46kB                             1.0s
 => => sha256:c9acb28d1f7020d8f94b61c24b781a837959cdc7fa878d4f15ef746df237f1c0 11.71MB / 11.71MB                           1.6s
 => => sha256:9f7cb9638f2e12c44aaf249c640506296dd0a6ca6b2e49bd2b9139e7f963a06d 486B / 486B                                 0.7s
 => => sha256:27b0fec9d44b5a409c6da0cb2c4ba39287b5b7c04542cebfa7f37b53dcebaa31 12.77MB / 12.77MB                           1.7s
 => => sha256:c32b51c9e3e908184961502dfbb02452fe42913ce5ab2837897bfac0927604e4 483B / 483B                                 0.4s
 => => sha256:cac4a54c06dfc039dccbf6901b77f09f00b5e05ae1e35f71dfb583b194f34156 430B / 430B                                 0.9s
 => => sha256:899cbc2fdb85666778ad13381bbb12b2ade6a9c537fa794cb22d40a887722d0b 4.23MB / 4.23MB                             1.6s
 => => sha256:a5f587e05427862542219f5f49fab984a5a449fb100c7eff120cc3f372f72ac2 225B / 225B                                 0.6s
 => => sha256:f7417fc69aeb1abfb52a71b35ffe493f50ca3ff41e13bd8ce993e487500336ff 117.84MB / 117.84MB                         9.0s
 => => sha256:a923b3cdaa21f3c6e30c9662c5be29400c6b6f28e913ffb7c714816ce30bc886 226B / 226B                                 0.7s
 => => sha256:3531af2bc2a9c8883754652783cf96207d53189db279c9637b7157d034de7ecd 29.78MB / 29.78MB                           2.8s
 => => extracting sha256:3531af2bc2a9c8883754652783cf96207d53189db279c9637b7157d034de7ecd                                  1.2s
 => => extracting sha256:a923b3cdaa21f3c6e30c9662c5be29400c6b6f28e913ffb7c714816ce30bc886                                  0.1s
 => => extracting sha256:f7417fc69aeb1abfb52a71b35ffe493f50ca3ff41e13bd8ce993e487500336ff                                  3.0s
 => => extracting sha256:a5f587e05427862542219f5f49fab984a5a449fb100c7eff120cc3f372f72ac2                                  0.1s
 => => extracting sha256:899cbc2fdb85666778ad13381bbb12b2ade6a9c537fa794cb22d40a887722d0b                                  0.4s
 => => extracting sha256:cac4a54c06dfc039dccbf6901b77f09f00b5e05ae1e35f71dfb583b194f34156                                  0.1s
 => => extracting sha256:c32b51c9e3e908184961502dfbb02452fe42913ce5ab2837897bfac0927604e4                                  0.1s
 => => extracting sha256:27b0fec9d44b5a409c6da0cb2c4ba39287b5b7c04542cebfa7f37b53dcebaa31                                  0.2s
 => => extracting sha256:9f7cb9638f2e12c44aaf249c640506296dd0a6ca6b2e49bd2b9139e7f963a06d                                  0.1s
 => => extracting sha256:c9acb28d1f7020d8f94b61c24b781a837959cdc7fa878d4f15ef746df237f1c0                                  0.4s
 => => extracting sha256:bd5f94b940435188be209dde1f683295851ae5ce9ea4f5b5dd9ceb511e0ca894                                  0.1s
 => => extracting sha256:79b094a6a742b7fdc596f15854cb257b1311d40d230db3e29b41222b2dd333ba                                  0.1s
 => => extracting sha256:2a0b801d7f1e3d7b1d2dd45bf832c664bc23d3d66ff9d8d109f3b224ce9f78fd                                  0.1s
 => => extracting sha256:d0d4ea2c39f41e96763dc561f014e878f9c3b7e1a13b897e77a7b1119988ee6c                                  0.1s
 => => extracting sha256:4f4fb700ef54461cfa02571ae0db9a0dc1e0cdb5577484a6d75e68dc38e8acc1                                  0.1s
 => CACHED FROM docker.io/library/composer:latest@sha256:5190d9b445add2fa26090108273cb1ef1e1af98175201c737b85b3c4f90fbf7c  0.2s
 => => resolve docker.io/library/composer:latest@sha256:5190d9b445add2fa26090108273cb1ef1e1af98175201c737b85b3c4f90fbf7c   0.1s
 => ERROR [stage-0 2/6] RUN apt-get update     && apt-get install -y curl zlib1g-dev g++ git libicu-dev zip libzip-dev    34.6s
------
 > [stage-0 2/6] RUN apt-get update     && apt-get install -y curl zlib1g-dev g++ git libicu-dev zip libzip-dev     && pecl install apcu     && docker-php-ext-install pdo pdo_mysql intl opcache     && docker-php-ext-enable apcu     && docker-php-ext-configure zip     && docker-php-ext-install zip:
21.88 Ign:1 http://deb.debian.org/debian trixie InRelease
22.06 Ign:2 http://deb.debian.org/debian trixie-updates InRelease
22.06 Ign:3 http://deb.debian.org/debian-security trixie-security InRelease
23.09 Ign:3 http://deb.debian.org/debian-security trixie-security InRelease
23.09 Ign:2 http://deb.debian.org/debian trixie-updates InRelease
23.10 Ign:1 http://deb.debian.org/debian trixie InRelease
25.10 Ign:1 http://deb.debian.org/debian trixie InRelease
25.10 Ign:2 http://deb.debian.org/debian trixie-updates InRelease
25.11 Ign:3 http://deb.debian.org/debian-security trixie-security InRelease
29.12 Err:3 http://deb.debian.org/debian-security trixie-security InRelease
29.12   Unable to connect to deb.debian.org:80:
29.12 Err:2 http://deb.debian.org/debian trixie-updates InRelease
29.12   Unable to connect to deb.debian.org:80:
29.13 Err:1 http://deb.debian.org/debian trixie InRelease
29.13   Could not connect to deb.debian.org:80 (199.232.82.132). - connect (111: Connection refused) Could not connect to deb.debian.org:80 (199.232.82.132). - connect (111: Connection refused)
29.13   Unable to connect to deb.debian.org:80:
29.13 Reading package lists...
29.15 W: Failed to fetch http://deb.debian.org/debian/dists/trixie/InRelease  Unable to connect to deb.debian.org:80:
29.15 W: Failed to fetch http://deb.debian.org/debian/dists/trixie-updates/InRelease  Unable to connect to deb.debian.org:80:
29.15 W: Failed to fetch http://deb.debian.org/debian-security/dists/trixie-security/InRelease  Unable to connect to deb.debian.org:80:
29.15 W: Some index files failed to download. They have been ignored, or old ones used instead.
29.16 Reading package lists...
29.17 Building dependency tree...
29.17 Reading state information...
29.17 Package git is not available, but is referred to by another package.
29.17 This may mean that the package is missing, has been obsoleted, or
29.17 is only available from another source
29.17 
29.17 E: Unable to locate package zlib1g-dev
29.17 E: Package 'git' has no installation candidate
29.17 E: Unable to locate package libicu-dev
29.17 E: Unable to locate package zip
29.17 E: Unable to locate package libzip-dev
------
Dockerfile:3

--------------------

   2 |     

   3 | >>> RUN apt-get update \

   4 | >>>     && apt-get install -y curl zlib1g-dev g++ git libicu-dev zip libzip-dev \

   5 | >>>     && pecl install apcu \

   6 | >>>     && docker-php-ext-install pdo pdo_mysql intl opcache \

   7 | >>>     && docker-php-ext-enable apcu \

   8 | >>>     && docker-php-ext-configure zip \

   9 | >>>     && docker-php-ext-install zip

  10 |     

--------------------

failed to solve: process "/bin/sh -c apt-get update     && apt-get install -y curl zlib1g-dev g++ git libicu-dev zip libzip-dev    && pecl install apcu     && docker-php-ext-install pdo pdo_mysql intl opcache     && docker-php-ext-enable apcu     && docker-php-ext-configure zip     && docker-php-ext-install zip" did not complete successfully: exit code: 100



View build details: docker-desktop://dashboard/build/default/default/sou460nvq1k0ewxjyeghepl55


What's next:
    Debug this Compose error with Gordon → docker ai "help me fix this compose error"
```







Ton `Dockerfile` n'est pas en cause : **le conteneur de build n'arrive pas à sortir sur Internet en HTTP (port 80)**.

## Ce que dit l'erreur

```
Could not connect to deb.debian.org:80 (199.232.82.132). - connect (111: Connection refused)
```

Deux choses importantes :

- La **résolution DNS a marché** (il a bien obtenu l'IP `199.232.82.132`, le CDN Fastly de Debian). Donc ce n'est pas un problème de DNS.
- La connexion TCP sur le port 80 est **activement refusée** (`111: Connection refused`), pas en timeout. Quelque chose entre ta machine et Internet coupe le trafic HTTP sortant du conteneur.

Résultat en cascade : `apt-get update` échoue mais **retourne quand même 0** (il affiche juste des `W: Failed to fetch`), donc le `&&` continue, et `apt-get install` ne trouve aucun paquet dans un index vide → `E: Unable to locate package zlib1g-dev` → **exit code 100** (le code d'erreur standard d'apt).

## Causes probables, par fréquence sur Windows

1. **Antivirus / suite de sécurité** (ESET, Kaspersky, Avast, Bitdefender…) avec un module « protection web » qui intercepte le port 80 et refuse le trafic venant de WSL2.
2. **VPN d'entreprise ou proxy** actif : Docker Desktop ne récupère pas automatiquement la config proxy pour les builds.
3. **Pile réseau WSL2 cassée** après une mise en veille / mise à jour Windows — classique, et réparé par un redémarrage.
4. **Pare-feu Windows ou règle réseau** bloquant le sortant HTTP depuis le vEthernet WSL.

## Diagnostic rapide

D'abord, confirme que ça n'a rien à voir avec ton projet :

```bash
docker run --rm debian:trixie apt-get update
```

Si ça échoue pareil, c'est bien le réseau Docker. Compare alors HTTP et HTTPS :

```bash
docker run --rm debian:trixie sh -c "apt-get install -y curl >/dev/null 2>&1; curl -sS -I http://deb.debian.org/ ; curl -sS -I https://deb.debian.org/"
```

(Si curl n'est pas installable faute d'index, teste juste depuis PowerShell : `curl.exe -I http://deb.debian.org/`.)

Si HTTPS passe et HTTP non → c'est le point 1 ou 2, et la solution 3 ci-dessous te débloque immédiatement.

## Solutions

**1. Redémarrer la pile WSL + Docker** (à tenter en premier, ça résout la majorité des cas) :

```bash
wsl --shutdown
```

Puis relance Docker Desktop et rebuild.

**2. Si tu es derrière un proxy d'entreprise** : Docker Desktop → *Settings* → *Resources* → *Proxies* → renseigne le proxy HTTP/HTTPS, puis *Apply & restart*.

**3. Contourner en passant les dépôts Debian en HTTPS.** Sur Debian trixie les sources sont au format deb822, dans `/etc/apt/sources.list.d/debian.sources`. Ajoute cette ligne dans ton `Dockerfile`, juste avant le `RUN apt-get update` :

```dockerfile
RUN sed -i 's|http://deb.debian.org|https://deb.debian.org|g' /etc/apt/sources.list.d/debian.sources
```

**4. Désactiver temporairement le filtrage web de ton antivirus** le temps du build, pour confirmer que c'est lui.

## Au passage, ton `RUN` mérite un durcissement

Pour que l'échec se produise à la bonne étape plutôt que de dégénérer en « paquet introuvable », et pour alléger l'image :

```dockerfile
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        curl zlib1g-dev g++ git libicu-dev zip libzip-dev; \
    pecl install apcu; \
    docker-php-ext-install pdo pdo_mysql intl opcache zip; \
    docker-php-ext-enable apcu; \
    rm -rf /var/lib/apt/lists/*
```

Note aussi que `docker-php-ext-configure zip` suivi de `docker-php-ext-install zip` est redondant sur PHP 8.3 : `docker-php-ext-install zip` suffit.













- Pour installer php, on télécharge le zip de php sur `php.net`, on déplace ses dossiers dans un dossier et on ajoute le chemin du fichier `php.exe` au path de mon système pour que ma machine puisse l'interprèter
    > Dans windows : Variable d'environnement - Modifier Path et rajouter le chemin du `php.exe`, on pourra exécuter php dans notre terminal, pour faire fonctionner php on a besoin de la dépendance Microsoft redistribuable C++ `VC` indiquer dans la documentation

- php-fig.org : Le standard pour php
- phpweekly.com : Les actualités de php

- **Package**
    > altorouter/altorouter : Un système de router pour php
    > vlucas/valitron : Un validateur pour php
    > phpmailer/phpmailer : Pour l'envoi d'email
    > erusev/parsedown : Parser Markdown
    > intervention/image : Pour l'upload d'image
    > guzzlehttp/guzzle : Pour faire des requêtes http
    > dompdf/dompdf, mpdf/mpdf : Pdf
    > twilio/sdk : Pour envoyer des SMS
    > vlucas/phpdotenv : Pour gérer les variables d'environnement
    > symfony/var-dumper : Pour le debogage
    > filp/whoops : Debug pour afficher les erreurs
    > fakerphp/faker : Pour créer de fausse enregistrement
    > phpunit/phpunit : Test php
    > spatie/phpunit-watcher : Permet d'observer le code et relancé les tests automatiquement
        > composer global require spatie/phpunit-watcher - phpunit-watcher watch - phpunit-watcher watch --filter=testUserCanLogin ou ./vendor/bin/phpunit-watcher.. si non gloable ou phpunit-watcher watch --color tests/
    > imagine/imagine : Permet de manipuler les images, utilise les librairies graphiques GD, Imagick ou Gmagick

    > test email : Pour tester l'envoi d'email
        > `Mailhog` casdoor.org : Dans ses releases
        > `Maildev` maildev.github.io : !! node
        > `Mailpit` mailpit.axllent.org : !! ses releases

- Sendmail : Permet d'envoyer des emails en local, on télécharge sendmail `.zip`
    > Configuration `sendmail.ini`
    ```conf
    smtp_serveur = smtp.gmail.com ; Celui de google
    smtp_port = 587
    auth_username = adamo.dp45@gmail.com
    auth_password= .. ; Dans compte gmail, paramètre, vérification en 2 étapes activé, puis faire un code application qu'on rentre ici
    ```
    > On configure le fichier `php.ini`
        > sendmail_path = Chemin de l'exécutable de sendmail `sendmail.exe`
        > sendmail_from = Celui qui envoi l'email



certificat SSL local
    https://curl.se/ca/cacert.pem
    curl.cainfo = "C:\certs\cacert.pem"
    openssl.cafile = "C:\certs\cacert.pem"
    

## Modules

**Meilisearch** - `meilisearch.com` - Un moteur de recherche open source et dispose d'un cloud payant
- ./bin/meilisearch : Pour télécharger l'executable on vas dans les releases `github.com/meilisearch/meilisearch/releases` ou le faire à partir de la documentation
    > Va crée la base de données dans un dossier `data.ms`, écoute sur le port `7700` et un dossier `dumps` quand on vas faire des dumps
        > Pour travailler avec la base de données, sur la documentation on a une partie `Quick start` - `Add documents` qui va permettre de communiquer avec l'api pour rajouter des informations
    > Nous offre une partie `visualisation` quand on n'est en mode `developpement` sur le port 7700
- Pour la recherche on appelle en `post` une url du genre `localhost:7700/indexes/movies/search`, indexes : Si on cible un index, movies : Nom de l'index, dans le body on peut mettre :
    > q : La recherche
    > filter : Permet de filter les résultats en fonctions d'une requête classique pour avoir quelque chose de plus précis, mais peut ralentir les performances
        > Par défaut meilisearch crée un index ou auncune donnée n'est filtrable ou organisable, donc pour modifier on a l'endpoint `localhost:7700/indexes/movies/settings`
    > facet : Afficher des résultats de requête avancés, nous donne une nouvelle cléf `facetDistribution` qui montre la distribution des enregistrement au sein de la facet
    > attributesToHighlight : Permet d'obtenir l'éffet de surlignement
    > attributesToCrop : Pour cropper des attributs du genre description
    > cropLength : Nombre de mots croper autour du mot qui correspond à la recherche
- Pour ajouter un document on n'a `localhost:7700/indexes/movies/documents` en lui envoyant un body en json, pour voir l'ensemble des tâches qui sont en cours on n'a `localhost:7700/tasks`
- Sécurité : Master password - Api Key
    > On réutilise la commande `./bin/meilisearch --master-key ZWOzZ1GL9CPChEXQmPLcU3B-4gGttFNu98S1P6xmJ60`, avec une master key notre point d'entrée sera sécurisé, pour l'appeler on vas utiliser dans les en tête un `Token Bearer`
    > On peut aller plus loin en créant des cléf d'api pour pouvoir exposer l'api directement à notre client sans qu'il n'utilise le token password mais pour en créer il faut être authentifié `localhost:7700/keys` - Par défaut va nous donner 2 cléfs, un public pour faire une recherche et l'autre admin qui a les même droit que le master password et qui va nous donner tous les autorisations pour les requêtes d'administration

- Installer meilisearch sur un système `Unix`
    > curl -L https://install.meilisearch.com | sh : Télécharger et installer le binaire officiel, cela place le binaire `meilisearch` dans notre dossier courant
        > sudo mv meilisearch /usr/local/bin/ : Pour le rendre exécutable
    > meilisearch --master-key 'MASTER_KEY' : Lancer meilisearch avec une master key
    > Exécuter en arrière-plan `systemd` Pour qu’il tourne en continu comme un service :
    > sudo nano /etc/systemd/system/meilisearch.service : Créer un fichier de service
        ```ini
        [Unit]
        Description=Meilisearch
        After=network.target
        [Service]
        User=www-data
        Group=www-data
        ExecStart=/usr/local/bin/meilisearch --master-key 'MASTER_KEY' --env production --http-addr '0.0.0.0:7700'
        Restart=always
        [Install]
        WantedBy=multi-user.target
        ```
    > sudo systemctl daemon-reload && sudo systemctl enable meilisearch && sudo systemctl start meilisearch : Pour recharger systemd et démarre le service
    > systemctl status meilisearch : Vérifier qu’il tourne
    > sudo ufw allow 7700/tcp : Si notre serveur est sur un VPS dédié, on ouvre le port `7700` dans notre pare-feu
















**Google OAuth 2.0** - Connexion via google avec le protocole OAuth 2.0 - Documentation `Google login Api` . Google Identity Platform . Guides . OAuth 2.0 Overview
- Etape 1 : Dans la documentation on clique sur `OAuth 2.0 for Server-side Web Apps` et on verra les différents étapes qui la première est le `client_id`, pour l'avoir il faut créer un nouveau projet dans la `Console Api de google` ensuite on crée des `Identifiants` - `ID Client OAuth`, il nous demandera d'abord de configurer `l'écran d'autorisation`, après avoir configurer on choisi le type d'application `Application Web` dans la partie `ID Client OAuth`, l'url de redirection est important, enfin on créer et on aura notre `Client_id` et `Client_secret`
- On revient dans la partie `OAuth 2.0 for Server-side Web Apps` de la documentation et on verra le paramètre `redirect_uri` qui est l'url de redirection, `scope` qui est la portée des informations qu'on veut sur l'utilisateur, Ex si je veux des infos sur le compte `Youtube` de l'utilisateur je cherche le scope, ici nous on veut l'email on vera la partie `Google Sign-In` sachant qu'on peut demander plusieurs infos en séparent par des espaces, `access_type` qui permet de spécifier le type de token que l'on recevra et les autres paramètres sont optionel

- Etape 2 : On nous dit qu'il faut utilisé ces différents paramètres et redirigé l'utilisateur grâce à une url qui ressemble à `https://accounts.google.com/o/oauth2/v2/auth?.`, il me redirige vers mon url en me donnant le code d'autorisation que je vais pouvoir échanger auprès de google pour obtenir un `access_token`

- Etape 3 : Google demande le concentement de l'utilisateur
- Etape 4 : On récupère la réponse $_GET['code']
- Etape 5 : On éhange le code d'autorisation pour un `refresh token` en appelant un url `https://www.googleapis.com/oauth2/v4/token` en `POST` avec le code d'autorisation et d'autres paramètres, après avoir réçu l'access_token on peut récupérer les informations sur l'utilisateur en appelant une url donnée avec l'entête `Authorization: Bearer access_token`, pour récupérer les informations de l'utilisateur on vas la partie `OpenID Connect` - `The Discovery document` de la documentation, on aura cet url `https://accounts.google.com/.well-known/openid-configuration` qui vas nous montré les url qui ont attré à l'oauth, et on aura le `userinfo_endpoint`

- On a aussi différents librairies qui nous permettent de faire tous ce processus, `google/apiclient` - `league-oauth2-client`

**Youtube Data Api** - On crée une application sur `console.cloud.google.com` et on active l'api `Youtube Data V3`, l'api fonctionne avec un système de quota
- Pour avoir les cléf d'api on clique sur `Gérer` de l'api youtube - Identifiants - On crée un identifiant
- Pour la documentation on clique sur `Documentation`
    > On appuie sur Guide - API YouTube Data v3, on aura deux possibilités - Ajouter des fonctionnalités YouTube à votre site et Rechercher du contenu
    > On vas dans `Guide d'implémentation` - Requête de recherche - Videos - search.list ou dans Reference - Search - list : Pour les recherche de vidéos
    > On appuie sur Php pour voir la librairie utilisée - `composer require google/apiclient`
- Quota :
    > Chaque projet a un quota journalier - *Par défaut, un projet YouTube API dispose de 10 000 unités de quota par jour renouvelées à minuit* - *Si on consomme plus, on dois demander une augmentation de quota à Google*
    > Chaque requête coûte un certain nombre d’unités
        > `videos.list` - 1 quota
        > `search.list` - 100 quota
        > `channels.list` - 1 quota
        > `playlistItems.list` - 1 quota
        > `subscriptions.list` - 1 quota
        > `liveBroadcasts.list` - 1 quota
    > Donc si on a 10000 unités par jour on peux faire 10000 requêtes `videos.list`, 100 recherches `search.list`
- Pour l'upload de vidéos sur youtube, on crée un identifiant `oauth`

**Stripe - Checkout** - `stripe.com/fr`
- On a 3 manière d'intégrer le système de paiement stripe
    > Lien de paiement : Utile si on a pas de site web, on peut envoyer un lien qui permettra à l'utilisateur de payer
    > Stripe element : Permet d'intégrer directement un formulaire sur notre site qui permet à l'utilisateur d'entrer ses informations bancaires
    > Checkout : Consiste à rediriger l'utilisateur vers un flow de paiement qui va être chez `stripe`
        > Lorsque l'utilisateur veut payer, il va cliquer sur un bouton paiement et automatiquement nous côté serveur on vas générer une session checkout, cette session on vas la récupérer et on vas pouvoir sauvegarder l'id et l'associé au panier, et ce qu'on surtout récupérer c'est une url qui permettra de rediriger l'utilisateur vers la session de paiement, une fois la session récupérer on vas renvoyer l'utilisateur vers le paiement ou il sera renvoyer sur l'interface de `stripe` dans lequel il va remplir ses informations, une fois fini l'utilisateur sera redirigé vers notre application mais le paiement ne sera pas encore pris en compte par notre serveur, on a un évènement `checkout.session.completed` qui vas être renvoyé dépuis `stripe` vers notre serveur à l'aide de système de webhooks et vas nous permettre de savoir que la transaction est complètement terminé
- composer require stripe/stripe-php : Pour intéragir avec l'api de `stripe`
- Documentation - `stripe checkout` - `stripe.com/fr/payments/checkout` - `produits` - `payments` - `checkout`
- Tableau de bord - `dashboard.stripe.com/acct_1SMo92ByCbgXLSUf/test/dashboard`
    > On a 2 environnements - `test` pour faire des paiement sans aucune limite et `production`..
    > Dans la partie `Développeurs` du tableau de bord
        > Pour avoir notre clé privée, on vas dans la partie `Développeurs` - `clés Api` et on retrouvera notre clé publique et clé secrète
        > On peut aussi avoir la version de l'api dans `Vue d'ensemble` - `Version de l'Api`
        > `Documentation de l'Api` - docs.stripe.com/api
        > Pour voir les paiements éffectuer et tous ce qui ses passé comme évènements `Développeurs` - `Paiements`

- Dans l'application
    > Sur la page de paiement, pour tester
        > Carte de test - `4242 4242 4242 4242`
        > Code postal - `93230`
        > CVC - `123`
    > Après paiement on n'est redirigé sur notre page `success.php` ou on pourrais dire tous c'est bien passé, mais notre soucis est que à aucun moment notre serveur est au courant que la session a fonctionné et que notre utilisateur a bien payé et ça se fais au travers du système de `webhooks` de stripe
    > Pour gérer les webhooks `Développeurs` - `Webhooks` - `Ajouter un endpoint` pour ajouter une url qui sera appelé par stripe lorsqu'un paiement a bien réussi, aussi on sélectionne les événements qu'on souhaite écouter, on peut spécifier la valeur de l'api qu'on veut utiliser et stripe enverra ces événements à notre url mais ne fonctionne pas en `localhost`, mais ce qu'on peut faire pour le test c'est d'utiliser la partie `Ajouter un écouteur local` qui sont des écouteurs qui vont fonctionner sur notre machine, on télécharge l'interface en ligne de commande et on tape dans notre terminal ou aussi `ngrok` pour le https
		> stripe login : Nous demande les informations qui correspondent à notre compte
		> stripe listen --forward-to "localhost:8000/webhook.php" : Pour faire le transfert des évènements vers notre webhook, lorsqu'il va avoir des paiements qui ont bien fonctionné plutôt que d'utiliser le système de webhook classique il va directement utiliser notre ordinateur pour renvoyer - `--forward-to` on forward sur le port 8000 et on vas chercher un fichier webhook.php
			> Après ça notre stripe sera connecté et il va nous donner un `secret` qui permet de vérifier les données qu'on vas reçevoir dans notre webhook, ce webhook on l'a crée dans le fichier `webhook.php`
        > On peut utiliser stripe pour manuellement trigger des évènements
            > stripe trigger checkout.session.completed --add checkout_session:metadata[cart_id]=234 : Permet d'appeler completed manuellement, `--add` pour avoir des données spéciales
            > stripe events resend evt_1CiPtv2eZvKYlo2CcUZsDcO6 : Si on veut relancer un évènement spécifique avec son id

**Paypal - Checkout** - `paypal.com/fr`
- On a 3 manière d'intégrer le système de paiement stripe
    > Advanced Checkout : On recolte sur notre site les informations bancaires qu'on va envoyé à paypal
    > Custom Checkout : Intégration plus personnalisé qui passe par `Braintree SDK`
    > Checkout : Consiste à rediriger l'utilisateur vers un flow de paiement qui va être chez paypal - Documentation [developer.paypal.com] - Docs - Online - Checkout
        > Pour résumé, on vas charger sur notre une partie javascript qui va permettre d'afficher le bouton de paiement paypal, l'utilisateur va cliqué sur ce bouton et sera redirigé sur paypal pour entrer ses informations et ensuite payé, automatiquement le paiement va être organisé et gérer par paypal et on vas être redirigé par sur notre site pour pouvoir affiché la confirmation du paiement et la partie paiement à déjà été faite sur paypal
        > Pour générer les clés d'api on se connecte à notre dashbord `developer.paypal.com/developper/accounts`
            > On crée ou utilise des comptes de test qui permette d'accéder à la version `sanbox` de paypal qui permet d'avoir des fonds illimités, on peut créer des comptes acheteurs ou vendeurs ensuite cliqué sur `voir/editer` le compte et dans la partie `Api Credentials` on n'aura les clés d'api du compte
        > Les étapes d'intégration
            > La première étape consiste à générer un bouton de paiement en appelant le `SDK` javascript qui au clic une popup s'ouvrira avec l'interface de paiement paypal et le site restera en arrière plan, une fois que l'utilisateur aura rentré ses informations et confirmé le paiement, la popup se fermera et la méthode présente dans le `onApprove` sera appelée - [developer.paypal.com] - Docs - Online - Checkout - PayPal - One timePayment, on utilisera un `intent=authorize` afin de ne pas instancier le paiement directement afin de pouvoir capturer le paiement côté serveur par la suite - Dans la méthode `ui` - `PaypalCheckout`
            > La deuxième étape étape consiste à capturer le paiement une fois que l'utilsateur a autorisé le paiement, on récupèrera un `Id` d'autorisation que l'on pourra utiliser afin de capturer le paiement en communiquant avec l'api de paypal en utilisant une librairie dépréciée par paypal mais continue de fonctionner, on peut aussi utiliser directement des appels à l'api avec `curl` - `developer.paypal.com/api/rest/requests` - Dans la méthode `handle` - `PaypalCheckout`
                > composer require paypal/paypal-checkout-sdk
        > Pour personnaliser les choses - [developer.paypal.com] - Docs - Online - Checkout - JavaScript SDK - Configure and customize your integration - Complete Reference

- Le paiement récurrent sur paypal est un mécanisme qui permet à un commerçant ou à une entreprise de prélever automatiquement un montant défini à intervalles réguliers sur le compte paypal d’un client, utile pour les abonnements, les services mensuels, les adhésions ou tout modèle basé sur des paiements périodiques et le client peut annuler l’abonnement à tout moment depuis son compte

- **Open Graph** - Protocole développé par facebook qui permet d'ajouter des métadonnées dans le <head> d'une page web pour améliorer son affichage lorsqu'elle est partagée sur les réseaux sociaux
    > Personnaliser le titre, la description, l'image et d'autres informations - Optimiser le visuel des liens partagés pour qu'ils attirent plus de clics - Améliorer le SEO social de notre site
    > Dans <meta property=> :
        > og:title : Le titre affiché sur les réseaux sociaux
        > og:description : La description du lien
        > og:image : L’image d’aperçu
        > og:url : L’URL canonique pour éviter les doublons
        > og:type : Le type de contenu website, article, video..
        > article:author : Nom de l’auteur
        > article:published_time : Date de publication

- **Xdebug** - `xdebug.org` - Installer l'extension xdebug dans notre php ou l'extension php debug sur vscode
    > Vscode - Debug - On appuie sur `créer un fichier launch.json` qui permettra d'indiquer comment lançer le debugeur, créer un dossier `.vscode`, on verra le port sur lequel xdebug démarre dans le fichier `launch.json`
    > Pour le faire fonctionner :
        > On met des points d'arrêts et ensuite on lançe notre configuration en cliquant sur `Démarrer le débogage` dans la sidebar de gauche
    > Linux `sudo apt install php-xdebug`
    > Windows : Télécharger la DLL compatible avec notre version PHP `xdebug.org/download`
        > Ajouter dans `php.ini`
        ```ini
        zend_extension="C:\chemin\vers\php_xdebug.dll"
        [Xdebug]
        zend_extension=xdebug.so; -- Ou xdebug.dll sur Windows
        xdebug.mode=debug; -- Pour le débogage interactif
        xdebug.start_with_request=yes; -- Démarre le debug automatiquement
        xdebug.client_host=127.0.0.1; -- Ton IDE
        xdebug.client_port=9003; -- Port utilisé
        xdebug.log=/tmp/xdebug.log; -- Optionnel : journalisation
        ```
    > Profilage et traces pour analyser les performances, xdebug générera des fichiers `.cachegrind` qu'on pourra ouvrir avec `QCacheGrind`, `KCacheGrind`, `Webgrind`
        ```ini
        xdebug.mode=profile
        xdebug.output_dir=/tmp
        ```

- **php.ini** - Configuration de php
    > memory_limit = 128M : Permet de définir la limite de mémoire pour les scripts php
    > upload_max_filesize = 20M : Taille maximale des fichiers uploadés
    > post_max_size = 25M : Taille maximale des données en `post`
    > max_input_vars = 1000 : Taille maximale des fichiers uploadés
    > max_execution_time = 30 : Le temps maximum d'exécution d'un script en secondes
    > max_input_time = 60 : Le temps maximum pour traiter une requête input
    > date.timezone = "Europe/Paris" : Permet de définir le fuseau horaire

    > display_errors = Off : Pour activer de la sortie des erreurs
    > log_errors = On
    > error_log = /var/log/errors.log : Le fichier où les erreurs sont enregistrées
    > error_reporting = E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED : Niveau des erreurs à afficher ou enregistrer
    > log_errors_max_len = 1024 : Pour définir la taille maximale des logs d'erreur

    > file_uploads = On : Permet le téléchargement de fichiers
    > max_file_uploads = 10 : Nombre maximum de fichiers pouvant être uploadés simultanément
    > upload_tmp_dir = "/tmp" : L'emplacement temporaire pour les fichiers uploadés

    > cli_server.color = On : Pour activer le serveur intégré `cli` pour le développement
    > short_open_tag = Off : Pour activer ou désactiver les raccourcis pour les tags courts PHP `<?` au lieu de `<?php`
    > default_charset = "UTF-8" : Permet de définir l'encodage par défaut des fichiers
    > auto_prepend_file = "" : Le fichier par défaut inclus avant chaque script
    > auto_append_file = "" : Le fichier par défaut inclus après chaque script

    > mbstring.internal_encoding = UTF-8 : Pour définir l'encodage interne
    > mbstring.detect_order = auto : Permet ou non la détection automatique de l'encodage
    > mbstring.language = neutral : Pour définir le langage des erreurs

    > sendmail_path = "/usr/sbin/sendmail -t -i" : Le chemin de l'agent de transfert de mail
    > smtp_port = 25 : Le port du serveur `smtp`
    > sendmail_from = "webmaster@example.com" : L'adresse par défaut pour le champ `From` des emails

    > realpath_cache_size = 4096K : Pour activer la mise en cache des chemins
    > realpath_cache_ttl = 120 : La durée de vie des chemins en cache
    > zend.exception_depth = 10 : La limite de la profondeur des appels récursifs

    > Extensions
        > extension=curl
        > extension=ftp
        > extension=fileinfo
        > extension=gd
        > extension=mbstring
        > extension=mysqli
        > extension=openssl : Permet à composer de télécharger les dépendances
        > extension=pdo_mysql
        > extension=pdo_sqlite
        > extension=sodium
        > extension=zip : Permet à composer de télécharger les librairies
        > zend_extension=opcache

    > Session
        > session.use_cookies = 1 
        > session.cookie_secure = 1 : Mode de cookies pour la session
        > session.use_only_cookies = 1
        > session.name = PHPSESSID
        > session.cookie_httponly = 1
        > session.cookie_samesite = lax 
        > session.cookie_lifetime = 0
        > session.gc_maxlifetime = 1440 : La durée de vie d'une session en secondes
        > session.save_path = "/var/lib/php/sessions" : L'emplacement des fichiers de session
        > session.gc_probability = 1 : Pour nettoyer des sessions expirées
        > session.gc_divisor = 1000

    > Opcache - On active l'ext zend_extension=opcache
        > opcache.enable=1 : Pour activer opcache pour de meilleures performances
        > opcache.memory_consumption=128
        > opcache.interned_strings_buffer=8
        > opcache.max_accelerated_files=10000
        > opcache.validate_timestamps=1
        > opcache.revalidate_freq=2 : Le temps de validation du cache en seconde





**Sécurity** - La sécurité des applications web
- Des spécifications de sécurité web
    > cheatsheetseries.owasp.org
    > owasp.org/www-community/attacks
















**Typesence** `typesense.org` - Un moteur de recherche gloable, le principe est qu'on vas crée une collection qu'on vas remplir d'information et on pouvoir faire une requête pour obtenir des résultats qui correspondent à une recherche
Installation via la documentation
- Pour l'installation on a une version `cloud` qui est le service qu'il offre qui est payant et une version `open source` qu'on va pouvoir héberger chez nous
- Pour l'authentification on n'a pas un système classique comme une base de données mais une clé d'api `apikey` pour contacter l'api pour récupérer des informations ou en rajoutés, avec la commande on n'a des drapeaux `--data-dir` le chemin de pour les données, `--api-key` la clé d'api et si on utilise le système de service on peut utiliser le fichier de configuration `typesense-server.ini`
- Par défaut quand typesence démarre sur le port `8108`, ensuite il va faudra créer une collection qui est comme table dans une base de données avec l'url en `POST: /collections` on lui donne un `name` puis un ensemble de champs `fields`.. et aussi passer au niveau des en tête la clé d'api `x-typesense-api-key`
    > Dans la création de collection..
        > `facet` est comme un index qui va permettre de filtrer les données avec le param `filter_by` de la recherche
        > `default_sorting_field` le champ utilisé pour l'organisation
- Après avoir crée la collection on vas pouvoir créer un `document` en lui envoyant un objet json qui va contenir l'ensemble de nos informations sur l'url `POST: /collections/nomcollection/documents`
- Pour récupérer un document `GET: /collections/nomcollection/documents/{id}`
- Pour supprimer un document `DELETE: /collections/nomcollection/documents/{id}`
- Pour la partie recherche `GET: /collections/nomcollection/documents/search` on peut lui passe un query parmas et d'autres paramètres pour indiquer ce qu'on recherche, nous donne les résultats avec un score donc le mot exacte sera plus en avant et a la possibilité de voir des mots qui sont proches et renvoyés les résultats
    > `q` pour rechercher et on doit spécifier dans quels champs on veut rechercher les informations avec le param query_by et `*` va renvoyer tous les résultats
    > `query_by` les champs utilisés pour la recherche
    > `max_htis` permet de définir le nombre de résultats qu'on souhaite, par défaut 500
    > `prefix` permet de préciser que le dernier mot n'est pas forcement un mot complet donc si quelqu'un commence à tapé un mot on considère que c'est un début de mot, par défaut true
    > `filter_by` permet de filtrer ex `online:=false && categories:["test1"]`
        > `:=` recherche exacte et on ne peut pas le faire sur un champ qui n'est pas une `facet`
        > `:` recherche partiel dans ce cas il cherchera que ce qui correspond à ce mot clé
        > `:<=` doc..
    > `sort_by` par défaut il organise d'abord par la pertinance du mot et ensuite par le champ qui a été définie dans `default_sorting_field`
    > `page` permet de spécifier la page qu'on veut et vas en accord avec `per_page` qui est le nombre de résultats affichés et il est différents du `max_htis` qui est le nombre de résultat globale
    > `per_page` le nombre de résultat par page
    > `group_by` permet de grouper
    > `group_limit` doc..
    > `include_fields` & `exclude_fields` permet d'inclure ou exclure des champs dans la partie résultat mais pas dans la recherche, on utilise un
    > Par défaut quand il nous renvoi les résultats il spécifie ou il a trouvé les mots dans le contenu grâce à clé `highlights` qui va contenir les mises en avant des mots
        > `highlight_full_fields` permet d'afficher le highlight dans le champ complet
        > `highlight_affix_num_tokens` le nombre de mot qu'on veut autour de notre highlight
        > `snippet_threshold` permet de renvoyer tous le contenu si on n'a une chaîne de caractère trop petite
    > `drop_tokens_threshold` permet de supprimer des mots clés dans la recherche
    > `typo_tokens_threshold` permet d'élargir la recherche s'il n'y a pas de résultat
    > `pinned_hits` permet de mettre des résultats en avant
    > `hidden_hits` permet de cacher des résultats
    > `facet_by` permet de lister les champs qu'on veut organiser par facet et donne des choses en plus comme le `facet_counts` qui est comme un groupeby va nous donné le nombre de résultats qui sont associés à chaque valeur de notre facet
    > `max_facet_values` doc..
    > `facet_query` doc..
    > `num_typos` permet de spécifier le nombre d'erreur qui peut être faite

- Si on veut distribuer `typesence` on peut utiliser un système de cluster, doc..
- On n'a aussi des librairies pour intéragir avec le client de `typesence`, doc..
- Pour remplir la collection on peut se connecté à notre base de données et pour chacun des résultats on crée un document en lui envoyant du json
- Pour démarrer le serveur typesence sur `wsl`
    > sudo /usr/bin/./typesense-server --config=/etc/typesense/typesense-server.ini

**Algolia** algolia.com - **Elasticsearch** elastic.co : Alternative











**Composer** - Le gestionnaire des dépendances pour PHP

- Le fichier `composer.json` est le cœur de composer, il contient les dépendances nécessaires à votre projet, ainsi que des métadonnées comme le nom, l'auteur et la version
- Le fichier `composer.lock` verrouille les versions exactes des dépendances installées, il garantit que toutes les installations futures utiliseront exactement les mêmes versions, évitant les problèmes d'incompatibilité

- composer --version
- composer init : Initialiser composer, `-n` pour éviter les questions
- composer install : Installer les dépendances
    > `--no-dev` : Exclure les dépendances de développement

- composer require vendor/package:^version : Installer une dépendance
- composer require phpunit/phpunit --dev : Ajouter une dépendance uniquement pour le développement
- composer update : Mettre à jour les dépendances
    > `--dev` : Mettre à jour uniquement les dépendances de développement
- composer update vendor/package : Mettre à jour une dépendance
    > `--with-dependencies` : Met à jour aussi les dépendances des dépendances
    > `--no-dev` : Ignore les dépendances définies pour le développement
    > `--lock` : Met à jour uniquement le fichier `composer.lock`
- composer self-update : Met à jour composer lui-même
- composer remove vendor/package : Supprimer une dépendance
- composer show : Afficher les dépendances installées
    > `--tree` : Affiche un arbre des dépendances
    > `--installed` : Limite l'affichage aux packages installés

- composer dump-autoload : Pour générer l'autoloader pour inclure automatiquement nos classes et dépendances
    > `--optimize` : Optimise pour la production
    > `--classmap-authoritative` : Ne charge que les classes de la classmap

- composer global require phpunit/phpunit : Installer les dépendances de manière globales
- composer run-script test : Ajouter des scripts dans la partie scripts de `composer.json` et ensuite les exécuter
- composer clear-cache : Vider le cache de composer

- composer require vendor/package --with-all-dependencies : Utiliser l'option `--with-all-dependencies` pour mettre à jour toutes les dépendances liées, car des bibliothèques nécessitent des versions incompatibles de la même dépendance
- composer install --ignore-platform-reqs : Quand composer refuse d’installer une dépendance, car elle nécessite une version différente de PHP, utiliser l’option `--ignore-platform-reqs` *mais attention aux problèmes d'exécution*

- composer audit : Vérifier les vulnérabilités pour mieux sécuriser les dépendances
- composer validate : Valider le fichier composer.json
    > `--strict` : Échoue si des avertissements sont présents
    > `--no-check-all` : Ignore les validations supplémentaires

- composer fund : Affiche les options de financement pour les dépendances
- composer licenses : Affiche les licences des dépendances
- composer archive --format=zip --dir=build : Créer une archive zip du projet
- composer diagnose : Analyser les problèmes potentiels
- composer outdated : Affiche les dépendances avec des versions plus récentes disponibles
    > `--direct` : Limite l’affichage aux dépendances directes
    > `--minor-only` : Affiche uniquement les mises à jour mineures

- composer create-project laravel/laravel my-project : Créer un nouveau projet à partir d’un package
    > `--prefer-dist` : Télécharger les archives au lieu du dépôt Git

- **Options générales**
    > `--no-dev` : Ignore les dépendances définies pour le développement
    > `--no-progress` : Désactive la barre de progression
    > `--no-scripts` : N'exécute pas les scripts après une action
    > `--dry-run` : Montre les changements sans les appliquer
    > `--verbose (-v)` : Affiche des informations détaillées
        > `-v` : Détail léger
        > `-vv` : Détail moyen
        > `-vvv` : Détail complet

- composer config --global github-oauth.github.com <token>  : Configurer composer avec notre token GitHub

- Pour publier un package php sur composer ça nécessite de l'héberger sur `packagist`, on héberge le package sur github et on crée un compte sur Packagist pour publier notre package











- **Security**
    > Le principe de la sécurité des informations, on a plusieurs approche qui sont le `Hachage`, `Chiffrement` et `Signature`
        > Le `Hachage` un algorithme qui permet de transformer des données mais elle n'est pas reversible, on ne peut pas faire le chemin inverse
            > Spécificités : Peu de collision pour ne pas donnée des indices sur la chaîne de caractère qui a été utiliser en entrée, Taille fixe !! sur la taille de la chaîne de caractère original
            > Utilité : Vérifier l'intégrité d'un fichier, vérifier un mot de passe
        > Le `Chiffrement` permet de faire une transformation qui vas être reversible qui est le déchiffrement
            > Spécificités : Réversible, Utilise des clefs(symétrique: clé à la fois pour le chiffrement et le déchiffrement ou asymétrique: une clé pour faire le chiffrement dans un sens et une clé pour faire le déchiffrement dans l'autre sens)
            > Utilité : Sécuriser le transfert d'informations(HTTPS), sauvegarder des fichiers sensibles
        > La `Signature` combine les 2 approches
            > Utilité : Vérifier l'origine d'un message, ne chiffre pas l'information 
    > Le hash des mots de passe
        > dans node on a le package bcrypt, dans php..
    > Les injections sql qui le principe est d'exploiter la manière qu'à un site web de généner les requêtes sql pour injecter un code malicieux :: requête préparer
        > `sqlmap` un outil qui permet de savoir si notre application est sensible..
    > La faille XSS l'objectif est de faire exécuter un script arbitraire à un site web :: échapper les caractères qui correspondent à des éléments html au niveau de notre affichage
        > `XSStrike` !!
    > Attaque CSRF .. le principe est de faire faire à l'utilisateur une action sur un site particulier depuis un site tiers :: bien configurer les cookies `SameSite`.. ou Token csrf activé par défaut dans le cadre des framework
    > Envoi de fichiers malicieux qui affecte surtout les applications php : Validerles fichiers envoyer sur notre serveur, aussi on peut modifier la configuration du serveur via un fichier `.htaccess` qui va permettre de changer les règles respectés par apache pour un dossier particulier
    > Attaque temporelles : Utile pour la partie connexion, on met un message générique `Identifiants invalide` pour ne pas donné d'indication, aussi le temps de reponse de notre serveur peut donner des indications donc même s'il échoue on hash le mot de passe pour avoir à peut prêt les mêmes temps de réponse
    > Limiter le token grabbing, le principe est de volé les jetons d'authentification d'un utilisateur pour se faire passer pour lui (cookie ou données dans le localStorage) :: quelqu'un peut m'envoyer un executable et quand je vais l'installer le hacker aspire auto mes cookies et pourra se faire passer pour moi sur les différents sites

- **Mjml** `mjml.io` - Permet de créer des emails responsive via une une syntaxe alternative et compatible pour tous clients mail
    > npm install mjml
    > ./node_modules/.bin/mjml mjml.mjml -o index.html : Pour le convertir en html, `--watch` !! le watcher, `-o index.html` !! définir le nom de fichier de sortie
    > On peut étendre le `mjml` pour rajouter de nouvelle balise si besoin


    > Va fonctionner avec un système de section donc chaque bloc doit contenir une section puis des colonnes
    > Sur la documentation la partie `Components` contient toutes les balises qu'on peut mettre dans le `head`, `body`..
    > Les attributs ont une valeur par défaut comme le `align` à `center`..


- `Maizzle` comme mjml basé sur tailwind, plus proche du html standard



Package paypal/paypal-checkout-sdk is abandoned, you should avoid using it. Use paypal/paypal-server-sdk instead.
Package paypal/paypalhttp is abandoned, you should avoid using it. No replacement was suggested.







Pour permettre aux utilisateurs de **télécharger des fichiers** dans ton application web, tu as 3 solutions possibles selon ton architecture.
Voici un guide clair et complet 👇

---

# 🎯 **Objectif**

👉 L’utilisateur clique → télécharge un fichier (image, PDF, ZIP, vidéos, documents…).

Cette fonctionnalité fonctionne de deux manières :

1. **Fichiers statiques** (déjà présents sur ton serveur)
2. **Fichiers dynamiques** (générés à la demande, ou stockés en base / S3 / stockage privé)

Je te montre les deux.

---

# ✅ 1. Téléchargement simple (fichier statique)

### **HTML**

```html
<a href="/uploads/monfichier.pdf" download>Télécharger le fichier</a>
```

💡 L’attribut `download` force le navigateur à **télécharger**, au lieu d’ouvrir dans un nouvel onglet.

### **Serveur**

Place tes fichiers dans un dossier public, ex :

```
/public/uploads/monfichier.pdf
```

**Fonctionne pour :** Apache, Nginx, Node static, Laravel public/, Symfony public/, etc.

---

# ✅ 2. Téléchargement via un route / API (fichiers protégés)

Si les fichiers ne doivent pas être publics (ex : documents d’un utilisateur), tu dois passer par ton backend.

---

## ⭐ Exemple Node.js (Express)

```js
app.get('/download/:fichier', (req, res) => {
  const filePath = `./private/${req.params.fichier}`;
  res.download(filePath);
});
```

HTML :

```html
<a href="/download/document.pdf">Télécharger</a>
```

---

## ⭐ Exemple PHP natif

```php
$file = "private/" . $_GET['file'];

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="'.basename($file).'"');
readfile($file);
exit;
```

---

## ⭐ Exemple Laravel

```php
Route::get('/download/{file}', function ($file) {
    return response()->download(storage_path('app/private/'.$file));
});
```

---

## ⭐ Exemple Symfony

```php
use Symfony\Component\HttpFoundation\BinaryFileResponse;

return new BinaryFileResponse('/path/to/private/'.$filename);
```

---

# ✅ 3. Téléchargement depuis un stockage externe (S3, Cloud, CDN)

### Exemple Amazon S3 (presigned URL)

```js
const url = s3.getSignedUrl('getObject', {
  Bucket: "mon-bucket",
  Key: "dossier/fichier.pdf",
  Expires: 60 // secondes
});

res.json({ url });
```

Dans le frontend :

```js
window.location = data.url;
```

➡️ Avantages :

* le fichier reste privé
* tu ne le stockes pas sur ton serveur
* accès limité dans le temps

---

# ✅ 4. Téléchargement généré dynamiquement (PDF, ZIP…)

### Exemple : générer un PDF et le forcer en téléchargement

```js
res.setHeader('Content-Type', 'application/pdf');
res.setHeader('Content-Disposition', 'attachment; filename="rapport.pdf"');
res.send(monPDF);
```

---

# 📦 Si tu veux permettre aux utilisateurs d’**uploader ET télécharger**

Tu fais généralement ceci :

1. Formulaire Upload → sauvegarde fichier (public ou privé)
2. En base de données → tu stockes le nom + chemin
3. Route Download → sert le fichier en fonction de l’utilisateur

Je peux te donner un modèle complet.

---

# 🔒 Sécurité importante

* **Ne jamais télécharger un fichier via un nom envoyé directement par l’utilisateur.**
* Vérifie toujours que le fichier appartient à l’utilisateur (si privé)
* N’autorise pas `../` dans les noms de fichiers
* Mets un type MIME correct

---

# 🎁 Je peux te faire un exemple complet si tu me dis :

📌 Ton stack :

* **Node / PHP / Laravel / Symfony / Python / Go ?**
* Tes fichiers sont **publics** ou **privés** ?
* Tu veux un système style **Google Drive**, ou juste un **lien de téléchargement** ?

Donne-moi ces infos et je te génère un code complet prêt à l’emploi.










Voici une **implémentation complète** pour gérer **à la fois les fichiers publics et privés** dans une application web, avec une architecture propre, sécurisée et compatible avec tout backend (PHP / Laravel / Symfony / Node / etc.).

Je te fournis d’abord la logique générale, puis **deux versions** :

* ⭐ **Version simple (fichiers publics dans /public)**
* 🔒 **Version sécurisée (fichiers privés + contrôles d’accès)**

---

# ✔️ 1. Organisation recommandée

```
/public/uploads/           ← fichiers publics, accessibles directement
/storage/private/         ← fichiers privés, NON accessibles directement
```

📌 L’idée :

* Les fichiers *publics* sont servis par le serveur web (Nginx, Apache…).
* Les fichiers *privés* passent **toujours** par une route backend qui vérifie les permissions avant de les envoyer.

---

# ✔️ 2. PARTIE 1 — Gestion des fichiers **publics**

## 📁 Structure

```
/public/uploads/
```

Tous les fichiers dans ce dossier seront accessibles via une URL :

```
https://monapp.com/uploads/fichier.pdf
```

### ➤ HTML (téléchargement)

```html
<a href="/uploads/monfichier.pdf" download>Télécharger</a>
```

### ➤ Avantages

* Très simple
* Très rapide
* Pas de charge serveur

### ➤ Inconvénients

❗ Impossible de protéger les fichiers → tout le monde peut les voir.

---

# ✔️ 3. PARTIE 2 — Gestion des fichiers **privés** (sécurisés)

Les fichiers sont placés **hors du dossier public**.

## 📁 Structure

```
/storage/private/
    dossier1/
    dossier2/
```

Et tu mets seulement le **nom du fichier en base de données**, pas le chemin complet.

---

# 🔐 4. Route “Download sécurisé”

Je te fournis la version PHP, Laravel, Symfony, et Node.js.

---

# ⭐ Option A — **Node.js (Express)**

### Download sécurisé

```js
import path from "path";
import fs from "fs";

app.get("/download/:file", (req, res) => {
  const file = req.params.file;

  // Empêche les accès du type ../
  if (file.includes("..")) return res.status(400).send("Invalid file");

  const filePath = path.join("storage/private/", file);

  if (!fs.existsSync(filePath)) {
    return res.status(404).send("File not found");
  }

  // Exemple : vérifier un utilisateur connecté
  if (!req.user) {
    return res.status(403).send("Unauthorized");
  }

  res.download(filePath, file);
});
```

### HTML

```html
<a href="/download/secret.pdf">Télécharger</a>
```

---

# ⭐ Option B — **PHP natif**

```php
<?php
$filename = $_GET["file"];

if (str_contains($filename, "..")) {
    die("Invalid file");
}

$path = __DIR__ . "/storage/private/" . $filename;

if (!file_exists($path)) die("Not found");

// (ajoute ici ta logique de permission utilisateur)

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"$filename\"");
readfile($path);
exit;
```

---

# ⭐ Option C — **Laravel**

### Route

```php
Route::get('/download/{file}', function ($file) {

    abort_if(str_contains($file, '..'), 400);

    $path = storage_path("app/private/" . $file);

    abort_unless(file_exists($path), 404);

    // Exemple de permission :
    if (!auth()->check()) abort(403);

    return response()->download($path);
});
```

### Stockage

```
storage/app/private/
```

---

# ⭐ Option D — **Symfony**

### Controller

```php
use Symfony\Component\HttpFoundation\BinaryFileResponse;

public function download(string $file): BinaryFileResponse
{
    if (str_contains($file, "..")) {
        throw $this->createAccessDeniedException();
    }

    $path = "/var/www/storage/private/" . $file;

    if (!file_exists($path)) {
        throw $this->createNotFoundException();
    }

    // Ex: accès réservé aux utilisateurs connectés
    if (!$this->isGranted('ROLE_USER')) {
        throw $this->createAccessDeniedException();
    }

    return new BinaryFileResponse($path);
}
```

---

# ✔️ 5. Comment uploader un fichier **public ou privé**

### HTML

```html
<form action="/upload" method="POST" enctype="multipart/form-data">
  <input type="file" name="document" />
  <select name="visibility">
    <option value="public">Public</option>
    <option value="private">Privé</option>
  </select>
  <button>Envoyer</button>
</form>
```

### Logique backend (pseudo-code)

```php
if ($visibility == "public") {
    move_uploaded_file($_FILES["document"], "public/uploads/" . $filename);
} else {
    move_uploaded_file($_FILES["document"], "storage/private/" . $filename);
}

// Stocker en base
INSERT INTO files (filename, visibility) VALUES (?, ?)
```

---

# ✔️ 6. Résumé

| Type de fichier | Où stocker ?        | Comment télécharger ?        | Sécurité               |
| --------------- | ------------------- | ---------------------------- | ---------------------- |
| **Public**      | `/public/uploads/`  | `<a download>`               | ❌ Aucune               |
| **Privé**       | `/storage/private/` | via route `/download/{file}` | ✔ Vérifier permissions |

---

# 🎁 Tu veux que je te génère :

📌 un **système complet** (upload + autorisation + affichage + gestion DB) ?
📌 un **exemple adapté à ton stack exact** (Laravel, PHP, Node, Symfony, Vue, React, HTMX…) ?

Dis-moi juste ton environnement et je te l’écris clé en main.











**Rector** - Permet de réorganiser du code de manière automatique avec un ensemble de règle
- composer require rector/rector --dev
- ./vendor/bin/rector : Va crée le fichier de configuration de rector
- On a un ensemble de règle qui sont fourni dans la documentation github - `Explore Rector Rules`
- ./vendor/bin/rector process --dry-run : Permet de réorganiser le code et `--dry-run` pour ne pas écrire les fichiers, `--clear-cache` par défaut il y'a un cache qui se mémorise les informations 
    > ./vendor/bin/rector process : Pour faire les modifications
- On ne doit pas faire trop confiance à l'outil car si on injecte une variable grâce à l'injection de dépendance il va appliqué des règles qui ne correspondent pas
- On peut définir des `set` de règle qui va permettre de migré l'ensemble de notre code avec les conventions offerte par la version de php
- Les règles
    > `CodeQuality` permet d'assurer une meilleur qualité de code en réorganisant des choses qui ont été mal écrite
    > `PropertyAssignToConstructorPromotionRector` permet de faire de la promotion dans le constructeur
- On peut écrire nos propre règles

rector utilise en interne `php parser` qui est capable de lire du code php et le convertir en arbre `ast` qui est ensemble de noeud qui vont permettre de représenté notre code



**Rector** - Permet de réorganiser du code de manière automatique avec un ensemble de règle
- composer require rector/rector --dev
- ./vendor/bin/rector : Va crée le fichier de configuration de rector
- On a un ensemble de règle qui sont fourni dans la documentation github - `Explore Rector Rules`
- ./vendor/bin/rector process --dry-run : Permet de réorganiser le code et `--dry-run` pour ne pas écrire les fichiers
    > ./vendor/bin/rector process : Pour faire les modifications









- league/commonmark league/html-to-markdown : Librairie pour markdown



phpinfo()


**Cache**

- Le cache `http` navigateur

- Les navigateurs ont la capacité de mettre en cache des informations pour les réaffichés plus tard, pour gérér ce système de cache on a plusieurs solutions
    > Sol 1 : En utilisant les expirations, on vas indiqué à notre serveur web `nginx` ou `apache` que lorsqu'il délivre une ressource comme une image ou css va donné une en-tête pour indiquer quand le fichier va expiré et pour invalider ce cache on met en place une chaine de caractère que l'on va changé pour changer le nom du fichier
    > Sol 2 : On peut mettre en cache notre site comme la page d'accueil pour ça on utilise un système de cache différent qui va être invalidé par une requête serveur - les en-têtes `Etag` ou `Last-Modified`








pathinfo — Retourne des informations sur un chemin système







**Permissions** - Un système de permission avancé en se basant sur le `voter` de symfony, le principe est d'avoir une class `Voter` qui a 2 méthodes, une première pour indiquer si on on supporte le vote et une deuxième pour voter, si on demande si l'utilisateur à le droit d'éditer un article là automatiquement tous les voters de notre application vont avoir leur méthode `supports` qui va être déclanché et ils vont dire si oui ou non ils votent pour cette permission ensuite tous les voters vont voter et retourner true ou false suivant que la permission est donné ou non, une fois que ces votes on été faites il y'a un système de réconciliation et là on a différente politique
    > La 1ère : Si un des voters a voté oui on donne la permission même si les autres ont voté non
    > La 2ème : Si un des voters a voté non on ne donné pas la permission même si tous les autres ont voté oui
    > La 3ème : Si la majorité des voters ont voté oui on donne la permission

Dans `src/Permission` et `tests/PermissionTest.php`






















str_starts_with('PERM_CREATE_USER', 'PERM_'); // true - sert à vérifier si une chaîne de caractères commence par un mot donné

composer require kwn/number-to-words : un utilitaire PHP qui transforme facilement les valeurs numériques en leurs équivalents en toutes lettres. Convertissez sans effort des nombres, comme 123, en formats expressifs et lisibles tels que « cent vingt-trois » en quelques lignes de code seulement.














Très bonne question — et tu n’as rien « cassé ».
C’est un **classique sous Windows** avec PHP 😄

---

## Ce que veut dire cette erreur (simplement)

PHP te dit :

> ⚠️ *La version de la librairie Visual C++ installée (14.38) est trop ancienne pour cette version de PHP (14.44)*

En clair :

* PHP a été compilé avec **Visual C++ 14.44**
* Ton Windows utilise **VCRUNTIME140.dll 14.38**
* 👉 **mismatch → warning**

---

## Pourquoi ça arrive

Sous Windows, PHP dépend du **Microsoft Visual C++ Redistributable**.
Si celui installé est plus ancien que celui attendu par PHP → warning.

Et comme PHP cherche en priorité dans :

```
C:\Windows\System32\
```

il tombe sur une vieille DLL.

---

## ✅ Solution officielle (recommandée)

### Mettre à jour Visual C++ Redistributable

1. Va sur le site Microsoft :
   👉 [https://learn.microsoft.com/fr-fr/cpp/windows/latest-supported-vc-redist](https://learn.microsoft.com/fr-fr/cpp/windows/latest-supported-vc-redist)

2. Télécharge **Visual C++ Redistributable 2015–2022**

   * Prends **x64**
   * (x86 seulement si tu utilises PHP 32 bits)

3. Installe-le

4. **Redémarre PowerShell**
   (pas forcément Windows)

---

## Vérification

Ensuite :

```powershell
php -v
```

Le warning doit avoir disparu ✅

---

## ❌ Ce qu’il ne faut PAS faire

* ❌ Copier une DLL manuellement dans `System32`
* ❌ Télécharger `VCRUNTIME140.dll` depuis un site random
* ❌ Ignorer le warning (ça peut casser des extensions plus tard)

---

## Bonus — éviter ce problème à l’avenir

* Toujours :

  * PHP **x64**
  * VC++ Redistributable **2015–2022 x64**
* Mettre à jour PHP **après** le redistribuable

---

Si tu veux, dis-moi :

* la **version exacte de PHP** (`php -v`)
* si tu as pris **Thread Safe ou Non Thread Safe**

Je te confirme que tout est parfaitement aligné 👌








certificat SSL local
    https://curl.se/ca/cacert.pem
    curl.cainfo = "C:\certs\cacert.pem"
    openssl.cafile = "C:\certs\cacert.pem"