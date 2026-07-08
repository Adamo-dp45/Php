<?php

namespace Tests\Domain\Application\Security;

use App\Security\TokenCsrf;
use PHPUnit\Framework\TestCase;

class TokenCsrfTest extends TestCase {

    protected function setUp(): void
    {
        // On démarre la session pour les tests
        session_start();
        // On nettoie la session avant chaque test
        $_SESSION = [];
    }

    /**
     * Ce test vérifie que la méthode `generateToken()` génère bien un token non vide et qu'il fait la bonne longueur (64 caractères hexadécimaux pour un `random_bytes(32)`)
     * @return void
     */
    public function testGenerateToken()
    {
        // Génère un token
        $token1 = TokenCsrf::generateToken();

        // Vérifie que le token est bien généré et non vide
        $this->assertNotEmpty($token1);
        $this->assertEquals(64, strlen($token1)); // Un token généré avec random_bytes(32) doit faire 64 caractères hexadécimaux
    }

    /**
     * Ce test vérifie que la méthode `getFormField()` génère un champ de formulaire contenant le token correct sous forme d'input caché
     * @return void
     */
    public function testGetFormField()
    {
        // Génère un champ de formulaire avec le token
        $formField = TokenCsrf::getFormField();

        // Vérifie que le champ de formulaire contient un input avec le bon token
        $this->assertStringContainsString('<input type="hidden" name="csrf" value="', $formField);
        $this->assertStringEndsWith('">', $formField);
    }

    /**
     *  Ce test vérifie que la méthode `validateToken()` fonctionne correctement lorsque le token est valide
     * @return void
     */
    public function testValidateTokenValid()
    {
        // Génère un token
        $validToken = TokenCsrf::generateToken();

        // Valide le token
        $this->assertTrue(TokenCsrf::validateToken($validToken));
    }

    /**
     * Ce test vérifie que la méthode `validateToken()` retourne `false` lorsqu'un token invalide est passé
     * @return void
     */
    public function testValidateTokenInvalid()
    {
        // Définit un token invalide
        $invalidToken = 'invalidtoken';

        // Essaye de valider un token incorrect
        $this->assertFalse(TokenCsrf::validateToken($invalidToken));
    }

    /**
     * Ce test vérifie que la méthode `validateToken()` retourne `false` lorsque la session est vide
     * @return void
     */
    public function testValidateTokenWithoutSession()
    {
        // Vide la session
        $_SESSION = [];

        // Essaye de valider un token sans session active
        $this->assertFalse(TokenCsrf::validateToken('some_token'));
    }

}