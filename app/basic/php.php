<?php

declare(strict_types=1); // Permet d'empêcher php de convertir implicitement les paramètres de nos fonctions, on lui dit que les types sont strict

/*
    - La fonction 'readline()' permet de demander a l'utlisateur d'entrer quelque chose
    - !! 'var_dump()' permet d'afficher les informations d'une variable
    - Les objets sont des types personnaliser qui vont nous permettre de complèter les types de bases
*/

// --- Variable --- //
$nom = 'Marc';
$prenom = 'Doe';
$note1 = 10;
$note2 = 20;
$moyenne = ($note1 + $note2) / 2;

echo $nom .' '. $prenom; // On n'a concaténé une chaîne de caractère
echo "$prenom $nom";
echo "$prenom\n$nom";
echo 'Bonjour' . ' ' . $prenom . ' ' . $nom . ' ' . 'vous avez eu' . ' ' . (($note1 + $note2) / 2) . ' ' . 'de moyenne';
echo "Bonjour $prenom $nom vous avez eu $moyenne de moyenne";

// --- Tableau --- //
$notes = [10, 20]; // Ou array(10, 20)
echo $notes[1];

$eleve = [
    'nom' => 'John',
    'notes' => [10, 15]
];
$eleve['notes'][2] = 18; // Pour rajouter une valeur
$eleve['notes'][] = 18; // On peut le faire sans le numéro de l'index et il va rajouter
echo $eleves['nom'] . ' ' . $eleve['notes'][0];
print_r($eleve['notes']); // Pour afficher un tableau

$first = reset($eleve);
$last = end($eleve);
// $first = array_first($elearray: ve['nom']);
// $last = array_last($eleve['nom']);

$eleves = [
    [
        'nom' => 'John',
        'notes' => [10, 15]
    ],
    [
        'nom' => 'Adam',
        'notes' => [20, 10]
    ]
];
echo $eleves[0]['notes'][1];

// --- Condition --- //
$note = 10;
if ($note > 10) {
    echo "Bravo vous avez la moyenne";
} elseif ($note === 10) { // == teste l'égalité, === vérifie en plus si le type est identique
    echo "Vous avez juste la moyenne";
} else {
    echo "Dommage vous n'avez pas la moyenne";
}

$heure = 10;
if ((9 >= $heure && $heure <= 12) || (14 >= $heure && $heure <= 17)) { // !() ou !$var pour inverser une condition
    echo 'Le magasin sera ouvert';
} else {
    echo 'Le magasin sera fermé';
}

$action = readline('Entrer votre action : (1: attaquer, 2: défendre)');
switch ($action) {
    case 1:
        echo 'J\'attaque !';
        break; // Si on ne met pas le break il va exécuter aussi le code par défaut
    case 2:
        echo 'Je défend';
        break;
    default:
        echo 'Commande inconnue';
}

$food = 'cake';
$returnValue = match($food) {
    'apple' => 'Je suis apple',
    'bar' => 'Je suis bar',
    'cake' => 'Je suis cake'
};
dump($returnValue);

/*
    VRAI && VRAI = VRAI
    VRAI && FAUX = FAUX
    FAUX && FAUX = FAUX

    VRAI || VRAI = VRAI
    VRAI || FAUX = VRAI
    FAUX || FAUX = FAUX
*/

// --- Boucle --- //
$chifre = null;
while($chifre !== 10) { // On demande a l'utilisateur d'entrer une valeur différente de 10 pour gagner
    $chifre = 10;
    break; // Permet de sortir de la boucle
}
echo 'Bravo vous avez gagné';

for($i = 0; $i < 10; $i++) { // On peut aussi faire - $i += 1
    echo "- $i \n";
}

$notes = [10, 15, 20];
foreach($notes as $n) {
    echo "- $n \n";
}

$eleves = [
    'cm2' => 'Jean',
    'cp1' => 'Doe'
];
foreach($eleves as $k => $v) {
    echo "$v dans la class de $k \n";
}

$elevesList = [
    'cm2' => ['Marc', 'Jean', 'Jane'],
    'cp1' => ['Emilie', 'Doe']
];
foreach($elevesList as $k => $list) {
    echo "La classe $k:\n";
    foreach($list as $e) {
        echo "- $e\n";
    }
    echo "\n";
}

$notes = [];
$action = null;
while($action !== 'fin') {
    $action = readline('Entrer une nouvelle note (ou \'fin\' pour terminer la saisie) : ');
    if($action !== 'fin') {
        $notes[] = (int)$action;
    }
}
foreach($notes as $note) {
    echo "- $note \n";
}

$creneaux = [];
while(true) {
    $debut = (int)readline('Heure d\'ouverture : ');
    $fin = (int)readline('Heure de fermeture : ');
    if($debut >= $fin) {
        echo "Le crénaux ne peut pas être enregistrer car l'heure d'ouverture ($debut) est supérieur à l'heure de fermerture ($fin)";
    } else {
        $creneaux[] = [$debut, $fin];
        $action = readline('Voulez vous enregistrer un nouveau crénaux (o/n) : ');
        if($action === 'n') {
            break;
        }
    }
}

$heure = (int)readline("A quelle heure voulez-vous visitez le magasin ?");
$creneauxTrouver = false;
foreach($creneaux as $c) {
    if($heure >= $c[0] && $heure <= $c[1]) {
        $creneauxTrouver = true;
        break;
    }
}

if($creneauxTrouver) {
    echo "Le magasin sera ouvert";
} else {
    echo "Désolé, Le magasin sera fermé :(";
}

