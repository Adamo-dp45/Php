<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\If_\SimplifyIfElseToTernaryRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector;
use Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector;
/*
    - 'withPaths' les répertoires à analyser
    - 'withPhpSets' pour spécifier la version de php qu'on utilise
    - 'withRules' !! ajouter des règles spécifiques
    - 'withPreparedSets' permet de définir quels ensembles de règles prédéfinis seront appliqués
    - 'withTypeCoverageLevel' !! de définir le niveau de couverture des types '0' aucun, '100' complet
    - 'withDeadCodeLevel' pour définir le niveau de suppression du code mort '0' aucun, '100' complet
    - 'withCodeQualityLevel' !! définir le niveau d'amélioration de la qualité du code '0' aucun, '100' complet
*/
return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/basic',
        __DIR__ . '/public',
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    // uncomment to reach your current PHP version
    ->withPhpSets($php83 = true)
    ->withRules([
        // TypedPropertyFromStrictConstructorRector::class
        // RemoveUnusedPrivateMethodRector::class, -- Permet de supprimer le code non utilisé
        // SimplifyIfElseToTernaryRector::class, -- Va amélioré la qualité du code
    ])
    ->withPreparedSets(
        // deadCode: true,
        codeQuality: true
    )
    ->withTypeCoverageLevel(0)
    ->withDeadCodeLevel(0)
    ->withCodeQualityLevel(0);