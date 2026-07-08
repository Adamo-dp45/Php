<?php

namespace Test\Helper;

use App\Helper\TextHelper;
use PHPUnit\Framework\TestCase;

class TestHelperTest extends TestCase {

    public function testTruncate()
    {
        $text = TextHelper::excerpt('Salut les gens', 9);
        $this->assertEquals('Salut les ..', $text);
    }

    public function testNotTruncate()
    {
        $text = TextHelper::excerpt('Salut', 10);
        $this->assertEquals('Salut', $text);
    }

    public function testAddZeroInit()
    {
        $number = TextHelper::zeroInit(9);
        $this->assertEquals(09, $number);
    }

    /*
    public function testNotZeroInit()
    {
        $number = TextHelper::zeroInit(10);
        $this->assertEquals(10, $number);
    }

    public function testRemoveExtraSpaces()
    {
        $string = TextHelper::removeExtraSpaces(" Je suis un espace ");
        $this->assertEquals("Je suis un espace", $string);
    }
    */

    /**
     * Vérifie que la méthode `excerpt()` découpe correctement le texte selon la limite spécifiée et ajoute le suffixe. Il teste aussi le cas où la longueur du texte est inférieure ou égale à la limite
     */
    public function testExcerpt()
    {
        $content = "Lorem ipsum dolor sit amet, consectetur adipiscing elit.";
        $result = TextHelper::excerpt($content, 20);
        $this->assertEquals("Lorem ipsum dolor ..", $result);

        // Cas où le contenu est plus court que la limite
        $shortContent = "Short text.";
        $resultShort = TextHelper::excerpt($shortContent, 20);
        $this->assertEquals("Short text.", $resultShort);
    }

    /**
     * Teste la méthode zeroInit()
     */
    public function testZeroInit()
    {
        $result = TextHelper::zeroInit(5);
        $this->assertEquals("05", $result);

        $result = TextHelper::zeroInit(10);
        $this->assertEquals(10, $result);
    }

    /**
     * Vérifie que la méthode `removeExtraSpaces()` supprime correctement les espaces supplémentaires dans la chaîne
     */
    public function testRemoveExtraSpaces()
    {
        $string = "   This   is   a   test    string.   ";
        $result = TextHelper::removeExtraSpaces($string);
        $this->assertEquals("This is a test string.", $result);
    }

    /**
     * Vérifie que la méthode `toSnakeCase()` convertit une chaîne en snake_case
     */
    public function testToSnakeCase()
    {
        $string = "helloWorld testExample";
        $result = TextHelper::toSnakeCase($string);
        $this->assertEquals("hello_world_test_example", $result);
    }

    /**
     * Vérifie que la méthode `toCamelCase()` convertit une chaîne en camelCase
     */
    public function testToCamelCase()
    {
        $string = "hello_world_test_example";
        $result = TextHelper::toCamelCase($string);
        $this->assertEquals("helloWorldTestExample", $result);
    }

    /**
     * Vérifie que la méthode `capitalizeWords()` met en majuscule la première lettre de chaque mot
     */
    public function testCapitalizeWords()
    {
        $string = "hello world";
        $result = TextHelper::capitalizeWords($string);
        $this->assertEquals("Hello World", $result);
    }

    /**
     * Vérifie que la méthode `contains()` détecte correctement si une sous-chaîne existe dans une chaîne donnée
     */
    public function testContains()
    {
        $haystack = "This is a test string.";
        $needle = "test";
        $this->assertTrue(TextHelper::contains($haystack, $needle));

        $needle = "example";
        $this->assertFalse(TextHelper::contains($haystack, $needle));
    }

    /**
     * Vérifie que la méthode `startsWith()` vérifie correctement si une chaîne commence par un certain préfixe
     */
    public function testStartsWith()
    {
        $haystack = "This is a test string.";
        $needle = "This";
        $this->assertTrue(TextHelper::startsWith($haystack, $needle));

        $needle = "test";
        $this->assertFalse(TextHelper::startsWith($haystack, $needle));
    }

    /**
     * Vérifie que la méthode `endsWith()` vérifie correctement si une chaîne se termine par un certain suffixe
     */
    public function testEndsWith()
    {
        $haystack = "This is a test string.";
        $needle = "string.";
        $this->assertTrue(TextHelper::endsWith($haystack, $needle));

        $needle = "test";
        $this->assertFalse(TextHelper::endsWith($haystack, $needle));
    }

    /**
     * Vérifie que la méthode `slugify()` transforme une chaîne en un slug valide en minuscule, avec des tirets entre les mots
     */
    public function testSlugify()
    {
        $string = "Hello World! This is a test.";
        $result = TextHelper::slugify($string);
        $this->assertEquals("hello-world-this-is-a-test", $result);
    }
}