echo "Le magasin sera ouvert de ";
foreach($creneaux as $k => $c) { // Afficher le résultat des créneaux
    if($k > 0) {
        echo "et de ";
    }
    echo "{$c[0]}h à {$c[1]}h";
}

// --- Fonction --- //
if(function_exists('demo')) {} // Pour vérifier si une fonction existe
shell_exec('npx mjml -s - ' . escapeshellarg($mjml)); // Pour exécuter une commande dans le shell
system('ok'); // Permet d'effectuer une commande
chdir(''); // Permet de faire croire à php que nous somme à la racine
sys_get_temp_dir(); // Nous renvoie le chemin absolu vers le dossier temporaire utilisé par le système d’exploitation pour stocker des fichiers temporaires
date_default_timezone_set('Europe/paris'); // Permet d'indiquer notre zone pour la date
str_contains($return, 'Bébé'); // Pour verifier si une chaine de caractère contient une sous chaine : bool
implode('<br>', $notes); // Permet de rassemblé les éléments des tableau en une chaine de caractère
array_key_exists('ab', $creneaux); // !! vérifier si une clé existe dans un tableau
array_search('ad', $creneaux); // !! récupérer la clé d'une valeur dans le tableau

$mot = readline('Veuillez entrer un mot : ');
$reverse = strtolower(strrev($mot)); // 'strtolower' permet de convertir une chaîne en minuscule, 'strrev' permet d'inverser une chaîne
if(strtolower($mot) === $reverse) {
    echo 'Ce mot est un palyndrome';
} else {
    echo 'Ce mot n\'est pas un palyndrome';
}

$notes = [10, 20, 30];
$sum = array_sum($notes); // Pour calculer la somme des valeurs d'un tableau
$count = count($notes); // Pour calculer la taille d'un tableau
echo "Vous avez eu " . round($sum / $count, 2) . " de moyenne"; // 'round' permet d'arondir un nombre

$notes4 = &$notes; // '&' fais référence au tableau donc si je modifie $notes4, $notes aussi sera modifié

$insultes = ['merde', 'con'];
$asterisque = [];
foreach($insultes as $insulte) {
    $lettre = substr($insulte, 0, 1); // 'substr' retourne un segment d'une chaîne
    $asterisque[] = str_repeat('*', strlen($insulte) - 1);
}
$phrase = readline('Entrez une phrase : ');
$phrase = str_replace($insultes, $asterisque, $phrase); // Peut prend en params des tableaux aussi
/*
    foreach($insultes as $i) {
        $replace = str_repeat('*', strlen($i)); -- 'str_repeat' répète une chaîne un nombre de fois, 'strlen' calcule la taille d'une chaîne
        $phrase = str_replace($i, $replace, $phrase); -- 'str_replace' remplace toutes les occurrences dans une chaîne ou '***' à la place de $replace
    }
*/
echo $phrase;

// --- Fonction utlisateur --- //
function bonjour(string $nom): string {
    return 'bonjour'. $nom; // Quand on mais un echo après un return, l'echo n'est pas exécuté car quand la fonction rencontre un return il sort de la boucle 
}
$salutation = bonjour('jean');
echo $salutation;

function dump($variable) {
    echo '<pre>';
    var_dump($variable);
    echo '</pre>';
}

$nom = 'Doe';
function salutation($prenom = null, $nom = null): string {
    // global $nom; -- Si on veut utilser une variable qui n'est pas définie dans notre fonction mais 'mauvaise pratique'
    if ($prenom === null) {
        return 'Bonjour';
    }
    return 'Bonjour' . $prenom . " " . $nom;
}
echo salutation('Jean', $nom);

function repondre_oui_nom ($phrase) {
    while (true) {
        $reponse = readline($phrase . "- (o)ui/(n)on : ");
        if ($reponse === "o") {
            return true;
        } elseif ($reponse === "n") {
            return false;
        }
    }
}
$resultat = repondre_oui_nom('Voulez vous continuer ?');
var_dump($resultat);

// --- Fonction anonyme --- //
$maFonction = function ($nom) {
    return 'Salut ' . $nom;
};
echo $maFonction('Adam');

$key = 'age'; // A l'intérieur d'une fonction qu'il soit anonyme ou non, on a pas accès au context extérieur
$sort = function ($valeur1, $valeur2) use($key) { // Pour resoudre le problème dans le cas des fonctions anonoyme on utilise 'use'
    return;
};

$eleves = [];
$elevesmoy = array_filter($eleves, function ($eleve) {
    return $eleve['moyenne'] > 10; // Va afficher les élèves qui ont une moyenne supérieure a 10
});

// --- Date --- //
$dater = new DateTime();
$dater->modify('+1 month'); // Ces fonctions sont spécifique à l'objet elle même, 'modify' permet de modifier la date courante
$dater->format('d/m/Y'); // 'format' permet de changer le format de la date

$datei = new DateTime();
$interval = new DateInterval('P1M1DT1M'); // Ici on personalise notre objet
$datei->add($interval); // On represente notre objet 'DateTime' en prenant en compte l'interval 
var_dump($datei);

$date = '2020/12/10';
$date2 = '2020/12/08';

$time = strtotime($date);
$time2 = strtotime($date2);
$days = floor(abs($time - $time2) / (24 * 60 * 60));
echo "Il y'a $days de différence";

$d = new DateTime($date);
$d2 = new DateTime($date2);
$diff = $d->diff($d2, true); // Ici on aura un nouvel objet 'DateIntervalle' qui vas faire la différence, il a lui aussi ses attributs
echo "Il y'a {$diff->y} années, {$diff->m} mois et {$diff->d} jours de différence";