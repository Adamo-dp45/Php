<?php

namespace Tests\Helper;

use App\Helper\FilterHelper;
use App\Helper\URLHelper;
use PHPUnit\Framework\TestCase;

class FilterHelperTest extends TestCase {

    /**
     * Teste la création d'un lien de tri sans ordre de tri
     */
    public function testSortWithoutSortKey()
    {
        $data = ['sort' => null, 'dir' => null]; // Aucun tri n'est défini
        $sortKey = 'name';
        $label = 'Name';

        // Stub de la méthode URLHelper::withParams pour simuler le retour de l'URL
        $stub = $this->createMock(URLHelper::class);
        $stub->method('withParams')->willReturn('sort=name&dir=asc');

        // Appel de la méthode sort()
        $result = FilterHelper::sort($sortKey, $label, $data);

        $this->assertStringContainsString('href="?sort=name&dir=asc"', $result);
        $this->assertStringContainsString('Name', $result);
        $this->assertStringNotContainsString('^', $result);  // Pas d'icône de tri
        $this->assertStringNotContainsString('v', $result);  // Pas d'icône de tri
    }

    /**
     * Teste la création d'un lien de tri lorsque le tri est déjà défini
     */
    public function testSortWithExistingSortKey()
    {
        $data = ['sort' => 'name', 'dir' => 'asc'];  // Le tri est déjà défini
        $sortKey = 'name';
        $label = 'Name';

        // Stub de la méthode URLHelper::withParams pour simuler le retour de l'URL
        $stub = $this->createMock(URLHelper::class);
        $stub->method('withParams')->willReturn('sort=name&dir=desc');

        // Appel de la méthode sort()
        $result = FilterHelper::sort($sortKey, $label, $data);

        $this->assertStringContainsString('href="?sort=name&dir=desc"', $result);
        $this->assertStringContainsString('Name v', $result);  // Icône "v" pour direction descendante
    }

    /**
     * Teste la création d'un lien de tri avec un ordre inversé
     */
    public function testSortWithReverseDirection()
    {
        $data = ['sort' => 'name', 'dir' => 'desc'];  // Le tri est déjà défini, mais dans l'ordre descendant
        $sortKey = 'name';
        $label = 'Name';

        // Stub de la méthode URLHelper::withParams pour simuler le retour de l'URL
        $stub = $this->createMock(URLHelper::class);
        $stub->method('withParams')->willReturn('sort=name&dir=asc');

        // Appel de la méthode sort()
        $result = FilterHelper::sort($sortKey, $label, $data);

        $this->assertStringContainsString('href="?sort=name&dir=asc"', $result);
        $this->assertStringContainsString('Name ^', $result);  // Icône "^" pour direction ascendante
    }

    /**
     * Teste la création d'un lien de tri avec une autre clé de tri
     */
    public function testSortWithDifferentSortKey()
    {
        $data = ['sort' => 'date', 'dir' => 'asc'];  // Le tri est défini sur 'date', pas 'name'
        $sortKey = 'name';
        $label = 'Name';

        // Stub de la méthode URLHelper::withParams pour simuler le retour de l'URL
        $stub = $this->createMock(URLHelper::class);
        $stub->method('withParams')->willReturn('sort=name&dir=asc');

        // Appel de la méthode sort()
        $result = FilterHelper::sort($sortKey, $label, $data);

        $this->assertStringContainsString('href="?sort=name&dir=asc"', $result);
        $this->assertStringContainsString('Name ^', $result);  // Icône "^" pour direction ascendante
    }
}