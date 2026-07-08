<?php

namespace Tests\Domain\Application\Session;

use App\Domain\Application\Session\PHPSession;
use PHPUnit\Framework\TestCase;

class PHPSessionTest extends TestCase {

    protected function setUp(): void
    {
        // On démarre la session pour les tests
        session_start();
        // On nettoie la session avant chaque test
        $_SESSION = [];
    }

    /**
     * Ce test vérifie que la méthode `start()` retourne une instance de la classe `PHPSession`
     * @return void
     */
    public function testStart()
    {
        // Démarre une session
        $session = PHPSession::start();

        // Vérifie que l'instance retournée est de type PHPSession
        $this->assertInstanceOf(PHPSession::class, $session);
    }

    /**
     * Ce test vérifie que la méthode `set()` fonctionne pour sauvegarder une donnée et que la méthode `get()` permet de récupérer cette donnée correctement
     * @return void
     */
    public function testSetAndGet()
    {
        // Démarre une session
        $session = PHPSession::start();

        // Sauvegarde une donnée dans la session
        $session->set('key', 'value');

        // Récupère la donnée de la session
        $this->assertEquals('value', $session->get('key'));
    }

    /**
     * Ce test vérifie que la méthode `has()` fonctionne en vérifiant si une donnée existe ou non dans la session
     * @return void
     */
    public function testHas()
    {
        // Démarre une session
        $session = PHPSession::start();

        // Sauvegarde une donnée dans la session
        $session->set('key', 'value');

        // Vérifie que la donnée existe dans la session
        $this->assertTrue($session->has('key'));

        // Vérifie une clé inexistante
        $this->assertFalse($session->has('nonexistent_key'));
    }

    /**
     * Ce test vérifie que la méthode `remove()` fonctionne correctement pour supprimer une donnée de la session
     * @return void
     */
    public function testRemove()
    {
        // Démarre une session
        $session = PHPSession::start();

        // Sauvegarde une donnée dans la session
        $session->set('key', 'value');

        // Supprime la donnée
        $session->remove('key');

        // Vérifie que la donnée n'existe plus dans la session
        $this->assertNull($session->get('key'));
    }

    /**
     * Ce test vérifie que la méthode `destroy()` détruit la session, et que les données ne sont plus accessibles après avoir appelé `destroy()`
     * @return void
     */
    public function testDestroy()
    {
        // Démarre une session
        $session = PHPSession::start();

        // Sauvegarde une donnée dans la session
        $session->set('key', 'value');

        // Détruit la session
        $session->destroy();

        // Vérifie que la session est détruite
        $this->assertNull($session->get('key'));
    }

}