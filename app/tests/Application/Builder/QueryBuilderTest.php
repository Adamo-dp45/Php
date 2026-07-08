<?php

namespace Tests\Domain\Application\Builder;

use App\Domain\Application\Builder\QueryBuilder;
use PDO;
use PHPUnit\Framework\TestCase;

class QueryBuilderTest extends TestCase {

    private $pdo;

    public function getBuilder(): QueryBuilder
    {
        $pdo = new PDO("sqlite::memory:");
        $pdo->query('CREATE TABLE products (
            id INTEGER CONSTRAINT products_pk primary key autoincrement,
            name TEXT,
            slug TEXT,
            description TEXT)');
        $pdo->query('CREATE TABLE category_products (
            id INTEGER primary key autoincrement,
            name TEXT,
            slug TEXT)');
        for ($i = 1; $i <= 10; $i++) {
            $pdo->exec("INSERT INTO products (id, name, slug, description) VALUES ($i, 'Product $i', 'ssccs-ssbss', 'azazazzazaz');");
        }
        for ($i = 1; $i <= 5; $i++) {
            $pdo->exec("INSERT INTO category_products (id, name, slug) VALUES ($i, 'Category $i', 'ssccs-ssbss');");
        }
        $this->pdo = $pdo;
        return new QueryBuilder($pdo, null);
    }

    public function testSimpleQuery()
    {
        $q = $this->getBuilder()->from("users", "u")->toSQL();
        $this->assertEquals("SELECT * FROM users u", $q);
    }

    public function testOrderBy()
    {
        $q = $this->getBuilder()->from("users", "u")->orderBy("id", "DESC")->toSQL();
        $this->assertEquals("SELECT * FROM users u ORDER BY id DESC", $q);
    }

    public function testMultipleOrderBy()
    {
        $q = $this->getBuilder()
        ->from("users")
        ->orderBy("id", "ezaearz")
        ->orderBy("name", "desc")
        ->toSQL();
    $this->assertEquals("SELECT * FROM users ORDER BY id, name DESC", $q);
    }

    public function testLimit()
    {
        $q = $this->getBuilder()
            ->from("users")
            ->limit(10)
            ->orderBy("id", "DESC")
            ->toSQL();
        $this->assertEquals("SELECT * FROM users ORDER BY id DESC LIMIT 10", $q);
    }

    public function testOffset()
    {
        $q = $this->getBuilder()
            ->from("users")
            ->limit(10)
            ->offset(3)
            ->orderBy("id", "DESC")
            ->toSQL();
        $this->assertEquals("SELECT * FROM users ORDER BY id DESC LIMIT 10 OFFSET 3", $q);
    }

    public function testOffsetWithoutLimit()
    {
        $this->expectException(\Exception::class);
        $this->getBuilder()
            ->from("users")
            ->offset(3)
            ->orderBy("id", "DESC")
            ->toSQL();
    }

    public function testPage()
    {
        $q = $this->getBuilder()
            ->from("users")
            ->limit(10)
            ->page(3)
            ->orderBy("id", "DESC")
            ->toSQL();
        $this->assertEquals("SELECT * FROM users ORDER BY id DESC LIMIT 10 OFFSET 20", $q);
        $q = $this->getBuilder()
            ->from("users")
            ->limit(10)
            ->page(1)
            ->orderBy("id", "DESC")
            ->toSQL();
        $this->assertEquals("SELECT * FROM users ORDER BY id DESC LIMIT 10 OFFSET 0", $q);
    }

    public function testCondition()
    {
        $q = $this->getBuilder()
            ->from("users")
            ->where("id > :id")
            ->setParam("id", 3)
            ->limit(10)
            ->orderBy("id", "DESC")
            ->toSQL();
        $this->assertEquals("SELECT * FROM users WHERE id > :id ORDER BY id DESC LIMIT 10", $q);
    }

    public function testSelect()
    {
        $q = $this->getBuilder()
            ->select("id", "name", "product")
            ->from("users");
        $this->assertEquals("SELECT id, name, product FROM users", $q->toSQL());
    }

    public function testSelectMultiple()
    {
        $q = $this->getBuilder()
            ->select("id", "name")
            ->from("users")
            ->select('product');
        $this->assertEquals("SELECT id, name, product FROM users", $q->toSQL());
    }

    public function testSelectAsArray()
    {
        $q = $this->getBuilder()
            ->select(["id", "name", "product"])
            ->from("users");
        $this->assertEquals("SELECT id, name, product FROM users", $q->toSQL());
    }

    public function testJoin()
    {
        $q = $this->getBuilder()
            ->select(["p.id", "p.name", "p.slug", "c.name"])
            ->from("products", "p")
            ->join("category_products c", "p.category_id = c.id");
        $this->assertEquals("SELECT p.id, p.name, p.slug, c.name FROM products p INNER JOIN category_products c ON p.category_id = c.id", $q->toSQL());
    }

