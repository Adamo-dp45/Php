<?php

namespace Tests\Domain\Application\Builder;

use App\Domain\Application\Builder\PaginatedQuery;
use App\Domain\Application\Builder\QueryBuilder;
use App\Helper\URLHelper;
use PHPUnit\Framework\TestCase;

class PaginatedQueryTest extends TestCase {

    private $queryBuilder;
    private $paginatedQuery;

    protected function setUp(): void
    {
        // Créer une instance fictive de QueryBuilder et URLHelper
        $this->queryBuilder = $this->createMock(QueryBuilder::class);
        $this->paginatedQuery = new PaginatedQuery($this->queryBuilder, ['p' => 1], 15);
    }

    // Test du constructeur et des propriétés
    public function testConstructor()
    {
        $this->assertInstanceOf(PaginatedQuery::class, $this->paginatedQuery);
    }

    // Test de la méthode sortable
    public function testSortable()
    {
        $sortable = ['name', 'date'];
        $this->paginatedQuery->sortable(...$sortable);
        $reflection = new \ReflectionClass($this->paginatedQuery);
        $property = $reflection->getProperty('sortable');
        $property->setAccessible(true);
        $this->assertEquals($sortable, $property->getValue($this->paginatedQuery));
    }

    // Test de queryFetchRender
    public function testQueryFetchRender()
    {
        // Mocking the countQuery
        $this->queryBuilder->method('limit')->willReturnSelf();
        $this->queryBuilder->method('page')->willReturnSelf();
        $this->queryBuilder->method('fetchAll')->willReturn(['item1', 'item2']);
        $this->queryBuilder->method('count')->willReturn(30);

        list($items, $pages) = $this->paginatedQuery->queryFetchRender();

        $this->assertCount(2, $items);
        $this->assertEquals(2, $pages);
    }

    // Test de previousLink
    public function testPreviousLink()
    {
        $urlHelperMock = $this->createMock(URLHelper::class);
        $urlHelperMock->method('withParam')->willReturn('p=0');

        $this->assertEquals('<a href="?p=0" class="btn btn-primary">&laquo;</a>', $this->paginatedQuery->previousLink(5));
    }

    // Test de nextLink
    public function testNextLink()
    {
        $urlHelperMock = $this->createMock(URLHelper::class);
        $urlHelperMock->method('withParam')->willReturn('p=2');

        $this->assertEquals('<a href="?p=2" class="btn btn-primary">&raquo;</a>', $this->paginatedQuery->nextLink(5));
    }

    // Test de renderPageLinks
    public function testRenderPageLinks()
    {
        $this->paginatedQuery->renderPageLinks(5);
        $this->expectOutputString(
            '<a class="btn btn-primary" href="?p=1">1</a>' .
            '<a class="btn btn-primary" href="?p=2">2</a>' .
            '<a class="btn btn-primary" href="?p=3">3</a>' .
            '<a class="btn btn-primary" href="?p=4">4</a>' .
            '<a class="btn btn-primary" href="?p=5">5</a>'
        );
    }

}