<?php

namespace Tests\Normalizer\Breadcrumb;

use App\Normalizer\Breadcrumb\Breadcrumb;
use PHPUnit\Framework\TestCase;

class BreadcrumbTest extends TestCase {

    protected $breadcrumb;

    protected function setUp(): void
    {
        $this->breadcrumb = new Breadcrumb();
    }

    /**
     * Ajoute un seul crumb et vérifie si l'élément a bien été ajouté à la propriété privée `crumbs`
     * @return void
    */
    public function testAddCrumb()
    {
        $this->breadcrumb->addCrumb('Home', '/');
        $crumbs = $this->getPrivateProperty($this->breadcrumb, 'crumbs');
        $this->assertCount(1, $crumbs);
        $this->assertEquals(['title' => 'Home', 'url' => '/'], $crumbs[0]);
    }

    /**
     * Ajoute plusieurs crumbs et vérifie si tous sont ajoutés correctement
     * @return void
    */
    public function testAddMultipleCrumbs()
    {
        $this->breadcrumb->addCrumb('Home', '/')->addCrumb('Category', '/category');

        $crumbs = $this->getPrivateProperty($this->breadcrumb, 'crumbs');
        $this->assertCount(2, $crumbs);
        $this->assertEquals(['title' => 'Home', 'url' => '/'], $crumbs[0]);
        $this->assertEquals(['title' => 'Category', 'url' => '/category'], $crumbs[1]);
    }

    // Fonction utilitaire pour accéder aux propriétés privées
    private function getPrivateProperty($object, $property)
    {
        $reflection = new \ReflectionClass($object);
        $property = $reflection->getProperty($property);
        $property->setAccessible(true);
        return $property->getValue($object);
    }

    /**
     * vérifie le HTML généré avec un seul crumb
     * @return void
     */
    public function testRenderSingleCrumb()
    {
        // Ajoute un seul crumb
        $this->breadcrumb->addCrumb('Home', '/');

        // Récupère le HTML généré
        $html = $this->breadcrumb->render();

        // Vérifie que le HTML contient le bon titre et URL
        $this->assertStringContainsString('<a class="fw-semibold" href="/">Home</a>', $html);
        $this->assertStringContainsString('<nav aria-label="breadcrumb">', $html);
        $this->assertStringContainsString('</ol></nav>', $html);
    }


    /**
     * vérifie le HTML pour plusieurs crumbs et s'assure que le dernier crumb n'a pas de lien
     * @return void
     */
    public function testRenderMultipleCrumbs()
    {
        // Ajoute plusieurs crumbs
        $this->breadcrumb->addCrumb('Home', '/')->addCrumb('Category', '/category');

        // Récupère le HTML généré
        $html = $this->breadcrumb->render();

        // Vérifie que le HTML contient le bon titre et URL pour chaque crumb
        $this->assertStringContainsString('<a class="fw-semibold" href="/">Home</a>', $html);
        $this->assertStringContainsString('<a class="fw-semibold" href="/category">Category</a>', $html);

        // Vérifie si le dernier crumb est sans lien
        $this->assertStringContainsString('<li class="breadcrumb-item my-active" aria-current="page">Category</li>', $html);
    }

    /**
     * s'assure que la méthode `render` génère un HTML valide même s'il n'y a aucun crumb
     * @return void
     */
    public function testRenderNoCrumbs()
    {
        // Ne rajoute aucun crumb

        // Récupère le HTML généré
        $html = $this->breadcrumb->render();

        // Vérifie si le HTML est valide même sans crumb
        $this->assertStringContainsString('<nav aria-label="breadcrumb">', $html);
        $this->assertStringContainsString('</ol></nav>', $html);
    }
}