    public function testFetch()
    {
        $city = $this->getBuilder()
            ->from("products")
            ->where("name = :name")
            ->setParam("name", "Product 1")
            ->fetchField("slug");
        $this->assertEquals("ssccs-ssbss", $city);
    }

    public function testFetchAll()
    {
        $products = $this->getBuilder()
            ->from("products")
            ->where("name = :name")
            ->setParam("name", "Product 1")
            ->fetchAll();
        $this->assertEquals("ssccs-ssbss", $products[0]['slug']);
    }

    public function testFetchAllWithNoData()
    {
        $products = $this->getBuilder()
            ->from("products")
            ->where("name = :name")
            ->setParam("name", "azeazeaze")
            ->fetchAll();
        $this->assertEmpty($products);
    }

    public function testFetchWithInvalidRow()
    {
        $city = $this->getBuilder()
            ->from("products")
            ->where("name = :name")
            ->setParam("name", "azezaeeazazzaez")
            ->fetchField("city");
        $this->assertNull($city);
    }
    public function testCount()
    {
        $query = $this->getBuilder()
            ->from("products")
            ->where("name IN (:name1, :name2)")
            ->setParam("name1", "Product 1")
            ->setParam("name2", "Product 2");
        $this->assertEquals(2, $query->count());
    }

    /**
     * L'appel a count ne doit pas modifier les champs de la première requête
     */
    public function testBugCount()
    {
        $q = $this->getBuilder()->from("products");
        $this->assertEquals(10, $q->count());
        $this->assertEquals("SELECT * FROM products", $q->toSQL());
    }




    /**
     * Teste si la méthode `select()` ajoute correctement les champs demandés à la requête
     * @return void
     */
    public function testSelects()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        
        // Tester avec un seul champ
        $queryBuilder->select('name');
        $this->assertStringContainsString('SELECT name', $queryBuilder->toSQL());
        
        // Tester avec plusieurs champs
        $queryBuilder->select('name', 'age');
        $this->assertStringContainsString('SELECT name, age', $queryBuilder->toSQL());
        
        // Tester avec un tableau
        $queryBuilder->select(['name', 'age']);
        $this->assertStringContainsString('SELECT name, age', $queryBuilder->toSQL());
    }

    /**
     * Teste si la méthode `from()` est correctement intégrée dans la requête
     * @return void
     */
    public function testFrom()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        $queryBuilder->from('users', 'u');
        $this->assertStringContainsString('FROM users u', $queryBuilder->toSQL());
    }

    /**
     * Teste si les conditions WHERE sont correctement ajoutées
     * @return void
     */
    public function testWhere()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        $queryBuilder->from('users')->where('age > 30');
        $this->assertStringContainsString('WHERE age > 30', $queryBuilder->toSQL());
    }

    /**
     * Teste si un JOIN est ajouté correctement à la requête
     * @return void
    */
    public function testJoins()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        $queryBuilder->from('users', 'u')->join('profiles p', 'u.id = p.user_id');
        $this->assertStringContainsString('INNER JOIN profiles p ON u.id = p.user_id', $queryBuilder->toSQL());
    }

    /**
     * Teste si les méthodes `limit()` et `offset()` sont correctement appliquées
     * @return void
     */
    public function testLimitAndOffset()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        $queryBuilder->from('users')->limit(10)->offset(20);
        $this->assertStringContainsString('LIMIT 10', $queryBuilder->toSQL());
        $this->assertStringContainsString('OFFSET 20', $queryBuilder->toSQL());
    }

    /**
     * Teste si la requête générée est correcte dans son intégralité
     * @return void
     */
    public function testToSQL()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        $queryBuilder->from('users', 'u')
            ->select('name', 'email')
            ->where('age > 30')
            ->orderBy('name', 'ASC')
            ->limit(10);
        
        $expectedSQL = "SELECT name, email FROM users u WHERE age > 30 ORDER BY name ASC LIMIT 10";
        $this->assertEquals($expectedSQL, $queryBuilder->toSQL());
    }

    /**
     * Teste si la méthode `fetch()` récupère correctement un seul résultat
     * @return void
     */
    public function testofFetch()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        $queryBuilder->from('users')->where('id = 1');
        $result = $queryBuilder->fetch();
        $this->assertIsArray($result);
        $this->assertArrayHasKey('name', $result);
    }

    /**
     * Teste si la méthode `fetchAll()` récupère plusieurs résultats correctement
     * @return void
     */
    public function testOfFetchAll()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        $queryBuilder->from('users')->limit(5);
        
        $results = $queryBuilder->fetchAll();
        $this->assertIsArray($results);
        $this->assertGreaterThan(0, count($results));
    }

    /**
     * Teste si la méthode `count()` retourne le bon nombre de résultats
     * @return void
     */
    public function testOfCount()
    {
        $queryBuilder = new QueryBuilder($this->pdo);
        $queryBuilder->from('users');
        
        $count = $queryBuilder->count();
        $this->assertIsInt($count);
        $this->assertGreaterThan(0, $count);
    }
}