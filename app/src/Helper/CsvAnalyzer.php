<?php

    namespace App\Helper;

    /**
     * Cette classe contient des méthodes pour lire et écrire des fichiers CSV
     * Elle offre également des options pour personnaliser la gestion des données et l'affichage
    */
    class CsvAnalyzer {

        private $delimiter;
        private $enclosure;
        private $escapeChar;

        // Constructeur qui initialise les paramètres de délimiteur, d'encodage et d'échappement
        public function __construct($delimiter = ',', $enclosure = '"', $escapeChar = '\\') {
            $this->delimiter = $delimiter;
            $this->enclosure = $enclosure;
            $this->escapeChar = $escapeChar;
        }

        // Lire un fichier CSV et retourner les données sous forme de tableau
        public function readCsv($filename) {
            $rows = [];
            if (file_exists($filename) && is_readable($filename)) {
                $file = fopen($filename, 'r');
                while (($data = fgetcsv($file, 1000, $this->delimiter, $this->enclosure)) !== false) {
                    $rows[] = $data;
                }
                fclose($file);
            }
            return $rows;
        }

        // Générer un fichier CSV à partir d'un tableau de données
        public function generateCsv($filename, $data) {
            $file = fopen($filename, 'w');
            if ($file === false) {
                throw new \Exception("Impossible de créer ou d'ouvrir le fichier CSV.");
            }

            // Écrire chaque ligne du tableau dans le fichier CSV
            foreach ($data as $row) {
                fputcsv($file, $row, $this->delimiter, $this->enclosure);
            }
            fclose($file);
        }

        // Lire un fichier CSV et l'analyser en utilisant une carte de noms de colonnes
        public function readCsvWithHeaders($filename) {
            $rows = [];
            if (file_exists($filename) && is_readable($filename)) {
                $file = fopen($filename, 'r');
                $headers = fgetcsv($file, 1000, $this->delimiter, $this->enclosure);
                while (($data = fgetcsv($file, 1000, $this->delimiter, $this->enclosure)) !== false) {
                    $rows[] = array_combine($headers, $data);
                }
                fclose($file);
            }
            return $rows;
        }
    
        // Ajouter une ligne à un fichier CSV existant
        public function appendToCsv($filename, $data) {
            $file = fopen($filename, 'a');
            if ($file === false) {
                throw new \Exception("Impossible d'ouvrir le fichier pour l'ajout.");
            }
            fputcsv($file, $data, $this->delimiter, $this->enclosure);
            fclose($file);
        }
    }

    /*
    
    // Utilisation

// Créer une instance de la classe CsvAnalyzer avec les paramètres par défaut
$csvAnalyzer = new CsvAnalyzer();

// 1. Lire un fichier CSV simple
$rows = $csvAnalyzer->readCsv('data.csv');
echo "Contenu du fichier CSV (sans en-têtes) :\n";
print_r($rows);

// 2. Générer un fichier CSV
$data = [
    ['Nom', 'Âge', 'Ville'],
    ['Alice', 25, 'Paris'],
    ['Bob', 30, 'Lyon'],
    ['Charlie', 35, 'Marseille'],
];
$csvAnalyzer->generateCsv('new_data.csv', $data);
echo "Le fichier 'new_data.csv' a été généré.\n";

// 3. Lire un fichier CSV avec en-têtes (première ligne est l'en-tête)
$rowsWithHeaders = $csvAnalyzer->readCsvWithHeaders('data_with_headers.csv');
echo "Contenu du fichier CSV (avec en-têtes) :\n";
print_r($rowsWithHeaders);

// 4. Ajouter une nouvelle ligne à un fichier CSV
$newRow = ['David', 40, 'Nice'];
$csvAnalyzer->appendToCsv('new_data.csv', $newRow);
echo "Une nouvelle ligne a été ajoutée à 'new_data.csv'.\n";

    */



    /*

### 2. **Explication du fonctionnement**

#### 1. **Lecture d'un fichier CSV**
   - La méthode `readCsv($filename)` lit un fichier CSV et retourne un tableau où chaque ligne est un tableau associatif. Elle utilise la fonction PHP `fgetcsv()` pour lire chaque ligne du fichier CSV et la séparer en fonction du délimiteur spécifié.
   
   - Si vous avez un fichier CSV avec des en-têtes, vous pouvez utiliser la méthode `readCsvWithHeaders($filename)`, qui lira la première ligne (comme en-tête) et l'utilisera pour nommer les clés du tableau associé.

#### 2. **Génération d'un fichier CSV**
   - La méthode `generateCsv($filename, $data)` prend un tableau bidimensionnel et génère un fichier CSV à partir de ce tableau. La fonction PHP `fputcsv()` est utilisée pour écrire chaque ligne du tableau dans le fichier.

#### 3. **Ajout d'une ligne au fichier CSV**
   - La méthode `appendToCsv($filename, $data)` permet d'ajouter une nouvelle ligne à la fin d'un fichier CSV existant. Elle ouvre le fichier en mode "a" (append) et écrit la ligne à l'aide de `fputcsv()`.

### 3. **Personnalisation des délimiteurs et des caractères d'encodage**
La classe utilise un constructeur pour définir les paramètres par défaut : 
- `delimiter`: spécifie le délimiteur des colonnes dans le fichier CSV (par défaut `,`).
- `enclosure`: spécifie le caractère d'encadrement des valeurs dans le fichier CSV (par défaut `"`, ce qui est souvent utilisé pour les valeurs textuelles contenant des virgules).
- `escapeChar`: le caractère utilisé pour échapper les caractères spéciaux (par défaut `\\`).

### 4. **Gestion des erreurs**
   - La méthode `generateCsv()` et `appendToCsv()` lèvent une exception si le fichier ne peut pas être créé ou ouvert. Cela vous permet de gérer les erreurs de manière propre dans votre code.

### 5. **Utilisation de la classe**
Voici comment vous pouvez utiliser ce système dans vos projets :
- **Lire un fichier CSV** pour analyser les données d'un fichier.
- **Générer un fichier CSV** en exportant des données.
- **Ajouter une ligne à un fichier CSV** pour compléter des informations (comme des entrées de formulaire, par exemple).

### 6. **Améliorations possibles**
   - **Validation des données** : Vous pourriez ajouter des validations supplémentaires pour vérifier que les données insérées dans les CSV respectent un format spécifique.
   - **Gestion des gros fichiers** : Pour gérer de gros fichiers CSV, vous pourriez implémenter un traitement par lots pour éviter d'épuiser la mémoire.
   - **Gestion des encodages** : Ajouter la possibilité de spécifier un encodage (UTF-8, ISO-8859-1, etc.) lors de la lecture/écriture.

### 7. **Conclusion**
Ce système d'analyseur CSV complet vous permet de lire, écrire, et gérer des fichiers CSV dans votre application PHP, tout en vous offrant la flexibilité de personnaliser les paramètres (délimiteurs, caractères d'encodage, etc.) et d'ajouter des lignes au fur et à mesure.

    */