<?php

namespace Test\Helper;

use App\Helper\URLHelper;
use PHPUnit\Framework\TestCase;

class URLHelperTest extends TestCase {

    public function assertURLEquals(string $expected, string $url)
    {
        $this->assertEquals($expected, urldecode($url));
    }

    public function testWithParam()
    {
        $url = URLHelper::withParam([], 'k', 3);
        $this->assertURLEquals('k=3', $url);
    }

    public function testWithParamWithArray()
    {
        $url = URLHelper::withParam([], 'k', [3, 2, 1]);
        $this->assertURLEquals('k=3,2,1', urldecode($url));
    }

    public function testWithParams()
    {
        $url = URLHelper::withParams(['a' => 3], ['a' => 5, 'b' => 8]);
        $this->assertURLEquals("a=5&b=8", $url);
    }

    public function testWithParamsWithArray()
    {
        $url = URLHelper::withParams(['a' => 3], ['a' => [5, 9], 'b' => 8]);
        $this->assertURLEquals("a=5,9&b=8", $url);
    }

    public function testPositiveInt()
    {
        $url = URLHelper::getPositiveInt('p', 1);
        $this->assertURLEquals('1', $url);
    }

    /**
     * Teste la méthode `revomeParam` pour s'assurer qu'elle supprime correctement le paramètre 'p' de l'URL lorsqu'il est égal à '1'
     * @return void
     */
    public function testRemoveParam()
    {
        $_SERVER['REQUEST_URI'] = '/example?param=1&p=1';
        $_GET = ['param' => '1', 'p' => '1'];

        URLHelper::revomeParam('p');
        $this->assertEquals('/example?param=1', $_SERVER['REQUEST_URI']);
    }

    /**
     * Teste la méthode `removeParams` pour vérifier qu'elle supprime plusieurs paramètres donnés de l'URL
     * @return void
     */
    public function testRemoveParams()
    {
        $_SERVER['REQUEST_URI'] = '/example?param=1&other=2';
        $_GET = ['param' => '1', 'other' => '2'];

        $result = URLHelper::removeParams(['param']);
        $this->assertEquals('/example?other=2', $result);
    }

    /**
     * Teste la méthode `getInt` pour vérifier qu'un paramètre valide est retourné sous forme d'entier
     * @return void
     */
    public function testGetIntValid()
    {
        $_GET = ['id' => '123'];

        $result = URLHelper::getInt('id');
        $this->assertEquals(123, $result);
    }

    /**
     * Teste `getInt` pour s'assurer qu'une exception est levée lorsqu'un paramètre non entier est fourni
     * @return void
     */
    public function testGetIntInvalid()
    {
        $_GET = ['id' => 'abc'];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Le paramètre dans l'url 'id' n'est pas un entier");

        URLHelper::getInt('id');
    }

    /**
     * Teste `getInt` pour s'assurer que la valeur par défaut est utilisée si le paramètre n'existe pas
     * @return void
     */
    public function testGetIntDefault()
    {
        $_GET = [];

        $result = URLHelper::getInt('id', 99);
        $this->assertEquals(99, $result);
    }

    /**
     * Teste `getPositiveInt` pour vérifier qu'un entier positif est retourné correctement
     * @return void
     */
    public function testGetPositiveIntValid()
    {
        $_GET = ['id' => '5'];

        $result = URLHelper::getPositiveInt('id');
        $this->assertEquals(5, $result);
    }

    /**
     * Teste `getPositiveInt` pour s'assurer qu'une exception est levée si un entier négatif est fourni
     * @return void
     */
    public function testGetPositiveIntInvalid()
    {
        $_GET = ['id' => '-1'];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Le paramètre dans l'url 'id' n'est pas un entier positif");

        URLHelper::getPositiveInt('id');
    }

    /**
     * Teste `withParam` pour vérifier que le paramètre est bien ajouté à l'URL
     * @return void
     */
    public function testParam()
    {
        $data = ['param1' => 'value1'];
        $result = URLHelper::withParam($data, 'param2', 'value2');

        $this->assertEquals('param1=value1&param2=value2', $result);
    }

    /**
     * Teste `withParams` pour vérifier que plusieurs paramètres sont bien ajoutés à l'URL
     * @return void
     */
    public function testParams()
    {
        $data = ['param1' => 'value1'];
        $params = ['param2' => 'value2', 'param3' => ['a', 'b']];

        $result = URLHelper::withParams($data, $params);
        $this->assertEquals('param1=value1&param2=value2&param3=a,b', $result);
    }

    /**
     * Teste `isActive` pour s'assurer que la méthode retourne `true` lorsque le paramètre est présent avec la valeur correcte
     * @return void
     */
    public function testIsActiveTrue()
    {
        $_GET = ['param' => 'value'];

        $result = URLHelper::isActive('param', 'value');
        $this->assertTrue($result);
    }

    /**
     * Teste `isActive` pour vérifier qu'elle retourne `false` lorsque la valeur ne correspond pas
     * @return void
     */
    public function testIsActiveFalse()
    {
        $_GET = ['param' => 'value'];

        $result = URLHelper::isActive('param', 'wrongValue');
        $this->assertFalse($result);
    }

    /**
     * Teste `isActive` pour vérifier qu'elle retourne `false` lorsque le paramètre n'est pas défini dans l'URL
     * @return void
     */
    public function testIsActiveParamNotSet()
    {
        $_GET = [];

        $result = URLHelper::isActive('param');
        $this->assertFalse($result);
    }
}