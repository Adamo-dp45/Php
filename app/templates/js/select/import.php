<?php
require 'vendor/autoload.php';

$pdo = new PDO('mysql:dbname=france;host=localhost', 'root', 'root', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// Requetes
$queryCity = $pdo->prepare('INSERT INTO cities (id, name, department_id) VALUES (:id, :name, :department) ON DUPLICATE KEY UPDATE name = :name');
$queryRegion = $pdo->prepare('INSERT INTO regions (id, name) VALUES (:id, :name) ON DUPLICATE KEY UPDATE name = :name');
$queryDepartment = $pdo->prepare('INSERT INTO departments (id, name, region_id) VALUES (:id, :name, :region) ON DUPLICATE KEY UPDATE name = :name');

// Import des villes (depuis http://www.data.gouv.fr/fr/datasets/decoupage-administratif-communal-francais-issu-d-openstreetmap/#_)
$csv = \League\Csv\Reader::createFromPath('./data/villes.csv', 'r');
$csv->setHeaderOffset(0);
$records = $csv->getRecords();
foreach ($records as $record) {
    $departement = substr($record['insee'], 0, 2);
    if (intval($departement) >= 97) {
        $departement = substr($record['insee'], 0, 2);
    }
    try {
        $queryCity->execute([
            'id'     => $record['insee'],
            'name'   => $record['nom'],
            'department' => $departement
        ]);
    } catch (Exception $e) {
        var_dump($record);
    }
}

// Import des départements villes depuis https://gist.github.com/gzurbach/b0ccdeda51ec2fe135d5
$csv = \League\Csv\Reader::createFromPath('./data/departements.csv', 'r');
$csv->setHeaderOffset(0);
$records = $csv->getRecords();
foreach ($records as $record) {
    if ($record['regionName'] !== 'NULL') {
        try {
            $queryRegion->execute([
                'id'   => $record['regionCode'],
                'name' => $record['regionName']
            ]);
            $queryDepartment->execute([
                'id'     => $record['departmentCode'],
                'name'   => $record['departmentName'],
                'region' => $record['regionCode']
            ]);
        } catch (Exception $e) {
            var_dump($record);
        }
    }
}

?>
<!--
CREATE TABLE regions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE departements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    region_id INT NOT NULL,
    FOREIGN KEY (region_id) REFERENCES regions(id)
);

CREATE TABLE villes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    departement_id INT NOT NULL,
    FOREIGN KEY (departement_id) REFERENCES departements(id)
);

-- Insérer des données exemples
INSERT INTO regions (name) VALUES ('Region A'), ('Region B');
INSERT INTO departements (name, region_id) VALUES ('Departement 1', 1), ('Departement 2', 1), ('Departement 3', 2);
INSERT INTO villes (name, departement_id) VALUES ('Ville 1', 1), ('Ville 2', 1), ('Ville 3', 2);
-->