<?php

namespace Test\Domain\Auth;

use App\Auth\Auth;
use Exception;
use PDO;
use PHPUnit\Framework\TestCase;

class AuthTest extends TestCase {

    /**
     * @var \App\Auth\Auth
    */
    private $auth;

    private $session = [];

    /**
     * @before - Permet d'executer ce code avant les autres
     */
    public function setAuth()
    {
        $pdo = new PDO("sqlite::memory:", null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION 
        ]);
        $pdo->query('CREATE TABLE users (id INTEGER, firstname VARCHAR(100), email VARCHAR(100), password TEXT, phone_number VARCHAR(255), role TEXT, sign_at DATETIME DEFAULT NULL)');
        for($i = 1; $i <= 10; $i++) {
            $password = password_hash("user$i", PASSWORD_BCRYPT, ['cost' => 4]);
            $date = date('2022-12-08');
            $pdo->query("INSERT INTO users(id, firstname, email, password, phone_number, role, sign_at) VALUES ($i, 'user$i', 'user$i', '$password', 'user$i', 'user$i', '$date')");
        }
        $this->auth = new Auth($pdo, $this->session);

        /*
            $this->pdo = $this->createMock(PDO::class);
            $this->session = [];
            $this->auth = new Auth($this->pdo, $this->session);
        */
    }

    public function testloginWithBadUsername()
    {
        $this->assertNull($this->auth->login('aazazzz', 'aaaarrr')); 
    }

    public function testloginWithBadPassword()
    {
        $this->assertNull($this->auth->login('user1', 'aaaazaz'));
    }

    public function testloginSucces()
    {
        $this->assertIsObject($this->auth->login('user1', 'user1')); 
        $this->assertEquals(1, $this->session['USER']);
    }

    public function testUserWhenNotConnected()
    {
        $this->assertNull($this->auth->user());
    }

    public function testUserWhenConnectWithUnexistingUser()
    {
        $this->session['USER'] = 12;
        $this->assertNull($this->auth->user());
    }

    public function testUserWhenConnected()
    {
        $this->session['USER'] = 4;
        $user = $this->auth->user();
        $this->assertIsObject($user);
        $this->assertEquals("user4", $user->getFirstname());
    }

    public function testRequireRole()
    {
        $this->session['USER'] = 2;
        $this->auth->requireRole('user2');
        $this->expectNotToPerformAssertions(); ## Ce texte ne doit pas renvoyer d'assertion particulier
    }

    public function testRequireRoleThrowException()
    {
        $this->expectException(Exception::class);
        $this->session['USER'] = 4;
        $this->auth->requireRole('user2');
    }

    public function testRequireRoleWithoutLoginThrowException()
    {
        $this->expectException(Exception::class);
        $this->auth->requireRole('user2');
    }

    public function testUserNotLoggedIn()
    {
        // Cas où l'utilisateur n'est pas connecté
        $this->session['USER'] = null;
        $user = $this->auth->user();
        $this->assertNull($user);
    }

}